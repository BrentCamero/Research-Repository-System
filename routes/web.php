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
use App\Http\Controllers\TagController;
use App\Http\Controllers\AnalyticsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

// Public API endpoints (no auth required)
Route::post('/api/whitelist/check-lrn', [\App\Http\Controllers\Teacher\WhitelistController::class, 'checkLRN'])->name('api.whitelist.checkLRN');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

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
    // Student research routes - TWO-STAGE WORKFLOW
    
    // Page 1: Proposal submission (Title, Tags, Abstract, Members)
    Route::get('/research/proposal/create', [ResearchController::class, 'createProposal'])->name('research.proposal.create');
    Route::post('/research/proposal', [ResearchController::class, 'storeProposal'])->name('research.proposal.store');
    Route::get('/research/{researchPaper}/proposal/edit', [ResearchController::class, 'editProposal'])->name('research.proposal.edit');
    Route::put('/research/{researchPaper}/proposal', [ResearchController::class, 'updateProposal'])->name('research.proposal.update');
    
    // Page 2: Full research upload (Chapters, References) - Only after proposal approved
    Route::get('/research/{researchPaper}/full/create', [ResearchController::class, 'createFull'])->name('research.full.create');
    Route::post('/research/{researchPaper}/full', [ResearchController::class, 'storeFull'])->name('research.full.store');
    
    // Original routes (kept for backward compatibility)
    Route::resource('research', ResearchController::class)->only([
        'index', 'create', 'store', 'show'
    ]);
});

// Teacher research approval routes
Route::prefix('teacher')->group(function () {
    Route::get('/research', [ResearchController::class, 'teacherIndex'])->name('teacher.research.index');
    Route::get('/research/proposals', [ResearchController::class, 'teacherProposals'])->name('teacher.research.proposals');
    Route::get('/research/full', [ResearchController::class, 'teacherFull'])->name('teacher.research.full');
    Route::get('/research/{researchPaper}/details', [ResearchController::class, 'getResearchDetails'])->name('teacher.research.details');
    
    // Two-stage approval routes
    Route::post('/research/proposal/{researchPaper}/approve', [ResearchController::class, 'approveProposal'])->name('teacher.proposal.approve');
    Route::post('/research/proposal/{researchPaper}/revise', [ResearchController::class, 'reviseProposal'])->name('teacher.proposal.revise');
    Route::post('/research/final/{researchPaper}/approve', [ResearchController::class, 'approveFinal'])->name('teacher.final.approve');
    Route::post('/research/full/{researchPaper}/request-revision', [ResearchController::class, 'requestFullResearchRevision'])->name('teacher.full.request-revision');
    
    // Original approval routes (kept for old submissions)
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
    // Redirect to student accounts page (auto-approval is now in place)
    Route::get('/teacher/registrations', function () {
        return redirect()->route('teacher.students.index');
    })->name('teacher.registrations.pending');
    Route::post('/teacher/registrations/approve/{student}', [\App\Http\Controllers\Teacher\RegistrationController::class, 'approve'])->name('teacher.registrations.approve');
    Route::post('/teacher/registrations/reject/{student}', [\App\Http\Controllers\Teacher\RegistrationController::class, 'reject'])->name('teacher.registrations.reject');
});

// Teacher whitelist management routes
Route::middleware(['auth'])->group(function () {
    Route::prefix('teacher/whitelist')->group(function () {
        Route::get('/', [\App\Http\Controllers\Teacher\WhitelistController::class, 'index'])->name('teacher.whitelist.index');
        Route::get('/upload', [\App\Http\Controllers\Teacher\WhitelistController::class, 'uploadForm'])->name('teacher.whitelist.uploadForm');
        Route::post('/upload', [\App\Http\Controllers\Teacher\WhitelistController::class, 'upload'])->name('teacher.whitelist.upload');
        Route::get('/download-template', [\App\Http\Controllers\Teacher\WhitelistController::class, 'downloadTemplate'])->name('teacher.whitelist.downloadTemplate');
        Route::get('/create', [\App\Http\Controllers\Teacher\WhitelistController::class, 'createForm'])->name('teacher.whitelist.createForm');
        Route::post('/store', [\App\Http\Controllers\Teacher\WhitelistController::class, 'store'])->name('teacher.whitelist.store');
        Route::delete('/{whitelist}', [\App\Http\Controllers\Teacher\WhitelistController::class, 'destroy'])->name('teacher.whitelist.destroy');
    });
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
    Route::patch('/students/{id}/restore', [StudentManagementController::class, 'restore'])->name('teacher.students.restore');});

// Admin student management routes
Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->group(function () {
    Route::get('/students', [AdminStudentManagementController::class, 'index'])->name('admin.students.index');
    Route::get('/students/trashed', [AdminStudentManagementController::class, 'trashed'])->name('admin.students.trashed');
    Route::get('/students/{id}', [AdminStudentManagementController::class, 'show'])->name('admin.students.show');
    Route::delete('/students/{id}', [AdminStudentManagementController::class, 'destroy'])->name('admin.students.destroy');
    Route::patch('/students/{id}/restore', [AdminStudentManagementController::class, 'restore'])->name('admin.students.restore');
});

// Admin tag management routes (read-only)
Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->group(function () {
    Route::get('/tags', [\App\Http\Controllers\Admin\TagController::class, 'index'])->name('admin.tags.index');
    Route::get('/tags/{tag}', [\App\Http\Controllers\Admin\TagController::class, 'show'])->name('admin.tags.show');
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
    Route::get('/teachers/{id}', [TeacherController::class, 'show'])->name('admin.teachers.show');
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

Route::get('/test-chapter-images', function () {
    $controller = new App\Http\Controllers\ResearchController();
    
    // Test data with images in multiple chapters
    $testData = [
        'abstract' => '<p>Abstract with image: <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=="></p>',
        'chapter1' => '<p>Chapter 1 with image: <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=="></p>',
        'chapter2' => '<p>Chapter 2 text only</p>',
    ];
    
    $processed = $controller->processAllChapterImages($testData);
    
    return response()->json([
        'original_abstract' => $testData['abstract'],
        'processed_abstract' => $processed['abstract'],
        'original_chapter1' => $testData['chapter1'],
        'processed_chapter1' => $processed['chapter1'],
        'original_chapter2' => $testData['chapter2'],
        'processed_chapter2' => $processed['chapter2'],
        'has_base64_in_processed' => str_contains($processed['abstract'], 'base64') || str_contains($processed['chapter1'], 'base64'),
        'has_storage_paths' => str_contains($processed['abstract'], '/storage/') || str_contains($processed['chapter1'], '/storage/')
    ]);
});

    // Popular research routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/research/popular', [ResearchController::class, 'popularResearch'])->name('research.popular');
    });

    Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->group(function () {
        Route::get('/research/popular', [ResearchController::class, 'popularResearch'])->name('teacher.research.popular');
    });

    Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->group(function () {
        Route::get('/research/popular', [ResearchController::class, 'popularResearch'])->name('admin.research.popular');
    });

    Route::get('/test-simple', function () {
        return "Basic application is working!";
    });

    // Smart Tagging Routes
    Route::middleware(['auth'])->prefix('api/tags')->group(function () {
        Route::get('/category/{category}', [TagController::class, 'getTagsByCategory']);
        Route::post('/feedback', [TagController::class, 'getTagFeedback']);
        Route::get('/heatmap', [TagController::class, 'getHeatmap']);
        Route::post('/student-warning', [TagController::class, 'getStudentWarning']);
    });

    // Similarity Check Route (for submit modal)
    Route::middleware(['auth'])->prefix('api/research')->group(function () {
        Route::post('/check-similarity', [ResearchController::class, 'checkSimilarity']);
        Route::post('/similar-papers-by-tags', [ResearchController::class, 'getSimilarPapersByTags']);
    });

    Route::middleware(['auth', 'role:teacher'])->prefix('api/tags')->group(function () {
        Route::get('/conflicts', [TagController::class, 'getSchoolConflicts']);
        Route::get('/alerts', [TagController::class, 'getTeacherAlerts']);
        Route::post('/freeze', [TagController::class, 'freezeTagCombination']);
        Route::post('/unfreeze', [TagController::class, 'unfreezeTagCombination']);
    });

    Route::middleware(['auth', 'role:teacher'])->prefix('api/analytics')->group(function () {
        Route::get('/trends', [AnalyticsController::class, 'getTrends']);
    });

    // Debug route for testing conflicts
    Route::get('/debug/conflicts', function() {
        $service = new \App\Services\SmartTagService();
        $submissions = \App\Models\ResearchTagSubmission::where('status', 'pending')->get();
        
        // Test query
        $tagIds = [2,6,7,8,14];
        sort($tagIds);
        $combination = json_encode($tagIds);
        
        $allWithSameTags = \App\Models\ResearchTagSubmission::where('status', 'pending')
            ->where('tag_combination', $combination)
            ->get();
            
        $results = [];
        foreach($submissions as $sub) {
            $tagIds = json_decode($sub->tag_combination, true);
            if (!is_array($tagIds)) {
                $tagIds = json_decode($tagIds, true); // double decode if needed
            }
            sort($tagIds);
            $combination = json_encode($tagIds);
            
            $conflictCount = $service->countConflictingSubmissions(
                $tagIds,
                $sub->user->school_id,
                $sub->user_id
            );
            
            $results[] = [
                'submission_id' => $sub->id,
                'user' => $sub->user->name,
                'user_id' => $sub->user_id,
                'school_id' => $sub->user->school_id,
                'tags' => $tagIds,
                'combination_string' => $combination,
                'stored_combination' => $sub->tag_combination,
                'conflict_count_calculated' => $conflictCount,
                'conflict_count_stored' => $sub->conflict_count,
            ];
        }
        
        return response()->json([
            'total_submissions' => $submissions->count(),
            'all_with_same_tags' => $allWithSameTags->count(),
            'test_combination' => $combination,
            'details' => $results
        ]);
    });

// Research Achievements Routes - with web auth (session-based)
Route::middleware(['auth'])->group(function () {
    Route::post('/api/research/{research}/achievements', [\App\Http\Controllers\ResearchAchievementController::class, 'store'])->name('api.achievements.store');
    Route::put('/api/achievements/{achievement}', [\App\Http\Controllers\ResearchAchievementController::class, 'update'])->name('api.achievements.update');
    Route::delete('/api/achievements/{achievement}', [\App\Http\Controllers\ResearchAchievementController::class, 'destroy'])->name('api.achievements.destroy');
    Route::get('/api/research/{research}/achievements', [\App\Http\Controllers\ResearchAchievementController::class, 'getAchievements'])->name('api.achievements.get');
});

require __DIR__.'/auth.php';
