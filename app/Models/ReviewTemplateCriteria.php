<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReviewTemplateCriteria extends Model
{
    use HasFactory;

    protected $table = 'review_template_criteria';

    protected $fillable = [
        'category_id',
        'criteria_name',
        'criteria_description',
        'rating_scale_description',
        'sort_order',
        'is_required',
        'allows_comments'
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'allows_comments' => 'boolean',
    ];



    public function category(): BelongsTo
    {
        return $this->belongsTo(ReviewTemplateCategory::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
}
