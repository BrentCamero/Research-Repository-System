<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'usage_count',
        'approved_usage_count',
        'is_frozen',
        'is_hidden',
    ];

    protected $casts = [
        'is_frozen' => 'boolean',
        'is_hidden' => 'boolean',
    ];

    public function researchPapers(): BelongsToMany
    {
        return $this->belongsToMany(ResearchPaper::class, 'research_tags');
    }

    public static function getByCategory($category)
    {
        return self::where('category', $category)->get();
    }

    public static function getStrands()
    {
        return self::where('category', 'strand')->get();
    }

    public static function getTopics()
    {
        return self::where('category', 'topic')->get();
    }

    public static function getMethodologies()
    {
        return self::where('category', 'methodology')->get();
    }

    public function incrementUsage()
    {
        $this->increment('usage_count');
    }

    public function decrementUsage()
    {
        if ($this->usage_count > 0) {
            $this->decrement('usage_count');
        }
    }
}
