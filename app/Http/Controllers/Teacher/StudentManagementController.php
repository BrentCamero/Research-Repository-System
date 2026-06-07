<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentManagementController extends Controller
{
    public function index(Request $request) 
{
    try {
        $teacher = auth()->user();
        
        $query = User::where('school_id', $teacher->school_id)
            ->where('role', 'student')
            ->whereNull('deleted_at')
            ->where('is_approved', true)
            ->where('registration_status', 'approved')
            ->where('is_active', true)
            ->with(['school', 'strand'])
            ->withCount('researchPapers');

        // NEW: Strand filter
        if ($request->has('strand_id') && !empty($request->strand_id)) {
            $query->where('strand_id', $request->strand_id);
        }

        // NEW: Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%")
                ->orWhereHas('strand', function($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%");
                });
            });
        }

        $students = $query->orderBy('name')->paginate(20);
        $strands = \App\Models\Strand::all();

        // TEMPORARY: Use a simple view for testing
        return view('teacher.students.index', compact('students', 'strands'));        
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
}

    public function show($id)
    {
        $teacher = auth()->user();
        
        // Get active student from teacher's school
        $student = User::where('school_id', $teacher->school_id)
            ->where('role', 'student')
            ->whereNull('deleted_at') // Only non-deleted students
            ->with(['researchPapers', 'school'])
            ->findOrFail($id);

        return view('teacher.students.show', compact('student'));
    }

    public function destroy($id)
{
    $teacher = auth()->user();
    
    $student = User::where('school_id', $teacher->school_id)
        ->where('role', 'student')
        ->whereNull('deleted_at')
        ->where('is_approved', true)
        ->where('registration_status', 'approved')
        ->findOrFail($id);

    // SET TO VIEW-ONLY instead of soft delete
    $student->is_active = false;
    $student->save();

    // AUTO-REDIRECT: No need for manual refresh
    return redirect()->route('teacher.students.index')
        ->with('success', 'Student account has been deactivated to view-only mode');
}

public function restore($id)
{
    $teacher = auth()->user();
    
    $student = User::where('school_id', $teacher->school_id)
        ->where('role', 'student')
        ->whereNull('deleted_at')
        ->where('is_approved', true)
        ->where('registration_status', 'approved')
        ->findOrFail($id);

    // RESTORE FULL ACCESS
    $student->is_active = true;
    $student->save();

    // AUTO-REDIRECT: No need for manual refresh
    return redirect()->route('teacher.students.trashed')
        ->with('success', 'Student account has been activated with full access.');
}

    public function trashed(Request $request) // ← Added Request
    {
        $teacher = auth()->user();
        
        // SAME base query
        $query = User::where('school_id', $teacher->school_id)
        ->where('role', 'student')
        ->whereNull('deleted_at') // Still not soft deleted
        ->where('is_approved', true)
        ->where('registration_status', 'approved')
        ->where('is_active', false) // ← THIS IS THE KEY FIX
        ->with(['school', 'strand'])
        ->withCount('researchPapers');

        // NEW: Same filters as index
        if ($request->has('strand_id') && !empty($request->strand_id)) {
            $query->where('strand_id', $request->strand_id);
        }

        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%")
                ->orWhereHas('strand', function($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%");
                });
            });
        }

        $students = $query->orderBy('deleted_at', 'desc')->paginate(20);
        $strands = \App\Models\Strand::all();
        return view('teacher.students.trashed', compact('students', 'strands'));
    }
}