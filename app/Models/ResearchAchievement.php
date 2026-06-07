<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchAchievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'research_paper_id',
        'title',
        'icon',
        'color',
        'description',
        'organization',
        'awarded_date',
        'award_type',
        'notes',
        'awarded_by_user_id'
    ];

    protected $casts = [
        'awarded_date' => 'date',
    ];

    public function researchPaper(): BelongsTo
    {
        return $this->belongsTo(ResearchPaper::class);
    }

    public function awardedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'awarded_by_user_id');
    }

    /**
     * Get color class for Tailwind
     */
    public function getColorClass(): string
    {
        $colors = [
            'blue' => 'bg-blue-100 text-blue-800 border-blue-300',
            'green' => 'bg-green-100 text-green-800 border-green-300',
            'purple' => 'bg-purple-100 text-purple-800 border-purple-300',
            'gold' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
            'red' => 'bg-red-100 text-red-800 border-red-300',
            'pink' => 'bg-pink-100 text-pink-800 border-pink-300',
            'indigo' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
        ];

        return $colors[$this->color] ?? $colors['blue'];
    }

    /**
     * Get emoji icon for achievement
     */
    public static function getIconEmoji($icon): string
    {
        $icons = [
            'star' => '⭐',
            'trophy' => '🏆',
            'medal' => '🥇',
            'ribbon' => '🎗️',
            'award' => '🎖️',
            'crown' => '👑',
            'rocket' => '🚀',
            'flame' => '🔥'
        ];

        return $icons[$icon] ?? '⭐';
    }

    /**
     * Get SVG icon for achievement
     */
    public static function getIconSvg($icon): string
    {
        $icons = [
            'star' => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>',
            'trophy' => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"></path></svg>',
            'medal' => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v6a2 2 0 002 2h8a2 2 0 002-2V5a2 2 0 00-2-2H5zm13 6h-1v7a2 2 0 01-2 2H4a2 2 0 01-2-2v-7H1a1 1 0 110-2h1V5a4 4 0 014-4h8a4 4 0 014 4v2h1a1 1 0 110 2z"></path></svg>',
            'ribbon' => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path></svg>',
            'award' => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>',
            'crown' => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2h2a1 1 0 011 1v3a1 1 0 01-1 1h-1v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5H3a1 1 0 01-1-1V7a1 1 0 011-1h2V4zm13 4H4v3h12V8z"></path></svg>',
            'rocket' => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5.951-1.429 5.951 1.429a1 1 0 001.169-1.409l-7-14z"></path></svg>',
            'flame' => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>'
        ];

        return $icons[$icon] ?? $icons['star'];
    }
}