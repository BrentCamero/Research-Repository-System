<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\School;
use App\Models\ResearchPaper; // ← ADD THIS IMPORT
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Notifications\TeacherAccountCreated;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        // Manual role check
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Unauthorized access. Only superadmins can manage teachers.');
        }

        // Base query for active teachers (not deleted)
        $query = User::where('role', 'teacher')
            ->whereNull('deleted_at')  // ← ADD THIS: Exclude deactivated teachers
            ->with('school')
            ->orderBy('created_at', 'desc');

        // ADD SEARCH FUNCTIONALITY:
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%")
                  ->orWhereHas('school', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }

        $teachers = $query->paginate(20);
        $schools = School::all();
        
        return view('admin.teachers.index', compact('teachers', 'schools')); // ← ADD $schools here
    }

    public function create()
    {
        $schools = School::all();
        return view('admin.teachers.create', compact('schools'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'school_id' => 'required|exists:schools,id',
        ]);

        // Generate random password
        $password = Str::random(12);

        $teacher = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => 'teacher',
            'school_id' => $request->school_id,
            'is_approved' => true, //auto approve since admin is creating
            'registration_status' => 'approved',
        ]);

        // Send email notification to the teacher with their credentials
        $schoolName = School::find($request->school_id)->name;
        
        $teacher->notify(new TeacherAccountCreated(
            $teacher->name,
            $teacher->email,
            $password,
            $schoolName
        ));

        return redirect()->route('admin.teachers.index')
            ->with('success', "Teacher account created for {$teacher->name}! Login credentials have been sent to their email.");
    }

    public function show($id)
    {
    if (auth()->user()->role !== 'superadmin') {
        abort(403, 'Unauthorized access. Only superadmins can view teacher details.');
    }

    $teacher = User::with(['school'])
        ->where('role', 'teacher')
        ->findOrFail($id);

    // Get research papers approved by this teacher - NOW PAGINATED
    $approvedResearch = ResearchPaper::where('approved_by', $teacher->id)
        ->with(['user' => function($query) {
            $query->withTrashed(); // Include deactivated users
        }, 'user.school', 'user.strand'])
        ->where('status', 'approved')
        ->orderBy('updated_at', 'desc')
        ->paginate(5); // ← CHANGED FROM get() TO paginate(5)

    // Get pending research papers from teacher's school
    $pendingResearch = ResearchPaper::whereHas('user', function($query) use ($teacher) {
            $query->where('school_id', $teacher->school_id);
        })
        ->where('status', 'pending')
        ->with(['user.school', 'user.strand'])
        ->orderBy('created_at', 'desc')
        ->get();

    // Get teacher's students count
    $studentCount = User::where('role', 'student')
        ->where('school_id', $teacher->school_id)
        ->where('is_approved', true)
        ->whereNull('deleted_at')
        ->count();

    return view('admin.teachers.show', compact(
        'teacher', 
        'approvedResearch', 
        'pendingResearch',
        'studentCount'
    ));
    }

    public function destroy(User $teacher)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Unauthorized access. Only superadmins can manage teachers.');
        }
        
        abort_if($teacher->role !== 'teacher', 404);
        
         // SOFT DELETE - deactivate instead of permanent delete
        $teacher->deleted_by = auth()->id();
        $teacher->deleted_at = now();
        $teacher->save();
        
        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher account has been deactivated successfully!');
    }

    public function trashed(Request $request)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Unauthorized access. Only superadmins can manage teachers.');
        }

        // Base query for deactivated teachers
        $query = User::onlyTrashed()
            ->where('role', 'teacher')
            ->with('school')
            ->orderBy('deleted_at', 'desc');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%")
                  ->orWhereHas('school', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }

        $teachers = $query->paginate(20);
        $schools = School::all();

        return view('admin.teachers.trashed', compact('teachers', 'schools'));
    }

    public function restore($id)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Unauthorized access. Only superadmins can manage teachers.');
        }

        $teacher = User::onlyTrashed()
            ->where('role', 'teacher')
            ->findOrFail($id);

        // Restore the teacher
        $teacher->deleted_at = null;
        $teacher->deleted_by = null;
        $teacher->save();

        return redirect()->route('admin.teachers.trashed')
            ->with('success', 'Teacher account has been restored successfully!');
    }
}