<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PerformanceMetas extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'performance_review_id',
        'review_feedback_id',
        'meta_key',
        'meta_value',
        'meta_description',
        'reviewer_type',
    ];

    public function reviewFeedback(): BelongsTo
    {
        return $this->belongsTo(ReviewFeedback::class);
    }

    public function performanceReview(): BelongsTo
    {
        return $this->belongsTo(PerformanceReview::class);
    }
}
