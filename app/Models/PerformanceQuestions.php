<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PerformanceQuestions extends Model
{
    use HasFactory;

    protected $fillable = [
        'review_feedback_id',
        'question',
        'comments',
        'reviewer_type'
    ];

    public function reviewFeedback(): BelongsTo
    {
        return $this->belongsTo(ReviewFeedback::class);
    }

}
