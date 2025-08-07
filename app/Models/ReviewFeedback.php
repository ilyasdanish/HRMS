<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReviewFeedback extends Model
{
    use HasFactory;

    protected $table = 'review_feedbacks';

    protected $fillable = [
        'review_id',
        'reviewer_id',
        'source',
        'status'
    ];

//    protected $appends = ['uuid'];
//
//    public function getUuidAttribute()
//    {
//        return $this->attributes['uuid'];
//    }

    public function review(): BelongsTo
    {
        return $this->belongsTo(PerformanceReview::class, 'review_id')->orderByDesc('phase_due_date');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'reviewer_id', 'id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(PerformanceRating::class);
    }

    public function strengths(): HasMany
    {
        return $this->hasMany(PerformanceStrengths::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(PerformanceQuestions::class);
    }

    public function scopeBySource($query, $source)
    {
        return $query->where('source', $source);
    }

    public function scopeSelfAssessment($query)
    {
        return $query->where('source', 'self');
    }

    public function scopeManagerFeedback($query)
    {
        return $query->where('source', 'manager');
    }

    public function scopePeerFeedback($query)
    {
        return $query->where('source', 'peer');
    }

    public function getSourceDisplayName()
    {
        return match($this->source) {
            'self' => 'Self Assessment',
            'manager' => 'Manager Assessment',
            'peer' => 'Peer',
            'direct-report' => 'Direct Report',
            'internal-customer' => 'Internal Customer',
            default => ucwords(str_replace('-', ' ', $this->source))
        };
    }

    public function getAverageRating()
    {
        return $this->ratings()->avg('rating');
    }

    public function getRatingByCategory($category)
    {
        return $this->ratings()->where('category', $category)->first();
    }

    public function metas(): HasMany
    {
        return $this->hasMany(PerformanceMetas::class);
    }

    public function getMeta(string $key, $default = null)
    {
        if ($this->metaCache === null) {
            // Check if fields are already loaded
            $fields = $this->relationLoaded('metas') ? $this->metas : $this->metas()->get();
            $this->metaCache = $fields->pluck('meta_value', 'meta_key')->toArray();
        }

        return $this->metaCache[$key] ?? $default;
    }

    public function getMetaDescription(string $key, $default = null)
    {
        // Load metas if not loaded
        $fields = $this->relationLoaded('metas') ? $this->metas : $this->metas()->get();

        // Find the matching meta row by key
        $meta = $fields->firstWhere('meta_key', $key);

        return $meta->meta_description ?? $default;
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
