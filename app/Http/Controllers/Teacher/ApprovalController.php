<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 

class ApprovalController extends Controller
{
    // REMOVE the constructor entirely
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function pending()
    {
        // Manual auth check instead of middleware
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Manual role check
        if (!in_array(Auth::user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized access. Only teachers and administrators can access this page.');
        }

        $pendingTeachers = User::where('role', 'teacher')
            ->where('is_approved', false)
            ->with('school')
            ->get();

        return view('teacher.pending', compact('pendingTeachers'));
    }

    public function approve(User $teacher)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!in_array(Auth::user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        $teacher->update(['is_approved' => true]);
        
        return redirect()->route('teacher.pending')
            ->with('success', 'Teacher approved successfully!');
    }

    public function reject(User $teacher)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!in_array(Auth::user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        $teacher->delete();
        
        return redirect()->route('teacher.pending')
            ->with('success', 'Teacher registration rejected.');
    }
}