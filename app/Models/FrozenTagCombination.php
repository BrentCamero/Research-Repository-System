<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrozenTagCombination extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'tag_combination',
        'restriction_level',
        'reason',
        'frozen_by',
        'frozen_at',
    ];

    protected $casts = [
        'frozen_at' => 'datetime',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function frozenBy()
    {
        return $this->belongsTo(User::class, 'frozen_by');
    }

    public static function getFrozenCombinations($schoolId)
    {
        return self::where('school_id', $schoolId)
            ->where('frozen_at', '<=', now())
            ->get();
    }

    public function isFrozen($tagIds)
    {
        sort($tagIds);
        $combination = implode(',', $tagIds);
        return $this->tag_combination === $combination;
    }
}
