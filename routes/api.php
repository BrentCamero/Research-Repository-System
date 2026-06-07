<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\ResearchAchievementController;
use App\Models\ResearchPaper;
use App\Models\Tag;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Proposal Similarity Check - No auth required for testing
Route::get('/research/{id}/similarity-check', [ResearchController::class, 'proposalSimilarityCheck'])->name('api.research.similarity-check');

// Get papers with specific tag combination
Route::get('/research/tags/combination', [ResearchController::class, 'getPapersWithTagCombination'])->name('api.research.tag-combination');

// Get tags by category
Route::get('/tags/category/{category}', function($category) {
    return Tag::where('category', $category)->get();
});

// Get tags by category with per-school counts
Route::get('/tags/category/{category}/school', function(Request $request, $category) {
    try {
        $schoolId = $request->query('school_id');
        
        if (!$schoolId) {
            return response()->json([], 400);
        }

        $tags = Tag::where('category', $category)->get();
        
        $tags = $tags->map(function($tag) use ($schoolId) {
            // Count approved papers from this school that use this tag
            $schoolCount = ResearchPaper::where('proposal_status', 'approved')
                ->whereHas('user', function($q) use ($schoolId) {
                    $q->where('school_id', $schoolId);
                })
                ->whereHas('tags', function($q) use ($tag) {
                    $q->where('tag_id', $tag->id);
                })
                ->count();
            
            $tag->school_usage_count = $schoolCount;
            return $tag;
        });

        return $tags;
    } catch (\Exception $e) {
        \Log::error('Error fetching school tags', ['error' => $e->getMessage()]);
        return response()->json([], 500);
    }
});

// Check tag combination for duplicates (student warning) - per-school aware
Route::post('/tags/student-warning', function(Request $request) {
    try {
        $tagIds = $request->input('tag_ids', []);
        $schoolId = auth()->user()->school_id ?? null;
        
        if (count($tagIds) < 2) {
            return response()->json([
                'canProceed' => false,
                'message' => 'Please select at least 2 tags',
                'type' => 'error'
            ]);
        }

        // Get tag stats - per school if authenticated, otherwise global
        $tags = Tag::whereIn('id', $tagIds)->get();
        $tagStats = $tags->map(function($tag) use ($schoolId) {
            if ($schoolId) {
                // Per-school count for authenticated users
                $count = ResearchPaper::where('proposal_status', 'approved')
                    ->whereHas('user', function($q) use ($schoolId) {
                        $q->where('school_id', $schoolId);
                    })
                    ->whereHas('tags', function($q) use ($tag) {
                        $q->where('tag_id', $tag->id);
                    })
                    ->count();
            } else {
                // Global count for unauthenticated users
                $count = $tag->approved_usage_count ?? 0;
            }
            
            return [
                'name' => $tag->name,
                'count' => $count
            ];
        })->toArray();

        // Check if exact combination exists in approved papers
        $sortedTagIds = collect($tagIds)->sort()->values()->toArray();
        $approvedPapers = ResearchPaper::where('proposal_status', 'approved')->get();
        
        $duplicateCount = 0;
        $similarPapers = [];
        
        foreach ($approvedPapers as $paper) {
            // If school-specific check, only compare with papers from same school
            if ($schoolId && $paper->user->school_id !== $schoolId) {
                continue;
            }
            
            $paperTagIds = collect($paper->tags()->pluck('id'))->sort()->values()->toArray();
            
            if ($paperTagIds === $sortedTagIds) {
                $duplicateCount++;
                $similarPapers[] = [
                    'id' => $paper->id,
                    'title' => $paper->title,
                    'author' => $paper->user->name ?? 'Unknown',
                    'year' => $paper->research_year,
                    'tags' => $paper->tags()->pluck('name')->toArray()
                ];
            }
        }

        if ($duplicateCount > 0) {
            return response()->json([
                'canProceed' => true,
                'message' => "⚠️ Warning: {$duplicateCount} paper" . ($duplicateCount !== 1 ? 's' : '') . " in your school already use" . ($duplicateCount !== 1 ? '' : 's') . " this exact tag combination.",
                'type' => 'warning',
                'tagStats' => $tagStats,
                'similarPapers' => $similarPapers,
                'hasDuplicates' => true
            ]);
        }

        return response()->json([
            'canProceed' => true,
            'message' => '✓ Good! This is a unique combination of tags.',
            'type' => 'success',
            'tagStats' => $tagStats,
            'similarPapers' => [],
            'hasDuplicates' => false
        ]);
    } catch (\Exception $e) {
        \Log::error('Error in student-warning endpoint', ['error' => $e->getMessage()]);
        return response()->json([
            'canProceed' => true,
            'message' => 'Unable to verify tag combination',
            'type' => 'info',
            'tagStats' => [],
            'similarPapers' => [],
            'hasDuplicates' => false
        ], 200);
    }
});

// Test endpoint
Route::get('/test-log', function() {
    \Log::info('Test log endpoint called');
    return response()->json(['message' => 'Test successful']);
});

