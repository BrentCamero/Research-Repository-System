<?php

namespace App\Services;

use App\Models\Tag;
use App\Models\ResearchPaper;
use App\Models\ResearchTagSubmission;
use App\Models\FrozenTagCombination;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SmartTagService
{
    // Thresholds for tag usage warnings
    const LOW_USAGE = 5;        // 0-5: Unique/Good
    const MODERATE_USAGE = 15;  // 6-15: Common but acceptable
    // 16+: Over-researched

    /**
     * STUDENT-FACING: Get gentle warning for tag selection
     * Returns soft, informative feedback
     */
    public function getStudentWarning(array $tagIds, $schoolId)
    {
        if (count($tagIds) < 2) {
            return [
                'type' => 'error',
                'message' => 'Please select at least 2 tags. The minimum is 2 tags.',
                'canProceed' => false
            ];
        }

        // Get individual tag usage stats
        $tagStats = $this->getTagUsageStats($tagIds);
        
        // Find papers using same combination (both pending and approved)
        $combinationCount = $this->countSameCombination($tagIds, $schoolId);
        $approvedCombinationCount = $this->countApprovedPapersWithCombination($tagIds, $schoolId);
        $totalCombinationCount = $combinationCount + $approvedCombinationCount;
        
        // Find similar papers
        $similarPapers = $this->findSimilarPapers($tagIds, $schoolId);

        $warning = [
            'type' => 'info',
            'tagStats' => $tagStats,
            'combinationCount' => $totalCombinationCount,
            'similarPapers' => $similarPapers,
            'canProceed' => true
        ];

        // Generate friendly message based on combination count
        if ($totalCombinationCount > 0) {
            $paperWord = $totalCombinationCount === 1 ? 'paper' : 'papers';
            $warning['message'] = "Note: {$totalCombinationCount} {$paperWord} already use this exact tag combination. View similar papers to check if your research offers new insights.";
            $warning['type'] = 'warning';
        } else {
            $warning['message'] = "Good! This is a unique combination of tags.";
            $warning['type'] = 'success';
        }

        return $warning;
    }

    /**
     * TEACHER-FACING: Get strong alert with detailed analysis
     * Returns firm, actionable information for approval decisions
     */
    public function getTeacherAlert($submission)
    {
        $tagIds = json_decode($submission->tag_combination, true);
        $schoolId = $submission->user->school_id;

        // Get comprehensive tag usage statistics
        $tagStats = $this->getTagUsageStats($tagIds);
        
        // Calculate duplication risk
        $risk = $this->calculateDuplicationRisk($tagStats);
        
        // Find similar existing research with similarity percentages
        $similarPapers = $this->findSimilarPapersWithScores($tagIds, $schoolId);
        
        // Get tag combination usage
        $combinationCount = $this->countSameCombination($tagIds, $schoolId, $submission->user_id);

        return [
            'risk' => $risk, // 'low', 'moderate', 'high'
            'tagStats' => $tagStats,
            'similarPapers' => $similarPapers,
            'combinationCount' => $combinationCount,
            'warningMessage' => $this->generateTeacherWarning($risk, $combinationCount),
            'recommendations' => $this->generateTeacherRecommendations($risk, $similarPapers)
        ];
    }

    /**
     * Get individual tag usage statistics
     */
    private function getTagUsageStats(array $tagIds)
    {
        $stats = [];
        
        foreach ($tagIds as $tagId) {
            $tag = Tag::find($tagId);
            if (!$tag) continue;

            // Count in approved papers
            $approvedCount = DB::table('research_tags')
                ->join('research_papers', 'research_tags.research_paper_id', '=', 'research_papers.id')
                ->where('research_tags.tag_id', $tagId)
                ->where('research_papers.status', 'approved')
                ->count();

            $level = 'low';
            if ($approvedCount > self::MODERATE_USAGE) {
                $level = 'high';
            } elseif ($approvedCount > self::LOW_USAGE) {
                $level = 'moderate';
            }

            $stats[] = [
                'id' => $tag->id,
                'name' => $tag->name,
                'count' => $approvedCount,
                'level' => $level
            ];
        }

        return $stats;
    }

    /**
     * Count papers with exact same tag combination
     */
    private function countSameCombination(array $tagIds, $schoolId, $excludeUserId = null)
    {
        sort($tagIds);
        $combination = json_encode($tagIds);

        // Count in pending submissions
        $query = ResearchTagSubmission::where('status', 'pending')
            ->whereRaw('JSON_UNQUOTE(tag_combination) = ?', [$combination])
            ->whereHas('user', function ($q) use ($schoolId) {
                $q->where('school_id', $schoolId);
            });

        if ($excludeUserId) {
            $query->where('user_id', '!=', $excludeUserId);
        }

        return $query->count();
    }

    /**
     * Count approved papers with exact same tag combination
     */
    private function countApprovedPapersWithCombination(array $tagIds, $schoolId, $excludeUserId = null)
    {
        // Get all approved papers in school with all the required tags
        $papers = ResearchPaper::where('status', 'approved')
            ->whereHas('user', function($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })
            ->with('tags')
            ->get();

        $count = 0;
        foreach ($papers as $paper) {
            if ($excludeUserId && $paper->user_id == $excludeUserId) {
                continue;
            }
            
            $paperTagIds = $paper->tags->pluck('id')->toArray();
            sort($paperTagIds);
            $submittedTagIds = $tagIds;
            sort($submittedTagIds);
            
            // Check if tag combinations match exactly
            if ($paperTagIds === $submittedTagIds) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Find similar papers (for student view - simple list)
     */
    private function findSimilarPapers(array $tagIds, $schoolId, $limit = 5)
    {
        $papers = ResearchPaper::where('status', 'approved')
            ->whereHas('user', function($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })
            ->whereHas('tags', function ($query) use ($tagIds) {
                $query->whereIn('tag_id', $tagIds);
            })
            ->with('user', 'tags')
            ->limit($limit)
            ->get();

        return $papers->map(function ($paper) {
            return [
                'id' => $paper->id,
                'title' => $paper->title,
                'author' => $paper->user->name,
                'year' => $paper->created_at->year,
                'tags' => $paper->tags->pluck('name')->toArray()
            ];
        });
    }

    /**
     * Find similar papers with similarity scores (for teacher view)
     */
    public function findSimilarPapersWithScores(array $tagIds, $schoolId, $limit = 5)
    {
        $papers = ResearchPaper::where('status', 'approved')
            ->whereHas('user', function($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })
            ->whereHas('tags', function ($query) use ($tagIds) {
                $query->whereIn('tag_id', $tagIds);
            })
            ->with('user', 'tags')
            ->get();

        $results = [];
        foreach ($papers as $paper) {
            $paperTagIds = $paper->tags->pluck('id')->toArray();
            $similarity = $this->calculateSimilarityPercentage($tagIds, $paperTagIds);
            
            if ($similarity > 0) {
                $results[] = [
                    'id' => $paper->id,
                    'title' => $paper->title,
                    'author' => $paper->user->name,
                    'year' => $paper->created_at->year,
                    'similarity' => $similarity,
                    'tags' => $paper->tags->pluck('name')->toArray()
                ];
            }
        }

        // Sort by similarity descending
        usort($results, function ($a, $b) {
            return $b['similarity'] - $a['similarity'];
        });

        return array_slice($results, 0, $limit);
    }

    /**
     * Calculate similarity percentage between two tag sets
     */
    private function calculateSimilarityPercentage(array $tagIds1, array $tagIds2)
    {
        $intersection = count(array_intersect($tagIds1, $tagIds2));
        $union = count(array_unique(array_merge($tagIds1, $tagIds2)));
        
        if ($union === 0) return 0;
        
        return round(($intersection / $union) * 100);
    }

    /**
     * Calculate overall duplication risk
     */
    private function calculateDuplicationRisk(array $tagStats)
    {
        $highCount = 0;
        $moderateCount = 0;

        foreach ($tagStats as $stat) {
            if ($stat['level'] === 'high') $highCount++;
            if ($stat['level'] === 'moderate') $moderateCount++;
        }

        // If 2+ tags are over-researched, high risk
        if ($highCount >= 2) {
            return 'high';
        }

        // If 1 high + 1 moderate, moderate risk
        if ($highCount >= 1 && $moderateCount >= 1) {
            return 'moderate';
        }

        // If most tags are moderate, moderate risk
        if ($moderateCount >= 2) {
            return 'moderate';
        }

        return 'low';
    }

    /**
     * Generate teacher warning message
     */
    private function generateTeacherWarning($risk, $combinationCount)
    {
        switch ($risk) {
            case 'high':
                return "ALERT - High duplication risk detected. Multiple over-researched tags. Review carefully before approval.";
            case 'moderate':
                return "⚡ CAUTION - Moderate duplication risk. Common topic area. Ensure research offers unique perspective.";
            default:
                return "LOW RISK - Unique or under-researched combination. Good topic selection.";
        }
    }

    /**
     * Generate teacher recommendations
     */
    private function generateTeacherRecommendations($risk, $similarPapers)
    {
        $recommendations = [];

        if ($risk === 'high') {
            $recommendations[] = "Compare this submission with existing similar research";
            $recommendations[] = "Verify the student's research offers genuinely new insights";
            $recommendations[] = "Consider requesting the student to narrow or adjust their focus";
        } elseif ($risk === 'moderate') {
            $recommendations[] = "Review similar papers to ensure uniqueness";
            $recommendations[] = "Acceptable if methodology or population differs";
        } else {
            $recommendations[] = "Good topic choice - low competition";
            $recommendations[] = "Encourage quality research execution";
        }

        return $recommendations;
    }

    /**
     * Update tag usage counts after approval
     */
    public function updateTagUsageAfterApproval(ResearchPaper $paper)
    {
        $tagIds = $paper->tags->pluck('id');
        
        foreach ($tagIds as $tagId) {
            $tag = Tag::find($tagId);
            if ($tag) {
                $tag->increment('approved_usage_count');
            }
        }
    }

    /**
     * Get all conflicting submissions for teacher dashboard
     */
    public function getConflictingSubmissionsForSchool($schoolId)
    {
        $submissions = ResearchTagSubmission::where('status', 'pending')
            ->whereHas('user', function ($q) use ($schoolId) {
                $q->where('school_id', $schoolId);
            })
            ->with(['user', 'researchPaper'])
            ->get();

        // Enhance each submission with alert data
        return $submissions->map(function ($submission) {
            $alert = $this->getTeacherAlert($submission);
            $submission->alert_data = $alert;
            return $submission;
        });
    }

    /**
     * Count conflicting pending submissions (same tags)
     * Used during research paper submission
     */
    public function countConflictingSubmissions(array $tagIds, $schoolId, $excludeUserId = null)
    {
        sort($tagIds);
        $combination = json_encode($tagIds);

        $query = ResearchTagSubmission::where('status', 'pending')
            ->whereRaw('JSON_UNQUOTE(tag_combination) = ?', [$combination])
            ->whereHas('user', function ($q) use ($schoolId) {
                $q->where('school_id', $schoolId);
            });

        if ($excludeUserId) {
            $query->where('user_id', '!=', $excludeUserId);
        }

        return $query->count();
    }

    /**
     * Calculate similarity score (0-100)
     * Legacy method for backward compatibility
     */
    public function calculateSimilarityScore($tagIds, $schoolId = null)
    {
        $similar = $this->findSimilarPapersWithScores($tagIds, $schoolId);
        
        if (empty($similar)) {
            return 0;
        }

        // Return average similarity of top matches
        $topSimilarities = array_slice(array_column($similar, 'similarity'), 0, 3);
        return !empty($topSimilarities) ? round(array_sum($topSimilarities) / count($topSimilarities)) : 0;
    }

    /**
     * COMPREHENSIVE SIMILARITY CHECK - For submit modal
     * Analyzes title, tags, abstract for detailed similarity report
     */
    public function getComprehensiveSimilarityCheck($title, $abstract, array $tagIds, $schoolId, $excludeUserId = null)
    {
        // Get similar papers with tag matching
        $similarPapers = $this->findSimilarPapersWithDetailedAnalysis($tagIds, $title, $abstract, $schoolId, $excludeUserId);
        
        // Analyze title uniqueness
        $titleAnalysis = $this->analyzeTitle($title, $schoolId);
        
        // Analyze abstract similarity
        $abstractAnalysis = $this->analyzeAbstract($abstract, $similarPapers);
        
        // Analyze tag combination
        $tagAnalysis = $this->analyzeTagCombination($tagIds, $schoolId);
        
        // Calculate overall risk
        $overallRisk = $this->calculateOverallRisk($titleAnalysis, $abstractAnalysis, $tagAnalysis);
        
        return [
            'title' => [
                'value' => $title,
                'uniqueness_percentage' => $titleAnalysis['uniqueness_percentage'],
                'status' => $titleAnalysis['status'],
                'feedback' => $titleAnalysis['feedback']
            ],
            'tags' => [
                'selected_tags' => $tagAnalysis['selected_tags'],
                'usage_count' => $tagAnalysis['usage_count'],
                'tag_stats' => $tagAnalysis['tag_stats'],
                'combination_papers' => $tagAnalysis['combination_papers'],
                'combination_percentage' => $tagAnalysis['combination_percentage']
            ],
            'abstract' => [
                'keyword_overlap' => $abstractAnalysis['keyword_overlap'],
                'status' => $abstractAnalysis['status'],
                'unique_keywords' => $abstractAnalysis['unique_keywords'],
                'feedback' => $abstractAnalysis['feedback']
            ],
            'similar_papers' => $similarPapers,
            'overall_risk' => [
                'level' => $overallRisk['level'],
                'percentage' => $overallRisk['percentage'],
                'message' => $overallRisk['message']
            ]
        ];
    }

    /**
     * Analyze title uniqueness
     */
    private function analyzeTitle($title, $schoolId)
    {
        $titleWords = array_filter(preg_split('/\s+/', strtolower($title)), fn($w) => strlen($w) > 3);
        
        $matches = ResearchPaper::whereHas('user', function($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })
            ->where('status', 'approved')
            ->get()
            ->map(function($paper) use ($titleWords) {
                $existingWords = array_filter(preg_split('/\s+/', strtolower($paper->title)), fn($w) => strlen($w) > 3);
                $commonWords = count(array_intersect($titleWords, $existingWords));
                return [
                    'title' => $paper->title,
                    'similarity' => count($titleWords) > 0 ? round(($commonWords / count($titleWords)) * 100) : 0
                ];
            })
            ->filter(fn($m) => $m['similarity'] > 30)
            ->sortByDesc('similarity')
            ->take(3)
            ->toArray();

        $maxSimilarity = !empty($matches) ? max(array_column($matches, 'similarity')) : 0;
        $uniqueness = 100 - $maxSimilarity;

        return [
            'uniqueness_percentage' => $uniqueness,
            'status' => $uniqueness >= 80 ? 'excellent' : ($uniqueness >= 60 ? 'good' : 'needs-improvement'),
            'feedback' => $uniqueness >= 80 ? 'Very different from existing titles' : 'Similar titles exist',
            'matches' => $matches
        ];
    }

    /**
     * Analyze abstract keyword overlap
     */
    private function analyzeAbstract($abstract, $similarPapers)
    {
        $abstractWords = array_filter(preg_split('/\s+/', strtolower($abstract)), fn($w) => strlen($w) > 4);
        
        // Keywords to look for
        $keywords = [
            'online learning', 'distance education', 'remote learning',
            'methodology', 'analysis', 'survey', 'case study', 'experimental',
            'quantitative', 'qualitative', 'mixed methods',
            'effectiveness', 'impact', 'performance', 'outcomes'
        ];
        
        $uniqueKeywords = [];
        foreach ($keywords as $keyword) {
            if (stripos($abstract, $keyword) !== false) {
                $uniqueKeywords[] = $keyword;
            }
        }

        $totalWords = count($abstractWords);
        $overlapCount = 0;

        foreach ($similarPapers as $paper) {
            if (isset($paper['abstract'])) {
                $paperWords = array_filter(preg_split('/\s+/', strtolower($paper['abstract'])), fn($w) => strlen($w) > 4);
                $overlapCount += count(array_intersect($abstractWords, $paperWords));
            }
        }

        $overlapPercentage = $totalWords > 0 ? round(($overlapCount / ($totalWords * max(1, count($similarPapers)))) * 100) : 0;

        return [
            'keyword_overlap' => $overlapPercentage,
            'status' => $overlapPercentage <= 15 ? 'excellent' : ($overlapPercentage <= 30 ? 'good' : 'high'),
            'unique_keywords' => $uniqueKeywords,
            'feedback' => $overlapPercentage <= 15 ? 'Unique focus and methodology' : 'Some keyword overlap with similar papers'
        ];
    }

    /**
     * Analyze tag combination popularity
     */
    private function analyzeTagCombination($tagIds, $schoolId)
    {
        // Get individual tag stats
        $tagStats = $this->getTagUsageStats($tagIds);
        
        // Count only approved papers with exact same tag combination
        // (Don't count pending submissions - they haven't been validated yet)
        $totalCombinationCount = $this->countApprovedPapersWithCombination($tagIds, $schoolId);
        
        // Get tag names
        $selectedTags = Tag::whereIn('id', $tagIds)->pluck('name')->toArray();
        
        // Calculate total papers in school
        $totalPapers = ResearchPaper::where('status', 'approved')
            ->whereHas('user', function($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })
            ->count();

        $combinationPercentage = $totalPapers > 0 ? round(($totalCombinationCount / $totalPapers) * 100) : 0;

        return [
            'selected_tags' => $selectedTags,
            'usage_count' => $totalCombinationCount,
            'tag_stats' => $tagStats,
            'combination_papers' => $totalCombinationCount,
            'combination_percentage' => $combinationPercentage,
            'total_papers_in_school' => $totalPapers
        ];
    }

    /**
     * Find similar papers with detailed analysis
     */
    private function findSimilarPapersWithDetailedAnalysis($tagIds, $title, $abstract, $schoolId, $excludeUserId = null)
    {
        $papers = ResearchPaper::where('status', 'approved')
            ->whereHas('user', function($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })
            ->whereHas('tags', function ($query) use ($tagIds) {
                $query->whereIn('tag_id', $tagIds);
            })
            ->with('user', 'tags')
            ->get();

        if ($excludeUserId) {
            $papers = $papers->filter(fn($p) => $p->user_id != $excludeUserId);
        }

        $results = [];
        foreach ($papers as $paper) {
            $paperTagIds = $paper->tags->pluck('id')->toArray();
            $tagSimilarity = $this->calculateSimilarityPercentage($tagIds, $paperTagIds);
            
            // Count matching tags
            $matchingTags = count(array_intersect($tagIds, $paperTagIds));
            $totalTags = count(array_unique(array_merge($tagIds, $paperTagIds)));

            $results[] = [
                'id' => $paper->id,
                'title' => $paper->title,
                'author' => $paper->user->name,
                'year' => $paper->created_at->year,
                'abstract' => $paper->abstract,
                'tags' => $paper->tags->pluck('name')->toArray(),
                'matching_tags' => $matchingTags,
                'total_tags_combined' => $totalTags,
                'similarity' => $tagSimilarity,
                'tag_similarity_percentage' => $tagSimilarity,
                'risk_level' => $tagSimilarity >= 75 ? 'high' : ($tagSimilarity >= 50 ? 'medium' : 'low')
            ];
        }

        // Sort by tag similarity descending
        usort($results, function ($a, $b) {
            return $b['tag_similarity_percentage'] - $a['tag_similarity_percentage'];
        });

        return array_slice($results, 0, 5);
    }

    /**
     * Calculate overall risk level (Tags only)
     */
    private function calculateOverallRisk($titleAnalysis, $abstractAnalysis, $tagAnalysis)
    {
        // Risk calculation based ONLY on tag combination
        // Tags are the primary indicator of topic/duplication per panelist feedback
        
        $combinationPercentage = $tagAnalysis['combination_percentage'];
        
        // Determine risk level based on tag combination percentage
        if ($combinationPercentage <= 5) {
            // Unique or rare tag combination
            $riskLevel = 'LOW';
            $riskPercentage = 10;
            $message = 'Unique tag combination - low duplication risk';
        } elseif ($combinationPercentage <= 15) {
            // Some papers with same tags
            $riskLevel = 'MEDIUM';
            $riskPercentage = 35;
            $message = 'Moderate tag overlap - review for potential topic similarity';
        } else {
            // Many papers with same tag combination
            $riskLevel = 'HIGH';
            $riskPercentage = 70;
            $message = 'Significant tag overlap detected - ensure research offers unique perspective';
        }

        return [
            'level' => $riskLevel,
            'percentage' => $riskPercentage,
            'message' => $message
        ];
    }

    /**
     * Generate risk message for modal
     */
    private function generateRiskMessage($percentage, $tagAnalysis, $titleAnalysis, $abstractAnalysis)
    {
        if ($percentage <= 20) {
            return "Your research topic is unique with minimal overlap. You're good to go!";
        } elseif ($percentage <= 40) {
            return "Some tag overlap, but your title and abstract are distinct. This is acceptable.";
        } else {
            return "Significant overlap detected. Consider if your research truly offers new insights.";
        }
    }
}
