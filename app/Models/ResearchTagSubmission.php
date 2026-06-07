<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchTagSubmission extends Model
{
    use HasFactory;

    protected $table = 'research_tag_submissions';

    protected $fillable = [
        'research_paper_id',
        'user_id',
        'tag_combination',
        'status',
        'similarity_score',
        'similar_papers',
        'conflict_count',
        'tag_usage_stats',
        'duplication_risk',
    ];

    protected $casts = [
        'similar_papers' => 'array',
        'tag_combination' => 'array',
        'tag_usage_stats' => 'array',
    ];

    public function researchPaper()
    {
        return $this->belongsTo(ResearchPaper::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function getConflictsBySchool($schoolId, $status = 'pending')
    {
        return self::whereHas('user', function ($query) use ($schoolId) {
            $query->where('school_id', $schoolId);
        })
        ->where('status', $status)
        ->where('conflict_count', '>', 0)
        ->orderBy('conflict_count', 'desc')
        ->get();
    }
}
