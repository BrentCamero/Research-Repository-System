<?php

namespace App\Http\Controllers;

use App\Models\ResearchPaper;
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

class ResearchController extends Controller
{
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
        // Get teachers from the same school as the student
    $teachers = \App\Models\User::where('role', 'teacher')
    ->where('school_id', auth()->user()->school_id)
    ->where('is_approved', true)
    ->orderBy('name')
    ->get();

    return view('research.create', compact('teachers'));
    }

    // Store new research paper - FIXED VERSION
    public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string|min:100',
            'members' => 'nullable|string|max:1000',
            'content' => 'required|string|min:500',
            'research_year' => 'required|integer|min:2000|max:' . (now()->year + 1),
            'adviser_id' => 'required|exists:users,id'
        ]);

        // Verify the selected adviser is a teacher from the same school
        $adviser = \App\Models\User::find($validated['adviser_id']);
        if ($adviser->role !== 'teacher' || $adviser->school_id !== auth()->user()->school_id) {
            return back()->withErrors(['adviser_id' => 'Invalid adviser selection.']);
        }

        \Log::info('Starting research submission for: ' . $validated['title']);

        // Generate PDF FIRST
        $pdfService = new ResearchPdfService();
        
        \Log::info('Attempting PDF generation...');
        
        // Prepare data for PDF generation
        $pdfData = (object)[
            'title' => $validated['title'],
            'abstract' => $validated['abstract'],
            'content' => $validated['content'],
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

        // Create research paper
        $researchPaper = ResearchPaper::create([
            'title' => $validated['title'],
            'abstract' => $validated['abstract'],
            'content' => $validated['content'],
            'members' => $validated['members'],
            'research_year' => $validated['research_year'], // Add this
            'adviser_id' => $validated['adviser_id'],
            'file_path' => $filePath,
            'status' => 'pending',
            'user_id' => auth()->id()
        ]);

        \Log::info('Research paper created successfully: ' . $researchPaper->id);

        return redirect()->route('research.index')
            ->with('success', 'Research paper submitted successfully! It will receive a Research ID after approval.');

    } catch (\Exception $e) {
        \Log::error('Research submission failed: ' . $e->getMessage());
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

            $research->load(['user.school', 'user.strand', 'approvedBy']);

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

        // Build query for pending research
        $pendingQuery = ResearchPaper::with(['user.school', 'user.strand'])
            ->where('status', 'pending');

        // Build query for approved research  
        $approvedQuery = ResearchPaper::with(['user.school', 'user.strand'])
            ->where('status', 'approved');

        // School filtering for both queries
        if (auth()->user()->role === 'teacher') {
            $pendingQuery->whereHas('user', function($q) {
                $q->where('school_id', auth()->user()->school_id);
            });
            $approvedQuery->whereHas('user', function($q) {
                $q->where('school_id', auth()->user()->school_id);
            });
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $searchFilter = function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('abstract', 'like', "%{$searchTerm}%")
                  ->orWhereHas('user', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  });
            };

            $pendingQuery->where($searchFilter);
            $approvedQuery->where($searchFilter);
        }

        $pendingResearch = $pendingQuery->orderBy('created_at', 'desc')->get();
        $approvedResearch = $approvedQuery->orderBy('updated_at', 'desc')->take(10)->get();

        return view('teacher.research', compact('pendingResearch', 'approvedResearch'));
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

    // Generate Research ID first
    $researchId = \App\Models\ResearchPaper::generateResearchId(
        $researchPaper->school_code, 
        $researchPaper->research_year ?? now()->year
    );

    // REGENERATE PDF WITH RESEARCH ID
    try {
        $pdfService = new ResearchPdfService();
        
        // Prepare data for PDF generation with Research ID
        $pdfData = (object)[
            'title' => $researchPaper->title,
            'abstract' => $researchPaper->abstract,
            'content' => $researchPaper->content,
            'members' => $researchPaper->members,
            'user' => $researchPaper->user,
            'created_at' => $researchPaper->created_at,
            'research_year' => $researchPaper->research_year,
            'research_id' => $researchId, // Add the Research ID
            'approved_by' => auth()->user() // Add approver info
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
        'file_path' => $newFilePath, // Update with new PDF that has Research ID
        'feedback' => request('feedback', '')
    ]);

    // Send approval email to student
    $researchPaper->user->notify(new ResearchPaperApproved($researchPaper));

    return redirect()->route('teacher.research.index')
        ->with('success', 'Research paper approved successfully! Research ID: ' . $researchId);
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
        // Authorization - teachers can view any approved research
        if ($researchPaper->status !== 'approved') {
            abort(403, 'You can only view approved research papers.');
        }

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
        $researchPaper->load(['user.school', 'user.strand', 'approvedBy']);

        return view('admin.research.show', ['research' => $researchPaper]);
    }

    /**
     * Reset approved research back to pending status
     */
    public function resetToPending(ResearchPaper $researchPaper)
    {
        if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        // Teacher can only reset their school's research
        if (auth()->user()->role === 'teacher' &&
            $researchPaper->user->school_id !== auth()->user()->school_id) {
            abort(403, 'You can only reset research from your own school.');
        }

        // Only allow resetting approved research
        if ($researchPaper->status !== 'approved') {
            return redirect()->back()
                ->with('error', 'Only approved research papers can be reset to pending.');
        }

        // Reset to pending and clear approval data
        $researchPaper->update([
            'status' => 'pending',
            'approved_by' => null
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

        // Only allow resetting approved research
        if ($researchPaper->status !== 'approved') {
            return redirect()->back()
                ->with('error', 'Only approved research papers can be reset to pending.');
        }

        // Reset to pending but KEEP the existing feedback
        $researchPaper->update([
            'status' => 'pending',
            'approved_by' => null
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

        return Storage::disk('public')->download($researchPaper->file_path, $researchPaper->title . '.pdf');
    }

    abort(403, 'Unauthorized access to this research paper.');
}
}