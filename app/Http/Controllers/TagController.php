<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\ResearchPaper;
use App\Models\ResearchTagSubmission;
use App\Models\FrozenTagCombination;
use App\Services\SmartTagService;
use Illuminate\Http\Request;

class TagController extends Controller
{
    protected $tagService;

    public function __construct(SmartTagService $tagService)
    {
        $this->tagService = $tagService;
    }

    /**
     * Get all tags by category
     */
    public function getTagsByCategory($category)
    {
        $tags = Tag::where('category', $category)
            ->where('is_hidden', false)
            ->get()
            ->map(function ($tag) {
                return [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'slug' => $tag->slug,
                    'category' => $tag->category,
                    'usage_count' => $tag->usage_count,
                    'approved_usage_count' => $tag->approved_usage_count ?? 0,
                    'is_frozen' => $tag->is_frozen,
                ];
            });

        return response()->json($tags);
    }

    /**
     * Get tag feedback for live feedback during selection
     */
    /**
     * Get tag feedback (Legacy - kept for backward compatibility)
     * New implementations should use getStudentWarning instead
     */
    public function getTagFeedback(Request $request)
    {
        $tagIds = $request->input('tag_ids', []);
        $schoolId = auth()->user()->school_id;

        if (empty($tagIds)) {
            return response()->json([
                'status' => 'empty',
                'message' => 'Select tags to get feedback',
            ]);
        }

        // Redirect to new student warning system
        return $this->getStudentWarning($request);
    }

    /**
     * Check conflicts for teacher dashboard
     */
    public function getSchoolConflicts()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Only teachers can access conflict dashboard');
        }

        $schoolId = auth()->user()->school_id;
        $conflicts = $this->tagService->getConflictingSubmissionsForSchool($schoolId);

        return response()->json([
            'total_conflicts' => $conflicts->count(),
            'conflicts' => $conflicts->map(function ($submission) {
                // Get tag IDs from combination
                $tagIds = is_array($submission->tag_combination) 
                    ? $submission->tag_combination 
                    : json_decode($submission->tag_combination, true);
                
                // Get actual tag names
                $tags = \App\Models\Tag::whereIn('id', $tagIds)->pluck('name', 'id');
                
                return [
                    'id' => $submission->id,
                    'student' => $submission->user->name,
                    'research_title' => $submission->researchPaper ? $submission->researchPaper->title : 'N/A',
                    'tags' => $tags->values()->toArray(), // Array of tag names
                    'tag_ids' => $tagIds, // Keep IDs for reference
                    'submitted_at' => $submission->created_at,
                    'conflict_count' => $submission->conflict_count,
                ];
            }),
        ]);
    }

    /**
     * Freeze tag combination
     */
    public function freezeTagCombination(Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Only teachers can freeze tags');
        }

        $request->validate([
            'tag_ids' => 'required|array|min:1',
            'tag_ids.*' => 'integer|exists:tags,id',
            'restriction_level' => 'required|in:warning,restricted,hidden',
            'reason' => 'nullable|string|max:500',
        ]);

        sort($request->tag_ids);
        $combination = implode(',', $request->tag_ids);

        FrozenTagCombination::create([
            'school_id' => auth()->user()->school_id,
            'tag_combination' => $combination,
            'restriction_level' => $request->restriction_level,
            'reason' => $request->reason,
            'frozen_by' => auth()->id(),
            'frozen_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tag combination frozen successfully',
        ]);
    }

    /**
     * Get heat map data for strands and topics
     */
    public function getHeatmap()
    {
        $schoolId = auth()->user()->school_id;

        // Get strand usage (using approved_usage_count from database)
        $strands = Tag::where('category', 'strand')
            ->get()
            ->map(function ($tag) {
                return [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'count' => $tag->approved_usage_count ?? $tag->usage_count ?? 0,
                ];
            });

        // Get topic usage (using approved_usage_count from database)
        $topics = Tag::where('category', 'topic')
            ->get()
            ->map(function ($tag) {
                return [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'count' => $tag->approved_usage_count ?? $tag->usage_count ?? 0,
                ];
            });

        return response()->json([
            'strands' => $strands,
            'topics' => $topics,
        ]);
    }

    /**
     * Unfreeze tag combination
     */
    public function unfreezeTagCombination(Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Only teachers can unfreeze tags');
        }

        $request->validate([
            'combination_id' => 'required|integer|exists:frozen_tag_combinations,id',
        ]);

        FrozenTagCombination::findOrFail($request->combination_id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tag combination unfrozen successfully',
        ]);
    }

    /**
     * Get student warning (gentle feedback)
     */
    public function getStudentWarning(Request $request)
    {
        if (auth()->user()->role !== 'student') {
            abort(403, 'Only students can access this endpoint');
        }

        $request->validate([
            'tag_ids' => 'required|array',
            'tag_ids.*' => 'integer|exists:tags,id',
        ]);

        $tagIds = $request->tag_ids;
        $schoolId = auth()->user()->school_id;

        $warning = $this->tagService->getStudentWarning($tagIds, $schoolId);

        return response()->json($warning);
    }

    /**
     * Get enhanced teacher alerts for pending submissions
     */
    public function getTeacherAlerts()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Only teachers can access this endpoint');
        }

        $schoolId = auth()->user()->school_id;
        $smartTagService = new \App\Services\SmartTagService();
        
        // Get all research papers awaiting proposal review (pending_proposal or proposal_revision status)
        $pendingPapers = ResearchPaper::whereIn('proposal_status', ['pending_proposal', 'proposal_revision'])
            ->whereHas('user', function ($q) use ($schoolId) {
                $q->where('school_id', $schoolId);
            })
            ->with('user', 'tags')
            ->get();

        // Calculate risk level for each paper and count
        $highRiskCount = 0;
        $mediumRiskCount = 0;
        $lowRiskCount = 0;

        // Transform papers for display
        $submissions = $pendingPapers->map(function ($paper) use ($smartTagService, &$highRiskCount, &$mediumRiskCount, &$lowRiskCount) {
            // Get tag IDs
            $tagIds = $paper->tags->pluck('id')->toArray();
            
            // Calculate risk level
            $riskLevel = 'LOW';
            try {
                $analysis = $smartTagService->getComprehensiveSimilarityCheck(
                    $paper->title,
                    $paper->abstract ?? '',
                    $tagIds,
                    $paper->user->school_id,
                    $paper->user_id
                );
                $riskLevel = strtoupper($analysis['overall_risk']['level'] ?? 'LOW');
            } catch (\Exception $e) {
                // Default to LOW if analysis fails
                $riskLevel = 'LOW';
            }
            
            // Count by risk level
            if ($riskLevel === 'HIGH') {
                $highRiskCount++;
            } elseif ($riskLevel === 'MEDIUM') {
                $mediumRiskCount++;
            } else {
                $lowRiskCount++;
            }
            
            return [
                'id' => $paper->id,
                'research_id' => $paper->id,
                'research_title' => $paper->title,
                'student_name' => $paper->user->name,
                'submitted_at' => $paper->created_at->diffForHumans(),
                'proposal_status' => $paper->proposal_status,
                'risk' => strtolower($riskLevel),
                'tag_stats' => [],
                'similar_papers' => [],
                'warning_message' => 'Review pending',
                'recommendations' => [],
            ];
        });

        return response()->json([
            'summary' => [
                'total_pending' => $pendingPapers->count(),
                'high_priority' => $highRiskCount,
                'moderate_priority' => $mediumRiskCount,
                'low_priority' => $lowRiskCount,
            ],
            'submissions' => $submissions,
        ]);
    }
}

