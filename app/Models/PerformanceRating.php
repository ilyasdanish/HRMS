<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PerformanceRating extends Model
{
    use HasFactory;

    protected $fillable = [
        'review_feedback_id',
        'category',
        'subcategory',
        'rating',
        'comments',
        'examples',
        'improvement_suggestions',
        'requires_development',
        'rating_type'
    ];

    protected $casts = [
        'requires_development' => 'boolean',
    ];



    public function reviewFeedback(): BelongsTo
    {
        return $this->belongsTo(ReviewFeedback::class);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByRatingType($query, $type)
    {
        return $query->where('rating_type', $type);
    }

    public function scopeRequiresDevelopment($query)
    {
        return $query->where('requires_development', true);
    }

    public function scopeHighRatings($query, $threshold = 4)
    {
        return $query->where('rating', '>=', $threshold);
    }

    public function scopeLowRatings($query, $threshold = 3)
    {
        return $query->where('rating', '<=', $threshold);
    }

    public function getRatingLabel()
    {
        return match($this->rating) {
            1 => 'Below Expectations',
            2 => 'Needs Improvement',
            3 => 'Meets Expectations',
            4 => 'Exceeds Expectations',
            5 => 'Outstanding',
            default => 'Not Rated'
        };
    }

    public function getRatingColor()
    {
        return match($this->rating) {
            1, 2 => 'danger',
            3 => 'warning',
            4, 5 => 'success',
            default => 'secondary'
        };
    }

    public function getCategoryDisplayName()
    {
        return match($this->category) {
            'technical_skills' => 'Technical Skills & Knowledge',
            'quality_of_work' => 'Quality of Work',
            'productivity_efficiency' => 'Productivity & Efficiency',
            'problem_solving' => 'Problem-Solving',
            'innovation_creativity' => 'Innovation & Creativity',
            'communication_skills' => 'Communication Skills',
            'teamwork_collaboration' => 'Teamwork & Collaboration',
            'technical_innovation' => 'Technical Innovation',
            'safety_standards' => 'Safety Standards Adherence',
            'quality_focus' => 'Quality Focus',
            'professional_excellence' => 'Professional Excellence',
            'customer_focus' => 'Customer Focus',
            default => ucwords(str_replace('_', ' ', $this->category))
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });

        static::updating(function ($model) {
            $userId = Auth::check() ? Auth::id() : null;

            foreach ($model->getDirty() as $column => $newValue) {
                $oldValue = $model->getOriginal($column);
                if ($oldValue != $newValue) {
                    DB::table('change_logs')->insert([
                        'action_type' => 'Update',
                        'table_name' => $model->getTable(),
                        'column_name' => $column,
                        'old_value' => $oldValue,
                        'new_value' => $newValue,
                        'user_id' => $userId,
                        'record_id' => $model->getKey(), // Primary key of the modified record
                        'changed_at' => now()
                    ]);
                }
            }
        });

        // Event for insertions
        static::created(function ($model) {
            $userId = Auth::check() ? Auth::id() : null;

            // Log the creation of a new record
            DB::table('change_logs')->insert([
                'action_type' => 'Insert',
                'table_name' => $model->getTable(),
                'column_name' => 'all',
                'old_value' => null,
                'new_value' => json_encode($model->attributesToArray()), // Log the new record data
                'user_id' => $userId,
                'record_id' => $model->getKey(), // Record ID will be available after the record is created
                'changed_at' => now()
            ]);
        });
    }
}
