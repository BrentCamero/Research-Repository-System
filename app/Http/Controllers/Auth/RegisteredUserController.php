<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentWhitelist;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Providers\RouteServiceProvider;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'lrn' => ['required', 'string', 'size:12', 'regex:/^\d{12}$/', 'unique:'.User::class],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'strand_id' => ['required', 'exists:strands,id'],
            'school_id' => ['required', 'exists:schools,id'],
        ]);

        // Check if student is in whitelist - if yes, auto-approve
        $whitelistStudent = StudentWhitelist::where('lrn', $request->lrn)->first();
        $isApproved = $whitelistStudent ? true : false;

        $user = User::create([
            'lrn' => $request->lrn,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'school_id' => $request->school_id, 
            'strand_id' => $request->strand_id,
            'role' => 'student',
            'is_approved' => $isApproved, // Auto-approve if in whitelist
            'registration_status' => $isApproved ? 'approved' : 'pending',
        ]);

        // Link whitelist entry to the newly created student account
        if ($whitelistStudent) {
            $whitelistStudent->update(['student_id' => $user->id]);
        }

        event(new Registered($user));

        // Store approval status in session to show appropriate message
        session(['student_approved' => $isApproved]);

        return redirect()->route('registration.pending');
    }
}
