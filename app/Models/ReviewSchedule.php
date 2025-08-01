<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ReviewSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'review_type',
        'employee_start_date',
        'due_date',
        'process_start_date',
        'preparation_due',
        'self_assessment_due',
        'manager_assessment_due',
        'multi_source_due',
        'review_discussion_due',
        'documentation_due',
        'status',
        'performance_review_id',
        'manager_id',
        'holiday_adjustments',
        'notes',
        'is_rescheduled',
        'rescheduled_by',
        'rescheduled_at'
    ];

    protected $casts = [
        'employee_start_date' => 'date',
        'due_date' => 'date',
        'process_start_date' => 'date',
        'preparation_due' => 'date',
        'self_assessment_due' => 'date',
        'manager_assessment_due' => 'date',
        'multi_source_due' => 'date',
        'review_discussion_due' => 'date',
        'documentation_due' => 'date',
        'holiday_adjustments' => 'array',
        'is_rescheduled' => 'boolean',
        'rescheduled_at' => 'datetime',
    ];

    protected $appends = ['uuid'];

    public function getUuidAttribute()
    {
        return $this->attributes['uuid'];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id', 'id');
    }

    public function performanceReview(): BelongsTo
    {
        return $this->belongsTo(PerformanceReview::class);
    }

    public function rescheduledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rescheduled_by', 'uuid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeDueThisMonth($query)
    {
        return $query->whereBetween('due_date', [
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth()
        ]);
    }

    public function getCurrentPhase()
    {
        $now = Carbon::now()->toDateString();
        
        if ($now < $this->process_start_date) return 'not_started';
        if ($now <= $this->preparation_due) return 'preparation';
        if ($now <= $this->self_assessment_due) return 'self_assessment';
        if ($now <= $this->manager_assessment_due) return 'manager_assessment';
        if ($now <= $this->multi_source_due) return 'multi_source';
        if ($now <= $this->review_discussion_due) return 'review_discussion';
        if ($now <= $this->documentation_due) return 'documentation';
        
        return 'completed';
    }

    public function getPhaseDisplayName($phase = null)
    {
        $phase = $phase ?? $this->getCurrentPhase();
        
        return match($phase) {
            'not_started' => 'Not Started',
            'preparation' => 'Preparation Phase',
            'self_assessment' => 'Self Assessment',
            'manager_assessment' => 'Manager Assessment',
            'multi_source' => 'Multi-Source Feedback',
            'review_discussion' => 'Review Discussion',
            'documentation' => 'Documentation',
            'completed' => 'Completed',
            default => 'Unknown Phase'
        };
    }

    public function getReviewTypeDisplayName()
    {
        return match($this->review_type) {
            'probation_3_month' => '3-Month Probation Review',
            'probation_6_month' => '6-Month Probation Review',
            'mid_year' => 'Mid-Year Review',
            'annual' => 'Annual Review',
            'urgent' => 'Urgent Review',
            default => ucwords(str_replace('_', ' ', $this->review_type))
        };
    }

    public function isOverdue()
    {
        return Carbon::now()->isAfter($this->due_date) && $this->status !== 'completed';
    }

    public function getDaysUntilDue()
    {
        return Carbon::now()->diffInDays($this->due_date, false);
    }

    public static function calculateReviewDates($employeeStartDate, $reviewType)
    {
        $startDate = Carbon::parse($employeeStartDate);
        
        switch ($reviewType) {
            case 'probation_3_month':
                $dueDate = $startDate->copy()->addMonths(3);
                break;
            case 'probation_6_month':
                $dueDate = $startDate->copy()->addMonths(6);
                break;
            case 'mid_year':
                $dueDate = $startDate->copy()->addMonths(6);
                break;
            case 'annual':
                $dueDate = $startDate->copy()->addYear();
                break;
            default:
                $dueDate = $startDate->copy()->addYear();
        }

        // Calculate 8-week process dates
        $processStart = $dueDate->copy()->subWeeks(8);
        
        return [
            'due_date' => $dueDate,
            'process_start_date' => $processStart,
            'preparation_due' => $processStart->copy()->addWeeks(2),
            'self_assessment_due' => $processStart->copy()->addWeeks(3),
            'manager_assessment_due' => $processStart->copy()->addWeeks(4),
            'multi_source_due' => $processStart->copy()->addWeeks(5),
            'review_discussion_due' => $processStart->copy()->addWeeks(7),
            'documentation_due' => $dueDate->copy(),
        ];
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
            $userId = Auth::check() ? Auth::id() : 0;

            foreach ($model->getDirty() as $column => $newValue) {
                $oldValue = $model->getOriginal($column);
                if ($oldValue != $newValue) {
                    DB::table('logs_history')->insert([
                        'action_type' => 'Update',
                        'table_name' => $model->getTable(),
                        'column_name' => $column,
                        'old_value' => $oldValue,
                        'new_value' => $newValue,
                        'user_id' => $userId,
                        'record_id' => $model->getKey(),
                        'changed_at' => now()
                    ]);
                }
            }
        });

        static::created(function ($model) {
            $userId = Auth::check() ? Auth::id() : 0;

            DB::table('logs_history')->insert([
                'action_type' => 'Insert',
                'table_name' => $model->getTable(),
                'column_name' => 'all',
                'old_value' => null,
                'new_value' => json_encode($model->attributesToArray()),
                'user_id' => $userId,
                'record_id' => $model->getKey(),
                'changed_at' => now()
            ]);
        });
    }
}