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
        'chapter1',
        'chapter2',
        'chapter3',
        'chapter4',
        'chapter5',
        'references',
        'members',
        'file_path',
        'status',
        'proposal_status',
        'teacher_adviser',
        'user_id',
        'approved_by',
        'feedback',
        'proposal_feedback',
        'full_research_feedback',
        'proposal_approved_at',
        'final_approved_at',
        'adviser_id'
    ];


    protected $casts = [
        'status' => 'string',
        'proposal_status' => 'string',
        'research_year' => 'integer',
        'proposal_approved_at' => 'datetime',
        'final_approved_at' => 'datetime'
    ];
    
    /**
     * Check if this is a complete research (all required fields filled)
     */
    public function isComplete(): bool
    {
        return !empty($this->title) &&
               !empty($this->abstract) &&
               !empty($this->members) &&
               !empty($this->chapter1) &&
               !empty($this->chapter2) &&
               !empty($this->chapter3) &&
               !empty($this->chapter4) &&
               !empty($this->chapter5) &&
               !empty($this->references) &&
               !empty($this->teacher_adviser) &&
               !empty($this->research_year);
    }
    
    /**
     * Check if proposal (Page 1) is complete
     */
    public function isProposalComplete(): bool
    {
        return !empty($this->title) &&
               !empty($this->abstract) &&
               !empty($this->members);
    }
    
    /**
     * Proposal status constants
     */
    const STATUS_PENDING_PROPOSAL = 'pending_proposal';
    const STATUS_PROPOSAL_APPROVED = 'proposal_approved';
    const STATUS_PROPOSAL_REVISION = 'proposal_revision';
    const STATUS_PENDING_FINAL = 'pending_final';
    const STATUS_FULL_RESEARCH_REVISION = 'full_research_revision';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    public static function generateResearchId($schoolCode, $year)
    {
        // Get the highest sequence number for this school and year
        $latestId = self::where('research_year', $year)
                    ->where('research_id', 'like', $schoolCode . $year . '-%')
                    ->whereNotNull('research_id')
                    ->orderByRaw('CAST(SUBSTRING(research_id, -4) AS UNSIGNED) DESC')
                    ->value('research_id');
        
        if ($latestId) {
            // Extract the sequence number (last 4 digits)
            $lastSequence = (int) substr($latestId, -4);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }
        
        $sequence = str_pad($newSequence, 4, '0', STR_PAD_LEFT);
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

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'research_tags');
    }

    public function tagSubmission()
    {
        return $this->hasOne(ResearchTagSubmission::class);
    }

    public function achievements()
    {
        return $this->hasMany(ResearchAchievement::class)->orderBy('awarded_date', 'desc');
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

    public function getCombinedContentAttribute()
    {
        if ($this->content) {
            return $this->content; // Use old content if exists
        }

        // Combine all chapters
        $chapters = [
            'Chapter 1: Introduction' => $this->chapter1,
            'Chapter 2: Methodology' => $this->chapter2,
            'Chapter 3: Results' => $this->chapter3,
            'Chapter 4: Discussion' => $this->chapter4,
            'Chapter 5: Conclusion' => $this->chapter5,
            'References' => $this->references
        ];

        $combined = '';
        foreach ($chapters as $title => $content) {
            if (!empty($content)) {
                $combined .= "<h2>{$title}</h2>" . $content;
            }
        }

        return $combined;
    }

    public function views()
    {
        return $this->hasMany(ResearchView::class);
    }

    public function downloads()
    {
        return $this->hasMany(ResearchDownload::class);
    }

    // Accessor for view count
    public function getViewCountAttribute()
    {
        return $this->views()->count();
    }

    // Accessor for download count
    public function getDownloadCountAttribute()
    {
        return $this->downloads()->count();
    }

    // Scope for popular research
    public function scopePopular($query, $days = 30)
    {
        return $query->withCount(['views as recent_views_count' => function($q) use ($days) {
            $q->where('viewed_at', '>=', now()->subDays($days));
        }])->orderBy('recent_views_count', 'desc');
    }

    // Scope for most downloaded
    public function scopeMostDownloaded($query, $days = 30)
    {
        return $query->withCount(['downloads as recent_downloads_count' => function($q) use ($days) {
            $q->where('downloaded_at', '>=', now()->subDays($days));
        }])->orderBy('recent_downloads_count', 'desc');
    }

    // Check if user has viewed this research
    public function hasBeenViewedBy(User $user = null)
    {
        if (!$user) return false;
        
        return $this->views()->where('user_id', $user->id)->exists();
    }

    // Check if user has downloaded this research
    public function hasBeenDownloadedBy(User $user)
    {
        return $this->downloads()->where('user_id', $user->id)->exists();
    }
}