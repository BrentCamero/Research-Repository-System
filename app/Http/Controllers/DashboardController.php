<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
                return view('dashboards.admin');
            default:
                return view('dashboard'); // Fallback to original
        }
    }
}