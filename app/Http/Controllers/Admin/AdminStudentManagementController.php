<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminStudentManagementController extends Controller
{
    public function index(Request $request)
    {
        // Base query for approved, active students
        $query = User::where('role', 'student')
            ->whereNull('deleted_at')
            ->where('is_approved', true)
            ->where('registration_status', 'approved')
            ->with(['school', 'strand'])
            ->withCount('researchPapers');

        // School filter
        if ($request->has('school_id') && !empty($request->school_id)) {
            $query->where('school_id', $request->school_id);
        }

        // Strand filter - ADD THIS
        if ($request->has('strand_id') && !empty($request->strand_id)) {
            $query->where('strand_id', $request->strand_id);
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%")
                ->orWhereHas('school', function($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%");
                })
                ->orWhereHas('strand', function($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%");
                });
            });
        }

        $students = $query->orderBy('name')->paginate(20);
        $schools = School::all();
        $strands = \App\Models\Strand::all(); // ADD THIS

        return view('admin.students.index', compact('students', 'schools', 'strands'));
    }

    public function show($id)
    {
        $student = User::with(['school', 'strand', 'researchPapers'])
            ->where('role', 'student')
            ->findOrFail($id);

        return view('admin.students.show', compact('student'));
    }

    public function destroy($id)
{
    $student = User::where('role', 'student')
        ->whereNull('deleted_at')
        ->findOrFail($id);

    // Use save() instead of update()
    $student->deleted_by = auth()->id();
    $student->deleted_at = now();
    $student->save();

    // AUTO-REDIRECT
    return redirect()->route('admin.students.index')
        ->with('success', 'Student account has been deactivated');
}


    public function trashed(Request $request)
    {
        // Base query for deactivated students
        $query = User::onlyTrashed()
            ->where('role', 'student')
            ->with(['school', 'strand'])
            ->withCount('researchPapers');

        // School filter
        if ($request->has('school_id') && !empty($request->school_id)) {
            $query->where('school_id', $request->school_id);
        }

        // Strand filter - ADD THIS
        if ($request->has('strand_id') && !empty($request->strand_id)) {
            $query->where('strand_id', $request->strand_id);
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%")
                ->orWhereHas('school', function($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%");
                })
                ->orWhereHas('strand', function($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%");
                });
            });
        }

        $students = $query->orderBy('deleted_at', 'desc')->paginate(20);
        $schools = School::all();
        $strands = \App\Models\Strand::all(); // ADD THIS

        return view('admin.students.trashed', compact('students', 'schools', 'strands'));
    }

    public function restore($id)
{
    $student = User::onlyTrashed()
        ->where('role', 'student')
        ->findOrFail($id);

    // Use save() instead of update()
    $student->deleted_at = null;
    $student->deleted_by = null;
    $student->delete_reason = null;
    $student->delete_scheduled_at = null;
    $student->save();

    // AUTO-REDIRECT
    return redirect()->route('admin.students.trashed')
        ->with('success', 'Student account has been restored');
}
}