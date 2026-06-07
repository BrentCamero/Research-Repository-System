<?php

namespace App\Http\Controllers\Teacher;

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

    public function show(ResearchPaper $researchPaper)
    {
        // Only allow viewing approved research
        if ($researchPaper->status !== 'approved') {
            abort(404);
        }

        // TRACK VIEW - ADD THIS
        $this->trackingService->trackView($researchPaper, request());

        $researchPaper->load(['user.school', 'user.strand', 'approvedBy', 'achievements']);

        return view('teacher.research.show', compact('researchPaper'));
    }
}
