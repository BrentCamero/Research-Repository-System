<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    
    use HasFactory, Notifiable, SoftDeletes;
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $fillable = [
        'name', 'email', 'password', 'lrn',
        'role', 'school_id', 'strand_id', 'is_approved',
        'registration_status', 'approved_by', 'approved_at', 'approval_notes',
        'deleted_by', 'delete_reason', 'delete_scheduled_at',
        'is_active' 
    ];

    protected $attributes = [
        'is_active' => true, // ADD THIS - default value
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string', // Role enum
            'is_approved' => 'boolean',
            'deleted_at' => 'datetime',
            'delete_scheduled_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function canUploadResearch(): bool
    {
        return $this->is_active && 
            $this->role === 'student' && 
            $this->is_approved && 
            $this->registration_status === 'approved' &&
            is_null($this->deleted_at);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function strand()
    {
        return $this->belongsTo(Strand::class);
    }

    public function researchPapers()
    {
        return $this->hasMany(ResearchPaper::class, 'user_id');
    }
    
    // Relationship to approver
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Relationship to user who deleted this account
    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    // Accessor for display name (shows "Former Student" if deleted)
    public function getDisplayNameAttribute(): string
    {
        if ($this->trashed()) {
            return $this->name . ' (Former Student)';
        }
        return $this->name;
    }

    // Check if user is active
    public function getIsActiveAttribute(): bool
    {
        // If the user is soft deleted, they're not active
        if (!is_null($this->deleted_at)) {
            return false;
        }

        // Otherwise, return the database column value (default to true if not set)
        return (bool) ($this->attributes['is_active'] ?? true);
    }

    // Scope for active users only
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at')
                    ->where('is_active', true);
    }
    

    // Scope for inactive (deleted) users
    public function scopeInactive($query)
    {
        return $query->whereNull('deleted_at')
                    ->where('is_active', false);
    }

    // Scope for users from a specific school
    public function scopeFromSchool($query, $schoolId)
    {
        return $query->where('school_id', $schoolId);
    }

    // Scope for students only
    public function scopeStudents($query)
    {
        return $query->where('role', 'student');
    }

}
