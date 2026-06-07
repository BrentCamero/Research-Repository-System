<?php

namespace App\Services;

use App\Models\ResearchPaper;
use App\Models\ResearchView;
use App\Models\ResearchDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResearchTrackingService
{
    public function trackView(ResearchPaper $researchPaper, Request $request)
    {
        // Prevent duplicate views from same user in same session
        $viewKey = 'viewed_research_' . $researchPaper->id;
        
        if (!$request->session()->has($viewKey)) {
            try {
                DB::transaction(function () use ($researchPaper, $request) {
                    ResearchView::create([
                        'research_paper_id' => $researchPaper->id,
                        'user_id' => auth()->id(),
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'viewed_at' => now()
                    ]);
                });

                $request->session()->put($viewKey, true);
                
                \Log::info('Research view tracked', [
                    'research_id' => $researchPaper->id,
                    'user_id' => auth()->id(),
                    'title' => $researchPaper->title
                ]);

            } catch (\Exception $e) {
                \Log::error('Failed to track research view: ' . $e->getMessage());
            }
        }
    }

    public function trackDownload(ResearchPaper $researchPaper, Request $request)
    {
        try {
            DB::transaction(function () use ($researchPaper, $request) {
                ResearchDownload::create([
                    'research_paper_id' => $researchPaper->id,
                    'user_id' => auth()->id(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'downloaded_at' => now()
                ]);
            });

            \Log::info('Research download tracked', [
                'research_id' => $researchPaper->id,
                'user_id' => auth()->id(),
                'title' => $researchPaper->title
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to track research download: ' . $e->getMessage());
        }
    }

    public function getPopularResearch($limit = 10, $days = 30)
    {
        return ResearchPaper::with(['user.school'])
            ->where('status', 'approved')
            ->popular($days)
            ->limit($limit)
            ->get();
    }

    public function getMostDownloadedResearch($limit = 10, $days = 30)
    {
        return ResearchPaper::with(['user.school'])
            ->where('status', 'approved')
            ->mostDownloaded($days)
            ->limit($limit)
            ->get();
    }

    public function getResearchStats(ResearchPaper $researchPaper, $days = 30)
    {
        $viewsCount = $researchPaper->views()
            ->where('viewed_at', '>=', now()->subDays($days))
            ->count();

        $downloadsCount = $researchPaper->downloads()
            ->where('downloaded_at', '>=', now()->subDays($days))
            ->count();

        $uniqueViewers = $researchPaper->views()
            ->where('viewed_at', '>=', now()->subDays($days))
            ->distinct('user_id')
            ->count('user_id');

        return [
            'views_count' => $viewsCount,
            'downloads_count' => $downloadsCount,
            'unique_viewers' => $uniqueViewers,
            'total_views' => $researchPaper->view_count,
            'total_downloads' => $researchPaper->download_count
        ];
    }
}