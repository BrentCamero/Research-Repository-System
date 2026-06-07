<?php

namespace App\Http\Controllers;

use App\Models\ResearchPaper;
use App\Models\Tag;
use App\Services\SmartTagService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    protected $tagService;

    public function __construct(SmartTagService $tagService)
    {
        $this->tagService = $tagService;
    }

    /**
     * Get trend analytics for school
     */
    public function getTrends()
    {
        if (!in_array(auth()->user()->role, ['teacher', 'superadmin'])) {
            abort(403, 'Unauthorized');
        }

        $schoolId = auth()->user()->school_id;
        $today = now();
        $weekAgo = $today->copy()->subDays(7);
        $semesterStart = $today->copy()->startOfYear();

        // Weekly trends - most submitted tag combinations
        $weeklyPapers = ResearchPaper::whereHas('user', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })
            ->where('created_at', '>=', $weekAgo)
            ->with('tags')
            ->get();

        $weeklyGrouped = [];
        foreach ($weeklyPapers as $paper) {
            $tagIds = $paper->tags->pluck('id')->sort()->implode(',') ?: 'untagged';
            if (!isset($weeklyGrouped[$tagIds])) {
                $weeklyGrouped[$tagIds] = 0;
            }
            $weeklyGrouped[$tagIds]++;
        }

        arsort($weeklyGrouped);
        $weeklyTrends = [];
        $count = 0;
        foreach ($weeklyGrouped as $combo => $cnt) {
            if ($count >= 5) break;
            $weeklyTrends[] = [
                'combination' => $combo === 'untagged' ? 'Untagged' : substr($combo, 0, 8),
                'count' => $cnt,
            ];
            $count++;
        }

        // Semester trends
        $semesterPapers = ResearchPaper::whereHas('user', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })
            ->where('created_at', '>=', $semesterStart)
            ->with('tags')
            ->get();

        $semesterGrouped = [];
        foreach ($semesterPapers as $paper) {
            $tagIds = $paper->tags->pluck('id')->sort()->implode(',') ?: 'untagged';
            if (!isset($semesterGrouped[$tagIds])) {
                $semesterGrouped[$tagIds] = 0;
            }
            $semesterGrouped[$tagIds]++;
        }

        arsort($semesterGrouped);
        $semesterTrends = [];
        $count = 0;
        foreach ($semesterGrouped as $combo => $cnt) {
            if ($count >= 5) break;
            $semesterTrends[] = [
                'combination' => $combo === 'untagged' ? 'Untagged' : substr($combo, 0, 8),
                'count' => $cnt,
            ];
            $count++;
        }

        // Opportunities - tag combinations with 0-2 papers (under-researched)
        $allCombinations = [];
        $allPapers = ResearchPaper::whereHas('user', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })
            ->with('tags')
            ->get();

        foreach ($allPapers as $paper) {
            $combo = $paper->tags->pluck('name')->sort()->implode(' + ') ?: 'untagged';
            if (!isset($allCombinations[$combo])) {
                $allCombinations[$combo] = 0;
            }
            $allCombinations[$combo]++;
        }

        $opportunities = [];
        foreach ($allCombinations as $combo => $count) {
            if ($count <= 2 && $combo !== 'untagged') {
                $opportunities[] = [
                    'combination' => $combo,
                    'count' => $count,
                ];
            }
        }

        usort($opportunities, function ($a, $b) {
            return $a['count'] <=> $b['count'];
        });

        // Saturated combinations - 10+ papers
        $saturatedCombos = [];
        foreach ($allCombinations as $combo => $count) {
            if ($count >= 10) {
                $saturatedCombos[] = [
                    'combination' => $combo,
                    'count' => $count,
                ];
            }
        }

        usort($saturatedCombos, function ($a, $b) {
            return $b['count'] <=> $a['count'];
        });

        return response()->json([
            'weekly_trends' => array_slice($weeklyTrends, 0, 5),
            'semester_trends' => array_slice($semesterTrends, 0, 5),
            'opportunities' => array_slice($opportunities, 0, 6),
            'saturated_combinations' => array_slice($saturatedCombos, 0, 5),
        ]);
    }
}
