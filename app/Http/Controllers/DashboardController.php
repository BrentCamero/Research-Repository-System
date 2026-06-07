<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ResearchPaper;
use App\Models\School;
use App\Models\Strand;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Redirect based on user role
        switch ($user->role) {
            case 'student':
                return view('dashboards.student');
            case 'teacher':
                return view('dashboards.teacher');
            case 'superadmin':
                return $this->adminDashboard();
            default:
                return view('dashboard'); // Fallback to original
        }
    }

    public function adminDashboard()
{
    // 1. Research Status Distribution
    $researchStatus = [
        'approved' => ResearchPaper::where('status', 'approved')->count(),
        'pending' => ResearchPaper::where('status', 'pending')->count(),
        'rejected' => ResearchPaper::where('status', 'rejected')->count(),
    ];

    // 2. User Role Distribution
    $userRoles = [
        'students' => User::where('role', 'student')
                        ->whereNull('deleted_at')
                        ->where('is_approved', true)
                        ->where('registration_status', 'approved')
                        ->count(),
        'teachers' => User::where('role', 'teacher')
                        ->whereNull('deleted_at')
                        ->count(),
        'superadmins' => User::where('role', 'superadmin')->count(),
        'pending_approval' => User::where(function($query) {
                                $query->where('is_approved', false)
                                      ->orWhere('registration_status', 'pending');
                            })
                            ->whereNull('deleted_at')
                            ->count(),
    ];

    // 3. School Research Distribution - FIXED
    $schools = School::all();
    $schoolResearch = [];

    foreach ($schools as $school) {
        $researchCount = ResearchPaper::whereHas('user', function($query) use ($school) {
            $query->where('school_id', $school->id);
        })->count();
        
        if ($researchCount > 0) {
            $schoolResearch[$school->name] = $researchCount;
        }
    }

    // Get top 5 schools by research count, group others as "Other Schools"
    arsort($schoolResearch);
    $topSchools = array_slice($schoolResearch, 0, 5, true);
    $otherSchoolsCount = array_sum(array_slice($schoolResearch, 5));
    
    if ($otherSchoolsCount > 0) {
        $topSchools['Other Schools'] = $otherSchoolsCount;
    }

    // 4. Research by Strand/Academic Track - FIXED (no withCount needed)
    $strands = Strand::all();
    $strandResearch = [];

    foreach ($strands as $strand) {
        $researchCount = ResearchPaper::whereHas('user', function($query) use ($strand) {
            $query->where('strand_id', $strand->id);
        })->count();
        
        if ($researchCount > 0) {
            $strandResearch[$strand->name] = $researchCount;
        }
    }

    // Get top 5 strands, group others as "Other Strands"
    arsort($strandResearch);
    $topStrands = array_slice($strandResearch, 0, 5, true);
    $otherStrandsCount = array_sum(array_slice($strandResearch, 5));
    
    if ($otherStrandsCount > 0) {
        $topStrands['Other Strands'] = $otherStrandsCount;
    }

    // Summary statistics for the cards
    $summaryStats = [
        'students' => User::where('role', 'student')
                        ->whereNull('deleted_at')
                        ->where('is_approved', true)
                        ->where('registration_status', 'approved')
                        ->count(),
        'teachers' => User::where('role', 'teacher')
                        ->whereNull('deleted_at')
                        ->count(),
        'research_papers' => ResearchPaper::count(),
        'pending_approvals' => ResearchPaper::where('status', 'pending')->count(),
        'schools' => School::count(),
    ];

    return view('dashboards.admin', compact(
        'researchStatus',
        'userRoles', 
        'topSchools',
        'topStrands',
        'summaryStats'
    ));
}
}