<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PerformanceGoal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'performance_review_id',
        'title',
        'description',
        'target_criteria',
        'start_date',
        'target_date',
        'progress_notes',
        'support_needed',
        'action_steps',
        'achievement_level',
        'goal_type',
        'final_comments',
        'created_by',
        'is_next',
    ];

    protected $casts = [
        'start_date' => 'date',
        'target_date' => 'date',
        'achievement_level' => 'decimal:2',
        'is_next' => 'boolean',
    ];



    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function performanceReview(): BelongsTo
    {
        return $this->belongsTo(PerformanceReview::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'created_by', 'id');
    }


    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeForReview($query, $reviewId)
    {
        return $query->where('performance_review_id', $reviewId);
    }

    public function getProgressColor()
    {
        if ($this->achievement_level >= 80) return 'success';
        if ($this->achievement_level >= 50) return 'warning';
        return 'danger';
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
