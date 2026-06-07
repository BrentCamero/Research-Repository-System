<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Models\ResearchPaper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TagController extends Controller
{
    /**
     * Show all tags with usage statistics
     */
    public function index(Request $request)
    {
        // Authorization check
        if (Auth::user()->role !== 'superadmin') {
            abort(403, 'Unauthorized access to tag management');
        }

        // Get filter parameters
        $categoryFilter = $request->get('category', null);
        $sortBy = $request->get('sort', 'category'); // category, usage, approved_usage
        $searchQuery = $request->get('search', null);

        // Build query
        $query = Tag::query();

        // Filter by category if specified
        if ($categoryFilter) {
            $query->where('category', $categoryFilter);
        }

        // Search by name or description
        if ($searchQuery) {
            $query->where(function($q) use ($searchQuery) {
                $q->where('name', 'like', "%{$searchQuery}%")
                  ->orWhere('description', 'like', "%{$searchQuery}%");
            });
        }

        // Sort
        switch ($sortBy) {
            case 'usage':
                $query->orderByDesc('usage_count');
                break;
            case 'approved_usage':
                $query->orderByDesc('approved_usage_count');
                break;
            case 'category':
            default:
                $query->orderBy('category')->orderBy('name');
        }

        $tags = $query->get();

        // Get unique categories for filter dropdown
        $categories = Tag::distinct('category')->pluck('category')->sort();

        // Calculate additional stats for each tag
        $tagsWithStats = $tags->map(function($tag) {
            $pendingCount = ResearchPaper::whereHas('tags', function($q) use ($tag) {
                $q->where('tags.id', $tag->id);
            })->where('status', 'pending')->count();

            return [
                'id' => $tag->id,
                'name' => $tag->name,
                'slug' => $tag->slug,
                'category' => $tag->category,
                'description' => $tag->description,
                'usage_count' => $tag->usage_count ?? 0,
                'approved_usage_count' => $tag->approved_usage_count ?? 0,
                'pending_count' => $pendingCount,
                'is_frozen' => $tag->is_frozen,
                'is_hidden' => $tag->is_hidden,
                'health_status' => $this->calculateHealthStatus($tag),
            ];
        });

        return view('admin.tags.index', [
            'tags' => $tagsWithStats,
            'categories' => $categories,
            'currentCategory' => $categoryFilter,
            'currentSort' => $sortBy,
            'searchQuery' => $searchQuery,
            'totalTags' => $tagsWithStats->count(),
        ]);
    }

    /**
     * Show individual tag details
     */
    public function show(Tag $tag)
    {
        // Authorization check
        if (Auth::user()->role !== 'superadmin') {
            abort(403);
        }

        // Get papers using this tag
        $approvedPapers = $tag->researchPapers()
            ->where('status', 'approved')
            ->with('user')
            ->paginate(10, ['*'], 'approved_page');

        $pendingPapers = $tag->researchPapers()
            ->where('status', 'pending')
            ->with('user')
            ->paginate(10, ['*'], 'pending_page');

        $rejectedPapers = $tag->researchPapers()
            ->where('status', 'rejected')
            ->with('user')
            ->count();

        $healthStatus = $this->calculateHealthStatus($tag);

        return view('admin.tags.show', [
            'tag' => $tag,
            'approvedPapers' => $approvedPapers,
            'pendingPapers' => $pendingPapers,
            'rejectedCount' => $rejectedPapers,
            'healthStatus' => $healthStatus,
        ]);
    }

    /**
     * Calculate tag health status
     * LOW: 0-5 papers
     * MEDIUM: 6-15 papers
     * HIGH: 16+ papers (potential overuse)
     */
    private function calculateHealthStatus(Tag $tag)
    {
        $count = $tag->approved_usage_count ?? 0;

        if ($count === 0) {
            return [
                'status' => 'UNUSED',
                'color' => 'gray',
                'message' => 'No approved papers use this tag',
            ];
        } elseif ($count <= 5) {
            return [
                'status' => 'HEALTHY',
                'color' => 'green',
                'message' => 'Tag usage is well-distributed',
            ];
        } elseif ($count <= 15) {
            return [
                'status' => 'MODERATE',
                'color' => 'yellow',
                'message' => 'Tag is moderately used',
            ];
        } else {
            return [
                'status' => 'HIGH',
                'color' => 'red',
                'message' => 'High usage - monitor for duplicates',
            ];
        }
    }
}
