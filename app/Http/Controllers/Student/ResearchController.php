<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ResearchPaper;
use App\Models\School;
use App\Models\Strand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\ResearchTrackingService;

class ResearchController extends Controller
{
    protected $trackingService;

    public function __construct()
    {
        $this->trackingService = new ResearchTrackingService();
    }

    public function index(Request $request)
{
    // Only show approved research papers, including those from deactivated users
    $query = ResearchPaper::with(['user' => function($query) {
        $query->withTrashed(); // ← ADD THIS to include deactivated users
    }, 'user.school', 'user.strand'])
        ->where('status', 'approved')
        ->orderBy('created_at', 'desc');

    // Basic search functionality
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

    // Strand filter
    if ($request->has('strand_id') && !empty($request->strand_id)) {
        $query->whereHas('user', function($q) use ($request) {
            $q->where('strand_id', $request->strand_id);
        });
    }

    // School filter
    if ($request->has('school_id') && !empty($request->school_id)) {
        $query->whereHas('user', function($q) use ($request) {
            $q->where('school_id', $request->school_id);
        });
    }

    // CHANGE THIS: Use paginate and rename variable
    $researchPapers = $query->paginate(6); 

    $schools = School::all();
    $strands = Strand::all();

    // CHANGE THIS: Update the variable name in compact
    return view('student.research.index', compact('researchPapers', 'schools', 'strands'));
}

    public function show(ResearchPaper $researchPaper)
    {
        // Only allow viewing approved research
        if ($researchPaper->status !== 'approved') {
            abort(404);
        }

        // TRACK VIEW - ADD THIS
        $this->trackingService->trackView($researchPaper, request());

        $researchPaper->load(['user.school', 'user.strand', 'approvedBy', 'achievements']);

        return view('student.research.show', compact('researchPaper'));
    }
}