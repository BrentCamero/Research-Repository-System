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
        $teacher = auth()->user();
        
        // SAME BASE QUERY - all your existing filters are preserved
        $query = User::where('school_id', $teacher->school_id)
            ->where('role', 'student')
            ->whereNull('deleted_at')
            ->where('is_approved', true)
            ->where('registration_status', 'approved')
            ->with(['school', 'strand']) // ← ADDED: Better data loading
            ->withCount('researchPapers');

        // NEW: Strand filter (optional)
        if ($request->has('strand_id') && !empty($request->strand_id)) {
            $query->where('strand_id', $request->strand_id);
        }

        // NEW: Search functionality (optional)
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

        // CHANGED: Added pagination (better performance)
        $students = $query->orderBy('name')->paginate(20);
        $strands = \App\Models\Strand::all();

        // ADDED: Pass strands to view for filter dropdown
        return view('teacher.students.index', compact('students', 'strands'));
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

    // Use save() instead of update()
    $student->deleted_by = $teacher->id;
    $student->deleted_at = now();
    $student->save();

    // AUTO-REDIRECT: No need for manual refresh
    return redirect()->route('teacher.students.index')
        ->with('success', 'Student account has been deactivated');
}

public function restore($id)
{
    $teacher = auth()->user();
    
    $student = User::onlyTrashed()
        ->where('school_id', $teacher->school_id)
        ->where('role', 'student')
        ->where('is_approved', true)
        ->where('registration_status', 'approved')
        ->findOrFail($id);

    // Use save() instead of update()
    $student->deleted_at = null;
    $student->deleted_by = null;
    $student->delete_reason = null;
    $student->delete_scheduled_at = null;
    $student->save();

    // AUTO-REDIRECT: No need for manual refresh
    return redirect()->route('teacher.students.trashed')
        ->with('success', 'Student account has been restored');
}

    public function trashed(Request $request) // ← Added Request
    {
        $teacher = auth()->user();
        
        // SAME base query
        $query = User::onlyTrashed()
            ->where('school_id', $teacher->school_id)
            ->where('role', 'student')
            ->where('is_approved', true)
            ->where('registration_status', 'approved')
            ->with(['school', 'strand']) // ← ADDED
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