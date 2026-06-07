<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentWhitelist extends Model
{
    protected $table = 'student_whitelist';

    protected $fillable = [
        'lrn',
        'full_name',
        'section',
        'grade_level',
        'strand',
        'school_id',
        'student_id',
        'added_by',
        'is_active',
        'added_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'added_at' => 'datetime',
    ];

    /**
     * Get the school that owns the whitelist entry
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the teacher who added this whitelist entry
     */
    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    /**
     * Scope: Get active whitelisted students
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get students by school
     */
    public function scopeBySchool($query, $schoolId)
    {
        return $query->where('school_id', $schoolId);
    }

    /**
     * Check if LRN exists and is active in whitelist
     */
    public static function isWhitelisted($lrn, $schoolId = null)
    {
        $query = self::where('lrn', $lrn)->active();
        
        if ($schoolId) {
            $query->where('school_id', $schoolId);
        }

        return $query->first();
    }

    /**
     * Validate LRN format (12 digits)
     */
    public static function validateLRN($lrn)
    {
        return preg_match('/^\d{12}$/', $lrn);
    }

    /**
     * Get display name for student
     */
    public function getDisplayNameAttribute()
    {
        return $this->full_name . ' (' . $this->lrn . ')';
    }
}
