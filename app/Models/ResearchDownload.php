<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchDownload extends Model
{
    use HasFactory;

    protected $fillable = [
        'research_paper_id',
        'user_id',
        'ip_address',
        'user_agent',
        'downloaded_at'
    ];

    protected $casts = [
        'downloaded_at' => 'datetime'
    ];

    public $timestamps = false;

    public function researchPaper()
    {
        return $this->belongsTo(ResearchPaper::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}