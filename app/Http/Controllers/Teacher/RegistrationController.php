<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\StudentRegistrationApproved;
use App\Notifications\StudentRegistrationRejected;

class RegistrationController extends Controller
{
    public function pending()
    {
    // Manual role check - teachers and superadmins only
    if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
        abort(403, 'Unauthorized access. Only teachers and administrators can access this page.');
    }

        // Teachers only see students from their school
        $pendingStudents = User::where('role', 'student')
            ->where('registration_status', 'pending')
            ->where('school_id', auth()->user()->school_id)
            ->with('strand')
            ->get();

        return view('teacher.registrations.pending', compact('pendingStudents'));
    }

    public function approve(User $student)
    {
        // Verify student belongs to teacher's school
        if ($student->school_id !== auth()->user()->school_id) {
            abort(403, 'Can only approve students from your own school.');
        }

        $student->update([
            'registration_status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'is_approved' => true // Keep your existing field
        ]);

        // Send approval email
        $student->notify(new StudentRegistrationApproved());

        return redirect()->route('teacher.registrations.pending')
            ->with('success', 'Student registration approved! Notification email sent.');
    }

    public function reject(User $student)
    {
        if ($student->school_id !== auth()->user()->school_id) {
            abort(403, 'Can only reject students from your own school.');
        }

        $student->update([
            'registration_status' => 'rejected',
            'approved_by' => auth()->id(),
            'approval_notes' => request('notes', 'Registration rejected.')
        ]);

        // Send rejection email
        $student->notify(new StudentRegistrationRejected(request('notes')));

        return redirect()->route('teacher.registrations.pending')
            ->with('success', 'Student registration rejected. Notification email sent.');
    }
}