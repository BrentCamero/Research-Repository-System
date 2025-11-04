<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Teacher\ApprovalController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\Student\ResearchController as StudentResearchController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Teacher\StudentManagementController;
use App\Http\Controllers\Admin\AdminStudentManagementController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    
    // Role-based dashboard routing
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
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    // Teacher approval routes
    Route::prefix('teacher')->group(function () {
        Route::get('/pending', [ApprovalController::class, 'pending'])->name('teacher.pending');
        Route::post('/approve/{teacher}', [ApprovalController::class, 'approve'])->name('teacher.approve');
        Route::delete('/reject/{teacher}', [ApprovalController::class, 'reject'])->name('teacher.reject');
    });
});

Route::middleware(['auth'])->group(function () {
    // Student research routes
    Route::resource('research', ResearchController::class)->only([
        'index', 'create', 'store', 'show'
    ]);
});

// Teacher research approval routes
Route::prefix('teacher')->group(function () {
    Route::get('/research', [ResearchController::class, 'teacherIndex'])->name('teacher.research.index');
    Route::post('/research/approve/{researchPaper}', [ResearchController::class, 'approve'])->name('teacher.research.approve');
    Route::post('/research/reject/{researchPaper}', [ResearchController::class, 'reject'])->name('teacher.research.reject');
});

// Student research browsing routes
Route::middleware(['auth'])->group(function () {
    // Use FULL namespace path
    Route::get('/student/research', [\App\Http\Controllers\Student\ResearchController::class, 'index'])->name('student.research.index');
    Route::get('/student/research/{researchPaper}', [\App\Http\Controllers\Student\ResearchController::class, 'show'])->name('student.research.show');
});

// export to Excell
Route::get('/teacher/research/export', [ResearchController::class, 'export'])->name('teacher.research.export');

// Teacher registration approval routes
Route::middleware(['auth'])->group(function () {
    Route::get('/teacher/registrations', [\App\Http\Controllers\Teacher\RegistrationController::class, 'pending'])->name('teacher.registrations.pending');
    Route::post('/teacher/registrations/approve/{student}', [\App\Http\Controllers\Teacher\RegistrationController::class, 'approve'])->name('teacher.registrations.approve');
    Route::post('/teacher/registrations/reject/{student}', [\App\Http\Controllers\Teacher\RegistrationController::class, 'reject'])->name('teacher.registrations.reject');
});

//Register page
Route::get('/registration-pending', function () {
    return view('auth.pending-approval');
})->name('registration.pending');

//Creating teacher account
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/teachers', [TeacherController::class, 'index'])->name('admin.teachers.index');
    Route::get('/teachers/create', [TeacherController::class, 'create'])->name('admin.teachers.create');
    Route::post('/teachers', [TeacherController::class, 'store'])->name('admin.teachers.store');
    Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('admin.teachers.destroy');
});

// Teacher student management routes
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->group(function () {
    Route::get('/students', [StudentManagementController::class, 'index'])->name('teacher.students.index');
    Route::get('/students/trashed', [StudentManagementController::class, 'trashed'])->name('teacher.students.trashed');
    Route::get('/students/{id}', [StudentManagementController::class, 'show'])->name('teacher.students.show');
    Route::delete('/students/{id}', [StudentManagementController::class, 'destroy'])->name('teacher.students.destroy');
    Route::post('/students/{id}/restore', [StudentManagementController::class, 'restore'])->name('teacher.students.restore');
});

// Admin student management routes
Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->group(function () {
    Route::get('/students', [AdminStudentManagementController::class, 'index'])->name('admin.students.index');
    Route::get('/students/trashed', [AdminStudentManagementController::class, 'trashed'])->name('admin.students.trashed');
    Route::get('/students/{id}', [AdminStudentManagementController::class, 'show'])->name('admin.students.show');
    Route::delete('/students/{id}', [AdminStudentManagementController::class, 'destroy'])->name('admin.students.destroy');
    Route::post('/students/{id}/restore', [AdminStudentManagementController::class, 'restore'])->name('admin.students.restore');
});

// Teacher research browsing (all schools)
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->group(function () {
    Route::get('/research/browse', [ResearchController::class, 'browseAll'])->name('teacher.research.browse');
});
// Teacher research show route
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->group(function () {
    Route::get('/research/{researchPaper}', [ResearchController::class, 'teacherShow'])->name('teacher.research.show');
});

// Admin research browsing routes
Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->group(function () {
    Route::get('/research/browse', [ResearchController::class, 'browseAll'])->name('admin.research.browse');
    Route::get('/pending-approvals', [ResearchController::class, 'adminPendingResearch'])
        ->name('admin.research.pending');
    Route::get('/research/{researchPaper}', [ResearchController::class, 'adminShow'])->name('admin.research.show');
});

// Research reset to pending route
Route::post('/teacher/research/{researchPaper}/reset-pending', [ResearchController::class, 'resetToPending'])
    ->name('teacher.research.reset-pending');

    // Admin research reset route
Route::post('/admin/research/{researchPaper}/reset-pending', [ResearchController::class, 'adminResetToPending'])
->name('admin.research.reset-pending');

// Teacher deactivation/restoration routes
Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->group(function () {
    Route::get('/teachers/trashed', [TeacherController::class, 'trashed'])->name('admin.teachers.trashed');
    Route::post('/teachers/{id}/restore', [TeacherController::class, 'restore'])->name('admin.teachers.restore');
});

Route::get('/debug-student-research', [ResearchController::class, 'debugStudentResearch'])->middleware(['auth']);

// PDF download route
Route::get('/download-research/{researchPaper}', [ResearchController::class, 'download'])->name('research.download')->middleware(['auth']);

// Add this to routes/web.php for testing
Route::get('/test-pdf-generation', function () {
    try {
        $pdfService = new App\Services\ResearchPdfService();
        
        $testData = (object)[
            'title' => 'Test Research Paper',
            'abstract' => 'This is a test abstract for PDF generation.',
            'content' => '<h1>Test Content</h1><p>This is test content for PDF generation.</p>',
            'members' => 'Test Member 1, Test Member 2',
            'user' => auth()->user()
        ];
        
        $filePath = $pdfService->generatePdf($testData);
        return response()->json(['success' => true, 'file_path' => $filePath]);
        
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()]);
    }
});

require __DIR__.'/auth.php';
