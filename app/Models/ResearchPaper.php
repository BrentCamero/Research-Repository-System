<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchPaper extends Model
{
    use HasFactory;

    protected $fillable = [
        'research_id',
        'research_year', 
        'title',
        'abstract',
        'content',
        'members',
        'file_path',
        'status',
        'user_id',
        'approved_by',
        'feedback',
        'adviser_id'
    ];

    protected $casts = [
        'status' => 'string',
        'research_year' => 'integer'
    ];

    public static function generateResearchId($schoolCode, $year)
    {
        $count = self::where('research_year', $year)
                    ->where('research_id', 'like', $schoolCode . $year . '-%')
                    ->count();
        
        $sequence = str_pad($count + 1, 6, '0', STR_PAD_LEFT);
        return $schoolCode . $year . '-' . $sequence;
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

    public function getSchoolCodeAttribute()
    {
        $schoolName = $this->user->school->name ?? '';
        
        $codes = [
            'Alaminos City National High School' => 'ACNHS',
            'Alos National High School' => 'ANHS', 
            'Cayucay National High School' => 'CNHS',
            'Inerangan National High School' => 'INHS',
            'Ildefonso Quimson Comprehensive High School' => 'IQCHS',
            'Pangapisan Integrated School' => 'PIS',
            'Polo National High School' => 'PNHS',
            'San Vicente National High School' => 'SVNHS',
            'Telbang National High School' => 'TNHS',
        ];
        
        return $codes[$schoolName] ?? 'SCH';
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($paper) {
            // SIMPLER VALIDATION - just log if user_id is missing
            if (!$paper->user_id) {
                \Log::warning('Research paper created without user_id: ' . $paper->title);
            }
            // Don't throw exception - allow creation to proceed
        });

        static::updating(function ($paper) {
            if ($paper->isDirty('status') && $paper->status === 'approved' && !$paper->research_id) {
                $paper->research_id = self::generateResearchId(
                    $paper->school_code, 
                    $paper->research_year ?? now()->year
                );
            }
        });
    }

    public function adviser()
    {
        return $this->belongsTo(User::class, 'adviser_id');
    }
}