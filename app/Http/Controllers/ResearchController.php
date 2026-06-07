<?php

namespace App\Http\Controllers;

use App\Models\ResearchPaper;
use App\Models\Tag;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exports\ResearchExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use App\Notifications\ResearchPaperApproved;
use App\Notifications\ResearchPaperRejected;
use App\Notifications\ResearchPaperSubmitted;
use App\Notifications\ResearchResetToPending;
use App\Services\ResearchPdfService;
use App\Services\ResearchTrackingService;

class ResearchController extends Controller
{
    protected $trackingService;

    public function __construct()
    {
        $this->trackingService = new ResearchTrackingService();
    }
    /**
     * Display a listing of the resource.
     */
    // Show student's research papers
    public function index()
    {
        $papers = ResearchPaper::where('user_id', auth()->id())
                          ->orderBy('created_at', 'desc')
                          ->get();

        return view('research.index', compact('papers'));
    }

    // Show submission form
    public function create()
    {

        if (auth()->user()->role === 'student' && !auth()->user()->canUploadResearch()) {
            return redirect()->route('dashboard')
                ->with('error', 'Your account has been deactivated. You can only view research papers.');
        }
        // Get teachers from the same school as the student
    $teachers = \App\Models\User::where('role', 'teacher')
    ->where('school_id', auth()->user()->school_id)
    ->where('is_approved', true)
    ->orderBy('name')
    ->get();

    return view('research.create', compact('teachers'));
    }

    /**
     * Show proposal submission form (Page 1)
     */
    public function createProposal()
    {
        if (auth()->user()->role === 'student' && !auth()->user()->canUploadResearch()) {
            return redirect()->route('dashboard')
                ->with('error', 'Your account has been deactivated. You can only view research papers.');
        }

        return view('research.proposal');
    }

    /**
     * Store proposal (Page 1: Title, Tags, Abstract, Members)
     */
    public function storeProposal(Request $request)
    {
        if (auth()->user()->role === 'student' && !auth()->user()->canUploadResearch()) {
            return redirect()->route('dashboard')
                ->with('error', 'Your account has been deactivated. You can only view research papers.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'abstract' => 'required|string|min:100',
            'members' => 'required|string|max:1000',
            'tag_ids' => 'required|json'
        ]);

        try {
            $tagIds = json_decode($validated['tag_ids'], true);
            
            // Create research proposal (NO PDF yet)
            $researchPaper = ResearchPaper::create([
                'title' => $validated['title'],
                'abstract' => $validated['abstract'],
                'members' => $validated['members'],
                'user_id' => auth()->id(),
                'school_id' => auth()->user()->school_id,
                'status' => 'pending',
                'proposal_status' => ResearchPaper::STATUS_PENDING_PROPOSAL,
                'file_path' => 'pending_proposal', // Placeholder
            ]);

            // Attach tags
            $researchPaper->tags()->attach($tagIds);

            // Create tag submission record with smart tagging data
            $tagService = new \App\Services\SmartTagService();
            $conflictCount = $tagService->countConflictingSubmissions($tagIds, auth()->user()->school_id, auth()->id());
            $similarityScore = $tagService->calculateSimilarityScore($tagIds, auth()->user()->school_id);
            $similarPapers = $tagService->findSimilarPapersWithScores($tagIds, auth()->user()->school_id);
            
            // Calculate tag usage stats
            $tagStats = [];
            foreach ($tagIds as $tagId) {
                $tag = \App\Models\Tag::find($tagId);
                $count = $tag->approved_usage_count ?? 0;
                $level = ($count > 15) ? 'high' : (($count > 5) ? 'moderate' : 'low');
                $tagStats[] = ['id' => $tag->id, 'name' => $tag->name, 'count' => $count, 'level' => $level];
            }
            
            // Calculate duplication risk
            $highCount = collect($tagStats)->where('level', 'high')->count();
            $moderateCount = collect($tagStats)->where('level', 'moderate')->count();
            $risk = ($highCount >= 2) ? 'high' : 
                    (($highCount >= 1 && $moderateCount >= 1) || $moderateCount >= 2 ? 'moderate' : 'low');
            
            \App\Models\ResearchTagSubmission::create([
                'research_paper_id' => $researchPaper->id,
                'user_id' => auth()->id(),
                'tag_combination' => json_encode($tagIds),
                'tag_usage_stats' => json_encode($tagStats),
                'duplication_risk' => $risk,
                'similar_papers' => json_encode(array_slice($similarPapers, 0, 5)),
                'conflict_count' => $conflictCount,
                'similarity_score' => $similarityScore,
                'status' => 'pending'
            ]);

            // Notify teachers
            $teachers = \App\Models\User::where('role', 'teacher')
                ->where('school_id', auth()->user()->school_id)
                ->where('is_approved', true)
                ->get();
            
            foreach ($teachers as $teacher) {
                $teacher->notify(new ResearchPaperSubmitted($researchPaper));
            }

            return redirect()->route('research.index')
                ->with('success', 'Research proposal submitted successfully! Please wait for teacher approval before uploading the full research.');

        } catch (\Exception $e) {
            \Log::error('Proposal submission failed', ['error' => $e->getMessage()]);
            return back()->withInput()
                ->with('error', 'Failed to submit proposal: ' . $e->getMessage());
        }
    }

    /**
     * Edit proposal (for students to revise after teacher feedback)
     */
    public function editProposal(ResearchPaper $researchPaper)
    {
        // Check if student owns this paper
        if ($researchPaper->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Check if proposal status is 'proposal_revision'
        if ($researchPaper->proposal_status !== ResearchPaper::STATUS_PROPOSAL_REVISION) {
            return redirect()->route('research.index')
                ->with('error', 'This proposal cannot be edited at this time.');
        }

        // Get all tags for the form
        $allTags = \App\Models\Tag::all();
        $selectedTagIds = $researchPaper->tags->pluck('id')->toArray();

        return view('research.proposal-edit', [
            'researchPaper' => $researchPaper,
            'allTags' => $allTags,
            'selectedTagIds' => $selectedTagIds,
        ]);
    }

    /**
     * Update proposal after revision request
     */
    public function updateProposal(Request $request, ResearchPaper $researchPaper)
    {
        // Check if student owns this paper
        if ($researchPaper->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Check if proposal status is 'proposal_revision'
        if ($researchPaper->proposal_status !== ResearchPaper::STATUS_PROPOSAL_REVISION) {
            return redirect()->route('research.index')
                ->with('error', 'This proposal cannot be edited at this time.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'abstract' => 'required|string|min:100',
            'members' => 'required|string|max:1000',
            'tag_ids' => 'required|json'
        ]);

        try {
            $tagIds = json_decode($validated['tag_ids'], true);
            
            // Update research proposal
            $researchPaper->update([
                'title' => $validated['title'],
                'abstract' => $validated['abstract'],
                'members' => $validated['members'],
                'proposal_status' => ResearchPaper::STATUS_PENDING_PROPOSAL, // Reset to pending for re-review
            ]);

            // Update tags
            $researchPaper->tags()->sync($tagIds);

            // Update tag submission record with smart tagging data
            $tagService = new \App\Services\SmartTagService();
            $conflictCount = $tagService->countConflictingSubmissions($tagIds, auth()->user()->school_id, auth()->id());
            $similarityScore = $tagService->calculateSimilarityScore($tagIds, auth()->user()->school_id);
            $similarPapers = $tagService->findSimilarPapersWithScores($tagIds, auth()->user()->school_id);
            
            // Calculate tag usage stats
            $tagStats = [];
            foreach ($tagIds as $tagId) {
                $tag = \App\Models\Tag::find($tagId);
                $count = $tag->approved_usage_count ?? 0;
                $level = ($count > 15) ? 'high' : (($count > 5) ? 'moderate' : 'low');
                $tagStats[] = ['id' => $tag->id, 'name' => $tag->name, 'count' => $count, 'level' => $level];
            }
            
            // Calculate duplication risk
            $highCount = collect($tagStats)->where('level', 'high')->count();
            $moderateCount = collect($tagStats)->where('level', 'moderate')->count();
            $risk = ($highCount >= 2) ? 'high' : 
                    (($highCount >= 1 && $moderateCount >= 1) || $moderateCount >= 2 ? 'moderate' : 'low');
            
            // Update or create tag submission record
            \App\Models\ResearchTagSubmission::updateOrCreate(
                ['research_paper_id' => $researchPaper->id],
                [
                    'user_id' => auth()->id(),
                    'tag_combination' => json_encode($tagIds),
                    'tag_usage_stats' => json_encode($tagStats),
                    'duplication_risk' => $risk,
                    'similar_papers' => json_encode(array_slice($similarPapers, 0, 5)),
                    'conflict_count' => $conflictCount,
                    'similarity_score' => $similarityScore,
                    'status' => 'pending'
                ]
            );

            // Notify teachers of resubmission
            $teachers = \App\Models\User::where('role', 'teacher')
                ->where('school_id', auth()->user()->school_id)
                ->where('is_approved', true)
                ->get();
            
            foreach ($teachers as $teacher) {
                $teacher->notify(new ResearchPaperSubmitted($researchPaper));
            }

            return redirect()->route('research.index')
                ->with('success', 'Research proposal updated and resubmitted successfully! Please wait for teacher review.');

        } catch (\Exception $e) {
            \Log::error('Proposal update failed', ['error' => $e->getMessage()]);
            return back()->withInput()
                ->with('error', 'Failed to update proposal: ' . $e->getMessage());
        }
    }

    /**
     * Check similarity before proposal submission (for modal)
     * AJAX endpoint: POST /api/research/check-similarity
     */
    public function checkSimilarity(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'abstract' => 'required|string|min:100',
            'tag_ids' => 'required|array|min:2'
        ]);

        try {
            $tagIds = $validated['tag_ids'];
            $tagService = new \App\Services\SmartTagService();
            
            $similarityCheck = $tagService->getComprehensiveSimilarityCheck(
                $validated['title'],
                $validated['abstract'],
                $tagIds,
                auth()->user()->school_id,
                auth()->id()
            );

            // Get tag names - make sure we're getting them correctly
            $tags = \App\Models\Tag::whereIn('id', $tagIds)
                ->select('id', 'name')
                ->get();
            $tagNames = $tags->pluck('name')->toArray();

            \Log::info('Tag IDs sent: ' . json_encode($tagIds));
            \Log::info('Tags found: ' . json_encode($tagNames));
            \Log::info('Tag count: ' . count($tagNames));

            // Format tag_stats properly - convert array of objects to object with tag names as keys
            $tagStatsFormatted = [];
            $tagStatsArray = $similarityCheck['tags']['tag_stats'] ?? [];
            foreach ($tagStatsArray as $stat) {
                if (isset($stat['name']) && isset($stat['count'])) {
                    $tagStatsFormatted[$stat['name']] = $stat['count'];
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'title' => [
                        'value' => $validated['title']
                    ],
                    'abstract' => $validated['abstract'],
                    'tags' => $tagNames,
                    'tags_obj' => [
                        'selected_tags' => $tagNames
                    ],
                    'tag_stats' => $tagStatsFormatted,
                    'combination_papers' => $similarityCheck['tags']['combination_papers'] ?? 0,
                    'combination_percentage' => $similarityCheck['tags']['combination_percentage'] ?? 0,
                    'overall_risk' => [
                        'level' => $similarityCheck['overall_risk']['level'] ?? 'LOW',
                        'message' => $similarityCheck['overall_risk']['message'] ?? 'Proceed with review'
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Similarity check failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Error checking similarity: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * AJAX endpoint: POST /api/research/similar-papers-by-tags
     * Get papers with the same tag combination
     */
    public function getSimilarPapersByTags(Request $request)
    {
        $validated = $request->validate([
            'tag_ids' => 'required|array|min:2'
        ]);

        try {
            $tagIds = $validated['tag_ids'];
            
            // Get papers that have this exact tag combination (only approved papers, excluding current user)
            $papers = ResearchPaper::where('status', 'approved')
                ->where('user_id', '!=', auth()->id())
                ->whereHas('tags', function ($query) use ($tagIds) {
                    $query->whereIn('tag_id', $tagIds);
                }, '=', count($tagIds)) // Exact combination - must have all tags
                ->with(['user' => function ($query) {
                    $query->select('users.id', 'users.name');
                }, 'tags' => function ($query) {
                    $query->select('tags.id', 'tags.name');
                }])
                ->select('research_papers.id', 'research_papers.title', 'research_papers.user_id', 'research_papers.created_at')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($paper) {
                    return [
                        'id' => $paper->id,
                        'title' => $paper->title,
                        'author' => $paper->user, // Get user data
                        'created_at' => $paper->created_at,
                        'tags' => $paper->tags->pluck('name')->toArray()
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $papers
            ]);
        } catch (\Exception $e) {
            \Log::error('Get similar papers failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error fetching similar papers: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show full research upload form (Page 2) - Only after proposal approved
     */
    public function createFull(ResearchPaper $researchPaper)
    {
        // Verify ownership
        if ($researchPaper->user_id !== auth()->id()) {
            abort(403);
        }

        // Verify proposal is approved or needs revision
        if ($researchPaper->proposal_status !== ResearchPaper::STATUS_PENDING_FINAL && 
            $researchPaper->proposal_status !== ResearchPaper::STATUS_FULL_RESEARCH_REVISION) {
            return redirect()->route('research.index')
                ->with('error', 'Your proposal must be approved before uploading the full research.');
        }

        // Get teachers for adviser selection
        $teachers = \App\Models\User::where('role', 'teacher')
            ->where('school_id', auth()->user()->school_id)
            ->where('is_approved', true)
            ->orderBy('name')
            ->get();

        return view('research.full', compact('researchPaper', 'teachers'));
    }

    /**
     * Store full research (Page 2: Chapters, References, Adviser, Year) with PDF generation
     */
    public function storeFull(Request $request, ResearchPaper $researchPaper)
    {
        // Verify ownership
        if ($researchPaper->user_id !== auth()->id()) {
            abort(403);
        }

        // Verify proposal is approved or needs revision
        if ($researchPaper->proposal_status !== ResearchPaper::STATUS_PENDING_FINAL && 
            $researchPaper->proposal_status !== ResearchPaper::STATUS_FULL_RESEARCH_REVISION) {
            return redirect()->route('research.index')
                ->with('error', 'Your proposal must be approved first.');
        }

        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        $validated = $request->validate([
            'chapter1' => 'required|string|min:100',
            'chapter2' => 'required|string|min:100',
            'chapter3' => 'required|string|min:100',
            'chapter4' => 'required|string|min:100',
            'chapter5' => 'required|string|min:100',
            'references' => 'required|string|min:50',
            'research_year' => 'required|integer|min:2000|max:' . (now()->year + 1),
            'adviser_id' => 'required|exists:users,id'
        ]);

        try {
            $adviser = \App\Models\User::findOrFail($validated['adviser_id']);

            // NOW GENERATE PDF - All fields complete
            $pdfService = new ResearchPdfService();
            
            $pdfData = (object)[
                'title' => $researchPaper->title,
                'abstract' => $researchPaper->abstract,
                'chapter1' => $validated['chapter1'],
                'chapter2' => $validated['chapter2'],
                'chapter3' => $validated['chapter3'],
                'chapter4' => $validated['chapter4'],
                'chapter5' => $validated['chapter5'],
                'references' => $validated['references'],
                'members' => $researchPaper->members,
                'user' => auth()->user(),
                'created_at' => now(),
                'research_year' => $validated['research_year'],
                'adviser' => $adviser
            ];

            $filePath = $pdfService->generatePdf($pdfData);

            if (!Storage::disk('public')->exists($filePath)) {
                throw new \Exception('Generated PDF file not found at: ' . $filePath);
            }

            // Update research paper with full content
            $researchPaper->update([
                'chapter1' => $validated['chapter1'],
                'chapter2' => $validated['chapter2'],
                'chapter3' => $validated['chapter3'],
                'chapter4' => $validated['chapter4'],
                'chapter5' => $validated['chapter5'],
                'references' => $validated['references'],
                'research_year' => $validated['research_year'],
                'teacher_adviser' => $adviser->name,
                'adviser_id' => $validated['adviser_id'],
                'file_path' => $filePath,
                'proposal_status' => ResearchPaper::STATUS_PENDING_FINAL,
                'status' => 'pending'
            ]);

            // Regenerate PDF with research_id
            $schoolCode = $researchPaper->school_code;
            $researchId = ResearchPaper::generateResearchId($schoolCode, $validated['research_year']);
            
            $researchPaper->update(['research_id' => $researchId]);

            $pdfData->research_id = $researchId;
            $newFilePath = $pdfService->generatePdf($pdfData);
            
            if (Storage::disk('public')->exists($filePath) && $filePath !== $newFilePath) {
                Storage::disk('public')->delete($filePath);
            }
            
            $researchPaper->update(['file_path' => $newFilePath]);

            return redirect()->route('research.index')
                ->with('success', 'Full research submitted successfully! Your PDF has been generated. Waiting for final teacher approval.');

        } catch (\Exception $e) {
            \Log::error('Full research submission failed', ['error' => $e->getMessage()]);
            return back()->withInput()
                ->with('error', 'Failed to submit full research: ' . $e->getMessage());
        }
    }

    // In the store method, update the validation and data handling:
    public function store(Request $request)
    {

        if (auth()->user()->role === 'student' && !auth()->user()->canUploadResearch()) {
            return redirect()->route('dashboard')
                ->with('error', 'Your account has been deactivated. You can only view research papers.');
        }

        // INCREASE MEMORY LIMIT TEMPORARILY
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);
        
        try {
            \Log::info('Research submission started with images', [
                'title' => $request->title,
                'abstract_length' => strlen($request->abstract),
                'chapter1_length' => strlen($request->chapter1),
                'chapter2_length' => strlen($request->chapter2),
                'chapter3_length' => strlen($request->chapter3),
                'chapter4_length' => strlen($request->chapter4),
                'chapter5_length' => strlen($request->chapter5),
                'references_length' => strlen($request->references),
                'has_images_abstract' => str_contains($request->abstract ?? '', 'data:image'),
                'has_images_chapter1' => str_contains($request->chapter1 ?? '', 'data:image'),
            ]);

            // Process images in ALL chapter fields
            //$processedData = $this->processAllChapterImages($request->all());
            //$request->merge($processedData);

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'abstract' => 'required|string|min:100',
                'members' => 'nullable|string|max:1000',
                'chapter1' => 'required|string|min:100',
                'chapter2' => 'required|string|min:100',
                'chapter3' => 'required|string|min:100',
                'chapter4' => 'required|string|min:100',
                'chapter5' => 'required|string|min:100',
                'references' => 'required|string|min:50',
                'research_year' => 'required|integer|min:2000|max:' . (now()->year + 1),
                'adviser_id' => 'required|exists:users,id'
            ]);

            // Verify the selected adviser is a teacher from the same school
            $adviser = \App\Models\User::find($validated['adviser_id']);
            if ($adviser->role !== 'teacher' || $adviser->school_id !== auth()->user()->school_id) {
                return back()->withErrors(['adviser_id' => 'Invalid adviser selection.']);
            }

            \Log::info('Research validation passed with processed images', [
                'title' => $validated['title'],
                'final_abstract_length' => strlen($validated['abstract']),
                'final_chapter1_length' => strlen($validated['chapter1']),
                'image_count_total' => 
                    substr_count($validated['abstract'] ?? '', '/storage/research-images/') +
                    substr_count($validated['chapter1'] ?? '', '/storage/research-images/') +
                    substr_count($validated['chapter2'] ?? '', '/storage/research-images/') +
                    substr_count($validated['chapter3'] ?? '', '/storage/research-images/') +
                    substr_count($validated['chapter4'] ?? '', '/storage/research-images/') +
                    substr_count($validated['chapter5'] ?? '', '/storage/research-images/') +
                    substr_count($validated['references'] ?? '', '/storage/research-images/')
            ]);

            // DEBUG: Check what alignment classes are actually in the HTML
            $debugContent = $validated['chapter1'];
            \Log::info('=== DEBUG: Checking HTML Content ===');
            \Log::info('Contains ql-align-center: ' . (str_contains($debugContent, 'ql-align-center') ? 'YES' : 'NO'));
            \Log::info('Contains ql-align-right: ' . (str_contains($debugContent, 'ql-align-right') ? 'YES' : 'NO'));
            \Log::info('Contains ql-align-left: ' . (str_contains($debugContent, 'ql-align-left') ? 'YES' : 'NO'));

            // Also log a sample of the HTML around images
            if (preg_match('/(<div[^>]*ql-align-center[^>]*>.*?<img[^>]*>.*?<\/div>)/is', $debugContent, $matches)) {
                \Log::info('Center aligned image HTML sample:', ['html' => $matches[1]]);
            }

            // ======== ADD THE NEW DEBUG CODE RIGHT HERE ========
            \Log::info('=== WHAT IS QUILL ACTUALLY GENERATING? ===');
            $sampleContent = $validated['chapter1'];

            // Save the raw HTML to a temporary file so we can see it
            $tempFile = storage_path('logs/quill_html_sample.html');
            file_put_contents($tempFile, $sampleContent);
            \Log::info('Raw HTML saved to: ' . $tempFile);

            // Simple check - does it contain ANY alignment?
            \Log::info('Contains "text-align: center": ' . (str_contains($sampleContent, 'text-align: center') ? 'YES' : 'NO'));
            \Log::info('Contains "text-align:center": ' . (str_contains($sampleContent, 'text-align:center') ? 'YES' : 'NO'));
            \Log::info('Contains "ql-align-center": ' . (str_contains($sampleContent, 'ql-align-center') ? 'YES' : 'NO'));

            // Find the first image and its context
            if (preg_match('/(<[^>]*>.*?<img[^>]*>.*?<\/[^>]*>)/is', $sampleContent, $match)) {
                \Log::info('FIRST IMAGE FOUND:');
                \Log::info('Full context: ' . $match[1]);
                
                // Check what tag wraps the image
                if (preg_match('/<([^\s>]+)/', $match[1], $tagMatch)) {
                    \Log::info('Image is wrapped in: <' . $tagMatch[1] . '>');
                }
            } else {
                \Log::info('NO IMAGES FOUND IN THE EXPECTED FORMAT');
            }

            // Generate PDF FIRST
            $pdfService = new ResearchPdfService();

            \Log::info('Attempting PDF generation...');

            // Prepare data for PDF generation with structured sections
            $pdfData = (object)[
                'title' => $validated['title'],
                'abstract' => $validated['abstract'],
                'chapter1' => $validated['chapter1'],
                'chapter2' => $validated['chapter2'],
                'chapter3' => $validated['chapter3'],
                'chapter4' => $validated['chapter4'],
                'chapter5' => $validated['chapter5'],
                'references' => $validated['references'],
                'members' => $validated['members'],
                'user' => auth()->user(),
                'created_at' => now(),
                'research_year' => $validated['research_year'],
                'adviser' => $adviser
            ];

            $filePath = $pdfService->generatePdf($pdfData);
            \Log::info('PDF generated at: ' . $filePath);

            // Verify file exists
            if (!Storage::disk('public')->exists($filePath)) {
                throw new \Exception('Generated PDF file not found at: ' . $filePath);
            }

            // Create research paper with chapter structure
            $researchPaper = ResearchPaper::create([
                'title' => $validated['title'],
                'abstract' => $validated['abstract'],
                'chapter1' => $validated['chapter1'],
                'chapter2' => $validated['chapter2'],
                'chapter3' => $validated['chapter3'],
                'chapter4' => $validated['chapter4'],
                'chapter5' => $validated['chapter5'],
                'references' => $validated['references'],
                'members' => $validated['members'],
                'research_year' => $validated['research_year'],
                'adviser_id' => $validated['adviser_id'],
                'file_path' => $filePath,
                'status' => 'pending',
                'user_id' => auth()->id()
            ]);

            // Store tags if provided
            if (!empty($request->tag_ids)) {
                $tagIds = json_decode($request->tag_ids, true);
                $researchPaper->tags()->attach($tagIds);

                // Create tag submission record for conflict tracking
                $tagService = new \App\Services\SmartTagService();
                $conflictCount = $tagService->countConflictingSubmissions($tagIds, auth()->user()->school_id, auth()->id());
                $similarityScore = $tagService->calculateSimilarityScore($tagIds, auth()->user()->school_id);
                $similarPapers = $tagService->findSimilarPapersWithScores($tagIds, auth()->user()->school_id);
                
                // Get tag usage stats for this submission
                $tagStats = [];
                foreach ($tagIds as $tagId) {
                    $tag = \App\Models\Tag::find($tagId);
                    if ($tag) {
                        $count = $tag->approved_usage_count ?? 0;
                        $level = 'low';
                        if ($count > 15) $level = 'high';
                        elseif ($count > 5) $level = 'moderate';
                        
                        $tagStats[] = [
                            'id' => $tag->id,
                            'name' => $tag->name,
                            'count' => $count,
                            'level' => $level
                        ];
                    }
                }
                
                // Calculate duplication risk
                $highCount = collect($tagStats)->where('level', 'high')->count();
                $moderateCount = collect($tagStats)->where('level', 'moderate')->count();
                $risk = 'low';
                if ($highCount >= 2) $risk = 'high';
                elseif ($highCount >= 1 && $moderateCount >= 1) $risk = 'moderate';
                elseif ($moderateCount >= 2) $risk = 'moderate';

                \App\Models\ResearchTagSubmission::create([
                    'research_paper_id' => $researchPaper->id,
                    'user_id' => auth()->id(),
                    'tag_combination' => json_encode($tagIds),
                    'status' => 'pending',
                    'similarity_score' => $similarityScore,
                    'similar_papers' => json_encode(array_slice($similarPapers, 0, 5)),
                    'conflict_count' => $conflictCount,
                    'tag_usage_stats' => json_encode($tagStats),
                    'duplication_risk' => $risk,
                ]);
            }

            \Log::info('Research paper created successfully: ' . $researchPaper->id);

            return redirect()->route('research.index')
                ->with('success', 'Research paper submitted successfully! Notification email sent to teacher.');

        } catch (\Exception $e) {
            \Log::error('Research with images submission failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data_keys' => array_keys($request->all())
            ]);
            return redirect()->back()
                ->with('error', 'Failed to submit research: ' . $e->getMessage())
                ->withInput();
        }
    }
    public function show(ResearchPaper $research)
    {
        $user = auth()->user();

        // Authorization logic
        if ($user->role === 'superadmin' ||
            $user->role === 'teacher' ||
            $research->user_id === $user->id ||
            ($research->status === 'approved' && $research->user->school_id === $user->school_id)) {

                // TRACK VIEW
            if ($research->status === 'approved') {
                $this->trackingService->trackView($research, request());
            }

            $research->load(['user.school', 'user.strand', 'approvedBy', 'achievements']);

            // Return different views based on role
            if ($user->role === 'teacher') {
                return view('teacher.research.show', compact('research'));
            } else if ($user->role === 'superadmin') {
                return view('admin.research.show', compact('research'));
            } else {
                return view('research.show', compact('research')); // Student view
            }
        }

        abort(403, 'Unauthorized access to this research paper.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ResearchPaper $researchPaper)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ResearchPaper $researchPaper)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ResearchPaper $researchPaper)
    {
        //
    }

    public function teacherIndex(Request $request)
{
    if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
        abort(403, 'Unauthorized access.');
    }

    // Build query for APPROVED research papers only
    $query = ResearchPaper::with(['user.school', 'user.strand', 'approvedBy']);

    // School filtering
    if (auth()->user()->role === 'teacher') {
        $query->whereHas('user', function($q) {
            $q->where('school_id', auth()->user()->school_id);
        });
    }

    // Only show approved research
    $query->where('proposal_status', ResearchPaper::STATUS_APPROVED);

    // Search functionality
    if ($request->has('search') && !empty($request->search)) {
        $searchTerm = $request->search;
        $query->where(function($q) use ($searchTerm) {
            $q->where('title', 'like', "%{$searchTerm}%")
              ->orWhere('abstract', 'like', "%{$searchTerm}%")
              ->orWhereHas('user', function($q) use ($searchTerm) {
                  $q->where('name', 'like', "%{$searchTerm}%");
              });
        });
    }

    // Filter by Strand
    if ($request->has('strand') && !empty($request->strand)) {
        $strandName = $request->strand;
        $query->whereHas('user.strand', function($q) use ($strandName) {
            $q->where('name', $strandName);
        });
    }

    // Filter by Tag
    if ($request->has('tag_id') && !empty($request->tag_id)) {
        $tagId = $request->tag_id;
        $query->whereHas('tags', function($q) use ($tagId) {
            $q->where('tags.id', $tagId);
        });
    }

    // Show approved research in paginated list
    $approvedResearch = $query->orderBy('final_approved_at', 'desc')->paginate(20);
    
    // For compatibility with the view, create empty pending paginator
    $pendingResearch = ResearchPaper::query()->whereRaw('1 = 0')->paginate(0);
    
    return view('teacher.research', compact('pendingResearch', 'approvedResearch'));
}

    /**
     * Show only proposals (Page 1) for teacher review
     */
    public function teacherProposals(Request $request)
    {
        if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        // Build base query
        $query = ResearchPaper::with(['user.school', 'user.strand', 'tags'])
            ->whereHas('user', function($q) {
                $q->where('school_id', auth()->user()->school_id);
            });
        
        // Filter by proposal status
        $proposalStatus = $request->get('proposal_status', 'pending');
        if ($proposalStatus === 'revision') {
            $query->where('proposal_status', ResearchPaper::STATUS_PROPOSAL_REVISION);
        } else {
            // Default to pending
            $query->where('proposal_status', ResearchPaper::STATUS_PENDING_PROPOSAL);
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('abstract', 'like', "%{$searchTerm}%")
                  ->orWhereHas('user', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }

        // Risk Level filtering is done on-the-fly via alerts API
        // Not stored in database, so we skip it here

        // Filter by Strand
        if ($request->has('strand') && !empty($request->strand)) {
            $strandName = $request->strand;
            $query->whereHas('user.strand', function($q) use ($strandName) {
                $q->where('name', $strandName);
            });
        }

        // Filter by Tag
        if ($request->has('tag_id') && !empty($request->tag_id)) {
            $tagId = $request->tag_id;
            $query->whereHas('tags', function($q) use ($tagId) {
                $q->where('tags.id', $tagId);
            });
        }

        // Only show pending proposals and proposals needing revision
        $pendingResearch = $query->orderBy('created_at', 'desc')
            ->paginate(20, ['*'], 'pending_page');

        // Calculate overall risk for each proposal using SmartTagService
        $smartTagService = app(\App\Services\SmartTagService::class);
        $pendingResearch->getCollection()->transform(function($research) use ($smartTagService) {
            try {
                $tagIds = $research->tags->pluck('id')->toArray();
                $analysis = $smartTagService->getComprehensiveSimilarityCheck(
                    $research->title,
                    $research->abstract,
                    $tagIds,
                    auth()->user()->school_id,
                    $research->user_id
                );
                $research->overall_risk_level = $analysis['overall_risk']['level'];
            } catch (\Exception $e) {
                $research->overall_risk_level = 'LOW';
            }
            return $research;
        });

        // Empty approved paginator for view compatibility
        $approvedResearch = ResearchPaper::query()->whereRaw('1 = 0')->paginate(0, ['*'], 'approved_page');

        // Get available strands and tags for filter dropdowns
        $schoolId = auth()->user()->school_id;
        $strands = \App\Models\Strand::whereIn('id', 
            \App\Models\User::where('school_id', $schoolId)->pluck('strand_id')
        )->orderBy('name')->get();
        
        $tags = \App\Models\Tag::orderBy('name')->get();

        return view('teacher.research', compact('pendingResearch', 'approvedResearch', 'strands', 'tags'));
    }

    /**
     * Show only full research submissions (Page 2) for teacher review
     */
    public function teacherFull(Request $request)
    {
        if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        // Build query for pending final reviews
        $pendingQuery = ResearchPaper::with(['user.school', 'user.strand', 'tags'])
            ->whereHas('user', function($q) {
                $q->where('school_id', auth()->user()->school_id);
            })
            ->where('proposal_status', ResearchPaper::STATUS_PENDING_FINAL);

        // Apply filters to pending query
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $pendingQuery->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('abstract', 'like', "%{$searchTerm}%")
                  ->orWhereHas('user', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }

        // Risk Level filtering is done on-the-fly via alerts API
        // Not stored in database, so we skip it here

        if ($request->has('strand') && !empty($request->strand)) {
            $strandName = $request->strand;
            $pendingQuery->whereHas('user.strand', function($q) use ($strandName) {
                $q->where('name', $strandName);
            });
        }

        if ($request->has('tag_id') && !empty($request->tag_id)) {
            $tagId = $request->tag_id;
            $pendingQuery->whereHas('tags', function($q) use ($tagId) {
                $q->where('tags.id', $tagId);
            });
        }

        // Build query for approved full research
        $approvedQuery = ResearchPaper::with(['user.school', 'user.strand', 'tags'])
            ->whereHas('user', function($q) {
                $q->where('school_id', auth()->user()->school_id);
            })
            ->where('proposal_status', ResearchPaper::STATUS_APPROVED);

        // Apply same filters to approved query
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $approvedQuery->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('abstract', 'like', "%{$searchTerm}%")
                  ->orWhereHas('user', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }

        // Risk Level filtering is done on-the-fly via alerts API
        // Not stored in database, so we skip it here

        if ($request->has('strand') && !empty($request->strand)) {
            $strandName = $request->strand;
            $approvedQuery->whereHas('user.strand', function($q) use ($strandName) {
                $q->where('name', $strandName);
            });
        }

        if ($request->has('tag_id') && !empty($request->tag_id)) {
            $tagId = $request->tag_id;
            $approvedQuery->whereHas('tags', function($q) use ($tagId) {
                $q->where('tags.id', $tagId);
            });
        }

        $pendingResearch = $pendingQuery->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'pending_page');

        $approvedResearch = $approvedQuery->orderBy('final_approved_at', 'desc')
            ->paginate(10, ['*'], 'approved_page');

        // Get available strands and tags for filter dropdowns
        $schoolId = auth()->user()->school_id;
        $strands = \App\Models\Strand::whereIn('id', 
            \App\Models\User::where('school_id', $schoolId)->pluck('strand_id')
        )->orderBy('name')->get();
        
        $tags = \App\Models\Tag::orderBy('name')->get();

        return view('teacher.research', compact('pendingResearch', 'approvedResearch', 'strands', 'tags'));
    }

    /**
     * Get research details for modal (AJAX)
     */
    public function getResearchDetails(ResearchPaper $researchPaper)
    {
        if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        $researchPaper->load(['user.school', 'user.strand', 'tags']);

        return response()->json([
            'title' => $researchPaper->title,
            'student_name' => $researchPaper->user->name,
            'school' => $researchPaper->user->school->name ?? 'N/A',
            'strand' => $researchPaper->user->strand->name ?? null,
            'date_submitted' => $researchPaper->created_at->format('F j, Y g:i A'),
            'members' => $researchPaper->members,
            'abstract' => $researchPaper->abstract,
            'tags' => $researchPaper->tags->pluck('name')->toArray()
        ]);
    }

    /**
     * Teacher approves proposal (Page 1) - Student can proceed to upload full research
     */
    public function approveProposal(ResearchPaper $researchPaper, Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        if ($researchPaper->user->school_id !== auth()->user()->school_id) {
            abort(403, 'You can only approve proposals from your own school.');
        }

        $researchPaper->update([
            'proposal_status' => ResearchPaper::STATUS_PENDING_FINAL,
            'proposal_feedback' => $request->input('proposal_feedback', ''),
            'proposal_approved_at' => now()
        ]);

        // Notify student
        $researchPaper->user->notify(new ResearchPaperApproved($researchPaper));

        return redirect()->route('teacher.research.index')
            ->with('success', 'Proposal approved! Student can now upload the full research.');
    }

    /**
     * Teacher requests revision on proposal (Page 1)
     */
    public function reviseProposal(ResearchPaper $researchPaper, Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        if ($researchPaper->user->school_id !== auth()->user()->school_id) {
            abort(403);
        }

        $request->validate([
            'proposal_feedback' => 'required|string|min:10'
        ]);

        $researchPaper->update([
            'proposal_status' => ResearchPaper::STATUS_PROPOSAL_REVISION,
            'proposal_feedback' => $request->proposal_feedback
        ]);

        // Notify student with revision request
        $researchPaper->user->notify(new ResearchPaperRejected($researchPaper));

        return redirect()->route('teacher.research.index')
            ->with('success', 'Revision requested. Student has been notified.');
    }

    /**
     * Teacher approves final research (Page 2) - Increments tag usage counts
     */
    public function approveFinal(ResearchPaper $researchPaper, Request $request)
    {
        \Log::info('approveFinal called', ['research_id' => $researchPaper->id, 'user' => auth()->id()]);

        if (auth()->user()->role !== 'teacher') {
            \Log::error('approveFinal: Not a teacher');
            abort(403);
        }

        if ($researchPaper->user->school_id !== auth()->user()->school_id) {
            \Log::error('approveFinal: School mismatch');
            abort(403);
        }

        if ($researchPaper->proposal_status !== ResearchPaper::STATUS_PENDING_FINAL) {
            \Log::error('approveFinal: Wrong status', ['status' => $researchPaper->proposal_status]);
            return back()->with('error', 'This research is not ready for final approval.');
        }

        \Log::info('approveFinal: Starting approval process');

        try {
            // Generate Research ID
            $researchId = ResearchPaper::generateResearchId(
                $researchPaper->school_code,
                $researchPaper->research_year ?? now()->year
            );
            
            \Log::info('approveFinal: Generated research ID', ['research_id' => $researchId]);

            // Regenerate PDF with Research ID
            $pdfService = new ResearchPdfService();
            $pdfData = (object)[
                'title' => $researchPaper->title,
                'abstract' => $researchPaper->abstract,
                'chapter1' => $researchPaper->chapter1,
                'chapter2' => $researchPaper->chapter2,
                'chapter3' => $researchPaper->chapter3,
                'chapter4' => $researchPaper->chapter4,
                'chapter5' => $researchPaper->chapter5,
                'references' => $researchPaper->references,
                'members' => $researchPaper->members,
                'user' => $researchPaper->user,
                'created_at' => $researchPaper->created_at,
                'research_year' => $researchPaper->research_year,
                'research_id' => $researchId,
                'approved_by' => auth()->user(),
                'adviser' => $researchPaper->adviser
            ];

            $newFilePath = $pdfService->generatePdf($pdfData);

            // Update to approved status
            $researchPaper->update([
                'status' => 'approved',
                'proposal_status' => ResearchPaper::STATUS_APPROVED,
                'approved_by' => auth()->id(),
                'research_id' => $researchId,
                'file_path' => $newFilePath,
                'feedback' => $request->input('feedback', ''),
                'final_approved_at' => now()
            ]);

            // Increment tag usage counts
            $tagService = new \App\Services\SmartTagService();
            $tagService->updateTagUsageAfterApproval($researchPaper);
            
            \Log::info('approveFinal: Tag counts updated');

            // Update tag submission status
            if ($researchPaper->tagSubmission) {
                $researchPaper->tagSubmission->update(['status' => 'approved']);
            }

            // Notify student
            $researchPaper->user->notify(new ResearchPaperApproved($researchPaper));
            
            \Log::info('approveFinal: Success! Redirecting...');

            return redirect()->route('teacher.research.index')
                ->with('success', 'Research paper fully approved! Research ID: ' . $researchId);

        } catch (\Exception $e) {
            \Log::error('approveFinal: Exception caught', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Approval failed: ' . $e->getMessage());
        }
    }

    public function approve(ResearchPaper $researchPaper)
    {
        if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        // Teacher can only approve their school's research
        if (auth()->user()->role === 'teacher' &&
            $researchPaper->user->school_id !== auth()->user()->school_id) {
            abort(403, 'You can only approve research from your own school.');
        }

        // Generate Research ID first (now with 4 digits)
        $researchId = \App\Models\ResearchPaper::generateResearchId(
            $researchPaper->school_code,
            $researchPaper->research_year ?? now()->year
        );

        // REGENERATE PDF WITH RESEARCH ID AND CHAPTER STRUCTURE
        try {
            $pdfService = new ResearchPdfService();

            // Prepare data for PDF generation with Research ID and chapter structure
            $pdfData = (object)[
                'title' => $researchPaper->title,
                'abstract' => $researchPaper->abstract,
                'chapter1' => $researchPaper->chapter1,
                'chapter2' => $researchPaper->chapter2,
                'chapter3' => $researchPaper->chapter3,
                'chapter4' => $researchPaper->chapter4,
                'chapter5' => $researchPaper->chapter5,
                'references' => $researchPaper->references,
                'members' => $researchPaper->members,
                'user' => $researchPaper->user,
                'created_at' => $researchPaper->created_at,
                'research_year' => $researchPaper->research_year,
                'research_id' => $researchId,
                'approved_by' => auth()->user(),
                'adviser' => $researchPaper->adviser
            ];

            $newFilePath = $pdfService->generatePdf($pdfData);
            \Log::info('PDF regenerated with Research ID: ' . $researchId);

        } catch (\Exception $e) {
            \Log::error('PDF regeneration failed during approval: ' . $e->getMessage());
            $newFilePath = $researchPaper->file_path; // Keep old file if regeneration fails
        }

        $researchPaper->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'research_id' => $researchId,
            'file_path' => $newFilePath,
            'feedback' => request('feedback', '')
        ]);

        // Send approval email to student
        $researchPaper->user->notify(new ResearchPaperApproved($researchPaper));

        return redirect()->route('teacher.research.index')
            ->with('success', 'Research paper approved successfully! Notification email sent to student. Research ID: ' . $researchId);
    }

    public function reject(ResearchPaper $researchPaper)
    {
        if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        // Teacher can only reject their school's research
        if (auth()->user()->role === 'teacher' &&
            $researchPaper->user->school_id !== auth()->user()->school_id) {
            abort(403, 'You can only reject research from your own school.');
        }

        $researchPaper->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'feedback' => request('feedback', 'Approval denied. Please review submission guidelines.')
        ]);

        // Send rejection email to student
        $researchPaper->user->notify(new ResearchPaperRejected($researchPaper, request('feedback')));

        return redirect()->route('teacher.research.index')
            ->with('success', 'Research paper rejected. Notification email sent to student.');
    }

    /**
     * Request full research revision from student
     */
    public function requestFullResearchRevision(ResearchPaper $researchPaper)
    {
        // Authorization checks
        if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        if (auth()->user()->role === 'teacher' &&
            $researchPaper->user->school_id !== auth()->user()->school_id) {
            abort(403, 'You can only request revisions for your school\'s research.');
        }

        // Validate feedback
        $feedback = request('feedback', '');
        if (strlen($feedback) < 10) {
            return back()->with('error', 'Please provide detailed feedback (minimum 10 characters).');
        }

        // Update status to full research revision
        $researchPaper->update([
            'proposal_status' => ResearchPaper::STATUS_FULL_RESEARCH_REVISION,
            'full_research_feedback' => $feedback
        ]);

        // Send notification to student
        $researchPaper->user->notify(new ResearchResetToPending($researchPaper));

        return back()->with('success', 'Student has been notified to revise their full research submission.');
    }

    public function export(Request $request)
    {
        if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized access.');
        }

        // Build the same query as teacherIndex()
        $query = ResearchPaper::with(['user.school', 'user.strand', 'approvedBy']);

        // School filtering
        if (auth()->user()->role === 'teacher') {
            $query->whereHas('user', function($q) {
                $q->where('school_id', auth()->user()->school_id);
            });
        }

        // Search filter
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('abstract', 'like', "%{$searchTerm}%")
                  ->orWhereHas('user', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }

        // Status filter
        if ($request->has('status') && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }

        $research = $query->orderBy('created_at', 'desc')->get();

        // Generate CSV content
        $csv = "Research Title,Student Name,Research Members,School,Strand,Status,Submitted Date,Reviewed By,Abstract Preview\n";

        foreach ($research as $paper) {
            $line = [
                '"' . str_replace('"', '""', $paper->title) . '"',
                '"' . str_replace('"', '""', $paper->user->name) . '"',
                '"' . str_replace('"', '""', $paper->members ?? 'N/A') . '"',
                '"' . str_replace('"', '""', $paper->user->school->name ?? 'N/A') . '"',
                '"' . str_replace('"', '""', $paper->user->strand->name ?? 'N/A') . '"',
                '"' . ucfirst($paper->status) . '"',
                '"' . $paper->created_at->format('M d, Y g:i A') . '"',
                '"' . str_replace('"', '""', $paper->approvedBy->name ?? 'N/A') . '"',
                '"' . str_replace('"', '""', \Illuminate\Support\Str::limit($paper->abstract, 100)) . '"'
            ];
            $csv .= implode(',', $line) . "\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="research-export-'.date('Y-m-d').'.csv"'
        ]);
    }

    public function browseAll(Request $request)
    {
        $user = auth()->user();

        // Only show approved research papers from ALL schools
        $query = ResearchPaper::with(['user' => function($query) {
                $query->withTrashed(); // Include deactivated users
            }, 'user.school', 'user.strand'])
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('abstract', 'like', "%{$searchTerm}%")
                  ->orWhereHas('user', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  })
                  ->orWhereHas('user.school', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  })
                  ->orWhereHas('user.strand', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }

        // School filter
        if ($request->has('school_id') && !empty($request->school_id)) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('school_id', $request->school_id);
            });
        }

        // Strand filter
        if ($request->has('strand_id') && !empty($request->strand_id)) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('strand_id', $request->strand_id);
            });
        }

        $researchPapers = $query->paginate(10);
        $schools = \App\Models\School::all();
        $strands = \App\Models\Strand::all();

        // Return different views based on role
        if ($user->role === 'teacher') {
            return view('teacher.research.browse', compact('researchPapers', 'schools', 'strands', 'user'));
        } else {
            return view('admin.research.browse', compact('researchPapers', 'schools', 'strands', 'user'));
        }
    }

    /**
     * Show research paper details for teachers
     */
    public function teacherShow(ResearchPaper $researchPaper)
    {
        // Authorization - teachers can view pending final or approved research
        if (!in_array($researchPaper->proposal_status, [
            ResearchPaper::STATUS_PENDING_FINAL,
            ResearchPaper::STATUS_APPROVED
        ])) {
            abort(403, 'You can only view pending or approved research papers.');
        }
        // TRACK VIEW FOR TEACHERS - ADD THIS
    $this->trackingService->trackView($researchPaper, request());

        // Load relationships
        $researchPaper->load(['user.school', 'user.strand', 'approvedBy']);

        // Pass as $research to match the view expectation
        return view('teacher.research.show', ['research' => $researchPaper]);
    }

    /**
     * Show research paper details for admin
     */
    public function adminShow(ResearchPaper $researchPaper)
    {
        // Authorization - admin can view any research

        // TRACK VIEW FOR ADMIN - ADD THIS (only if research is approved)
    if ($researchPaper->status === 'approved') {
        $this->trackingService->trackView($researchPaper, request());
    }

        $researchPaper->load(['user.school', 'user.strand', 'approvedBy']);

        return view('admin.research.show', ['research' => $researchPaper]);
    }

    /**
     * Reset approved research back to pending status
     */
    public function resetToPending(ResearchPaper $researchPaper)
    {
        \Log::info('resetToPending called', ['research_id' => $researchPaper->id]);
        
        if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        // Teacher can only reset their school's research
        if (auth()->user()->role === 'teacher' &&
            $researchPaper->user->school_id !== auth()->user()->school_id) {
            abort(403, 'You can only reset research from your own school.');
        }

        // Only allow resetting approved research (check proposal_status, not status)
        if ($researchPaper->proposal_status !== ResearchPaper::STATUS_APPROVED) {
            \Log::warning('Not approved status', ['proposal_status' => $researchPaper->proposal_status]);
            return redirect()->back()
                ->with('error', 'Only approved research papers can be reset to pending.');
        }

        // Reset to pending and clear approval data
        \Log::info('Updating research paper', ['id' => $researchPaper->id]);
        $researchPaper->update([
            'status' => 'pending',
            'proposal_status' => ResearchPaper::STATUS_PENDING_FINAL,
            'approved_by' => null,
            'final_approved_at' => null
        ]);
        
        // Force refresh the research paper instance to ensure DB changes are persisted
        $researchPaper->refresh();
        
        \Log::info('Research paper reset', [
            'id' => $researchPaper->id,
            'status' => $researchPaper->status,
            'proposal_status' => $researchPaper->proposal_status
        ]);

        return redirect()->route('teacher.research.index')
            ->with('success', 'Research paper reset to pending status successfully! Teacher can now review it again.');
    }

    /**
     * Reset approved research back to pending status (Admin version)
     */
    public function adminResetToPending(ResearchPaper $researchPaper)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Unauthorized action. Only administrators can access this.');
        }

        // Only allow resetting approved research (check proposal_status, not status)
        if ($researchPaper->proposal_status !== ResearchPaper::STATUS_APPROVED) {
            return redirect()->back()
                ->with('error', 'Only approved research papers can be reset to pending.');
        }

        // Reset to pending but KEEP the existing feedback
        $researchPaper->update([
            'status' => 'pending',
            'proposal_status' => ResearchPaper::STATUS_PENDING_FINAL,
            'approved_by' => null,
            'final_approved_at' => null
        ]);

        $schoolId = $researchPaper->user->school_id;

        $teachers = \App\Models\User::where('role', 'teacher')
            ->where('school_id', $schoolId)
            ->get();

        foreach ($teachers as $teacher) {
            $teacher->notify(new ResearchResetToPending($researchPaper));
        }

        return redirect()->route('admin.research.browse')
            ->with('success', 'Research paper reset to pending status successfully! Teachers from ' . $researchPaper->user->school->name . ' have been notified.');
    }

    /**
     * Show all pending research papers across all schools (Admin only)
     */
    public function adminPendingResearch(Request $request)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Unauthorized access. Only administrators can access this page.');
        }

        // Build query for pending research from ALL schools
        $query = ResearchPaper::with(['user.school', 'user.strand'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('abstract', 'like', "%{$searchTerm}%")
                  ->orWhereHas('user', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%")
                        ->orWhere('email', 'like', "%{$searchTerm}%");
                  })
                  ->orWhereHas('user.school', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  })
                  ->orWhereHas('user.strand', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }

        // School filter
        if ($request->has('school_id') && !empty($request->school_id)) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('school_id', $request->school_id);
            });
        }

        // Strand filter
        if ($request->has('strand_id') && !empty($request->strand_id)) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('strand_id', $request->strand_id);
            });
        }

        $pendingResearch = $query->paginate(5);
        $schools = \App\Models\School::all();
        $strands = \App\Models\Strand::all();

        return view('admin.research.pending', compact('pendingResearch', 'schools', 'strands'));
    }

    // Debug method - KEEP THIS FOR NOW
    public function debugStudentResearch()
    {
        $user = auth()->user();
        $researchPapers = ResearchPaper::where('user_id', $user->id)->get();
        
        echo "<h2>Debug: Student Research Papers</h2>";
        echo "User ID: " . $user->id . "<br>";
        echo "User Name: " . $user->name . "<br>";
        echo "Total Research Papers: " . $researchPapers->count() . "<br><br>";

        if ($researchPapers->count() > 0) {
            foreach($researchPapers as $paper) {
                echo "<div style='border: 2px solid blue; padding: 10px; margin: 10px;'>";
                echo "<strong>ID:</strong> " . $paper->id . "<br>";
                echo "<strong>Title:</strong> " . $paper->title . "<br>";
                echo "<strong>Status:</strong> " . $paper->status . "<br>";
                echo "<strong>Content Length:</strong> " . strlen($paper->content ?? 'NULL') . " characters<br>";
                echo "<strong>File Path:</strong> " . ($paper->file_path ?? 'NULL') . "<br>";
                echo "<strong>Created:</strong> " . $paper->created_at . "<br>";
                echo "<strong>Has File:</strong> " . (Storage::disk('public')->exists($paper->file_path) ? 'YES' : 'NO') . "<br>";
                echo "</div>";
            }
        } else {
            echo "<p style='color: red;'>No research papers found for this user!</p>";
        }

        // Also check all research papers in the system
        $allPapers = ResearchPaper::all();
        echo "<h2>All Research Papers in System:</h2>";
        echo "Total: " . $allPapers->count() . "<br>";

        foreach($allPapers as $paper) {
            echo "<div style='border: 1px solid gray; padding: 5px; margin: 5px;'>";
            echo "ID: " . $paper->id . " | Title: " . $paper->title . " | User: " . $paper->user->name . " | Status: " . $paper->status;
            echo "</div>";
        }

        die();
    }

    /**
 * Download research paper PDF
 */
    public function download(ResearchPaper $researchPaper)
    {
        // Authorization - same logic as show method
        $user = auth()->user();
        
        if ($user->role === 'superadmin' ||
            $user->role === 'teacher' ||
            $researchPaper->user_id === $user->id ||
            ($researchPaper->status === 'approved' && $researchPaper->user->school_id === $user->school_id)) {

            // Check if file exists
            if (!Storage::disk('public')->exists($researchPaper->file_path)) {
                abort(404, 'Research paper file not found.');
            }

            // TRACK DOWNLOAD
            $this->trackingService->trackDownload($researchPaper, request());

            return Storage::disk('public')->download($researchPaper->file_path, $researchPaper->title . '.pdf');
        }

        abort(403, 'Unauthorized access to this research paper.');
    }

    /**
 * Process base64 images in ALL chapter fields and convert to file paths
 */
private function processAllChapterImages($requestData)
{
    $processedData = [];
    $chapterFields = ['abstract', 'chapter1', 'chapter2', 'chapter3', 'chapter4', 'chapter5', 'references'];
    
    foreach ($chapterFields as $field) {
        if (isset($requestData[$field]) && str_contains($requestData[$field], 'data:image')) {
            $processedData[$field] = $this->processBase64Images($requestData[$field]);
            \Log::info("Processed images in $field", [
                'original_length' => strlen($requestData[$field]),
                'processed_length' => strlen($processedData[$field])
            ]);
        } else {
            $processedData[$field] = $requestData[$field] ?? null;
        }
    }
    
    return $processedData;
}

/**
 * Convert base64 images to actual files and return content with file paths
 */
    private function processBase64Images($content)
    {
        // Create directory for research images
        $imageDir = 'research-images/' . date('Y-m');
        $fullPath = public_path('storage/' . $imageDir);
        if (!file_exists($fullPath)) {
            mkdir($fullPath, 0755, true);
        }

        // Find all base64 images and replace with file paths
        $processedContent = preg_replace_callback('/data:image\/([^;]+);base64,([^"\'\)]+)/', function($matches) use ($imageDir) {
            $imageType = $matches[1]; // png, jpeg, etc.
            $base64Data = $matches[2];
            
            // Generate unique filename
            $filename = uniqid() . '_' . time() . '.' . $imageType;
            $filePath = $imageDir . '/' . $filename;
            $fullFilePath = public_path('storage/' . $filePath);
            
            try {
                // Save image file
                file_put_contents($fullFilePath, base64_decode($base64Data));
                \Log::info("Image saved: " . $filePath, ['size' => strlen($base64Data)]);
                
                // Return file path for storage
                return '/storage/' . $filePath;
            } catch (\Exception $e) {
                \Log::error("Failed to save image: " . $e->getMessage());
                return $matches[0]; // Return original if failed
            }
        }, $content);

        return $processedContent;
    }

    // Add new method for popular research
    public function popularResearch(Request $request)
    {
        $user = auth()->user();
        
        $popularResearch = $this->trackingService->getPopularResearch(10, 30);
        $mostDownloaded = $this->trackingService->getMostDownloadedResearch(10, 30);

        if ($user->role === 'teacher') {
            return view('teacher.research.popular', compact('popularResearch', 'mostDownloaded'));
        } else if ($user->role === 'superadmin') {
            return view('admin.research.popular', compact('popularResearch', 'mostDownloaded'));
        } else {
            return view('research.popular', compact('popularResearch', 'mostDownloaded'));
        }
    }

    /**
     * Get proposal similarity check data for modal
     * API Endpoint: GET /api/research/{research}/similarity-check
     */
    public function proposalSimilarityCheck($id)
    {
        try {
            $researchPaper = ResearchPaper::with('user', 'tags')->find($id);
            
            if (!$researchPaper || !$researchPaper->user) {
                return response()->json(['error' => 'Research paper not found'], 404);
            }
            
            // Get tag IDs
            $tagIds = $researchPaper->tags()->pluck('tags.id')->toArray();
            
            // Use SmartTagService for real analysis
            $smartTagService = new \App\Services\SmartTagService();
            
            try {
                $analysis = $smartTagService->getComprehensiveSimilarityCheck(
                    $researchPaper->title,
                    $researchPaper->abstract ?? '',
                    $tagIds,
                    $researchPaper->user->school_id,
                    $researchPaper->user_id
                );
                
                $tagStats = [];
                if (isset($analysis['tags']['tag_stats'])) {
                    foreach ($analysis['tags']['tag_stats'] as $stat) {
                        $tagStats[] = [
                            'name' => $stat['name'] ?? 'Unknown',
                            'count' => $stat['count'] ?? 0,
                            'total' => $stat['total'] ?? 0,
                            'level' => $stat['level'] ?? 'low'
                        ];
                    }
                }
                
                // Build tags array for display
                $tagsArray = $researchPaper->tags->map(function($tag) {
                    return [
                        'id' => $tag->id,
                        'name' => $tag->name
                    ];
                })->values()->toArray();
                
                return response()->json([
                    'title' => $analysis['title']['value'] ?? $researchPaper->title,
                    'abstract' => $researchPaper->abstract,
                    'tags' => $tagsArray,
                    'title_uniqueness_score' => (int) ($analysis['title']['uniqueness_percentage'] ?? 85),
                    'title_analysis_message' => $analysis['title']['feedback'] ?? 'Title analysis complete',
                    'tag_stats' => $tagStats,
                    'combination_papers' => $analysis['tags']['combination_papers'] ?? 0,
                    'selected_tag_ids' => $tagIds,
                    'similar_papers' => $analysis['similar_papers'] ?? [],
                    'keyword_overlap' => (int) ($analysis['abstract']['keyword_overlap'] ?? 0),
                    'abstract_feedback' => $analysis['abstract']['feedback'] ?? 'Abstract analysis complete',
                    'overall_risk' => $analysis['overall_risk']['level'] ?? 'low',
                    'overall_risk_message' => $analysis['overall_risk']['message'] ?? 'Proceed with review',
                    'teacher_recommendations' => $this->generateRecommendations($analysis['overall_risk']['level'] ?? 'low')
                ]);
            } catch (\Exception $analysisError) {
                // Fallback if analysis fails
                \Log::warning('SmartTagService analysis failed', ['error' => $analysisError->getMessage()]);
                
                // Build tags array for display
                $tagsArray = $researchPaper->tags->map(function($tag) {
                    return [
                        'id' => $tag->id,
                        'name' => $tag->name
                    ];
                })->values()->toArray();
                
                return response()->json([
                    'title' => $researchPaper->title,
                    'abstract' => $researchPaper->abstract,
                    'tags' => $tagsArray,
                    'title_uniqueness_score' => 70,
                    'title_analysis_message' => 'Basic title uniqueness - full analysis unavailable',
                    'tag_stats' => [],
                    'selected_tag_ids' => $tagIds,
                    'similar_papers' => [],
                    'keyword_overlap' => 0,
                    'abstract_feedback' => 'Review abstract content',
                    'overall_risk' => 'moderate',
                    'overall_risk_message' => 'Manual review recommended',
                    'teacher_recommendations' => ['Review proposal thoroughly', 'Check for similar research manually']
                ]);
            }
            
        } catch (\Exception $e) {
            \Log::error('proposalSimilarityCheck failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to analyze proposal'], 500);
        }
    }

    /**
     * Get papers with a specific tag combination
     * Query params: tag_ids (comma-separated or JSON array)
     */
    public function getPapersWithTagCombination(Request $request)
    {
        try {
            $tagIds = $request->input('tag_ids');
            
            if (!$tagIds) {
                return response()->json(['papers' => []]);
            }

            // Parse tag IDs - handle both formats
            if (is_string($tagIds)) {
                if (str_starts_with($tagIds, '[')) {
                    $tagIds = json_decode($tagIds, true);
                } else {
                    $tagIds = explode(',', $tagIds);
                }
            }

            $tagIds = array_map('intval', $tagIds);
            sort($tagIds);

            // Find all papers (both pending and approved) with this exact tag combination
            $papers = ResearchPaper::with('user', 'tags')
                ->whereHas('tags', function($query) use ($tagIds) {
                    $query->whereIn('tag_id', $tagIds);
                })
                ->get()
                ->filter(function($paper) use ($tagIds) {
                    $paperTagIds = $paper->tags->pluck('id')->toArray();
                    sort($paperTagIds);
                    return $paperTagIds === $tagIds;
                })
                ->map(function($paper) {
                    return [
                        'id' => $paper->id,
                        'title' => $paper->title,
                        'student' => $paper->user->name,
                        'status' => $paper->status,
                        'proposal_status' => $paper->proposal_status,
                        'abstract' => substr($paper->abstract ?? '', 0, 150) . (strlen($paper->abstract ?? '') > 150 ? '...' : ''),
                        'created_at' => $paper->created_at->format('M j, Y'),
                        'tags' => $paper->tags->pluck('name')->toArray()
                    ];
                })
                ->values();

            return response()->json(['papers' => $papers]);
        } catch (\Exception $e) {
            \Log::error('getPapersWithTagCombination failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to fetch papers'], 500);
        }
    }
    
    private function formatTagStats($tagsData)
    {
        return array_map(function($tag) {
            return [
                'name' => $tag['name'] ?? 'Unknown',
                'count' => $tag['count'] ?? 0,
                'total' => $tag['total'] ?? 0,
                'level' => $tag['level'] ?? 'low'
            ];
        }, $tagsData['tag_stats'] ?? []);
    }
    
    private function generateRecommendations($riskLevel)
    {
        $recommendations = [
            'low' => [
                'This proposal appears sufficiently unique and ready for approval consideration',
                'Tags and title show good differentiation from existing research',
                'Focus approval decision on other evaluation criteria'
            ],
            'moderate' => [
                'Review the listed similar papers to assess uniqueness of approach',
                'Verify the student\'s unique contribution or methodology differs significantly',
                'Consider requesting revision only if duplication is substantial'
            ],
            'high' => [
                'Significant duplication detected - consider requesting revision',
                'Student should clarify their unique methodology or perspective',
                'Review similar papers to determine if revision is necessary'
            ]
        ];
        
        return $recommendations[$riskLevel] ?? ['Review proposal for approval'];
    }

}