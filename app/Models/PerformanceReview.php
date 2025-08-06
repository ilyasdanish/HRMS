<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PerformanceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'type',
        'start_date',
        'end_date',
        'phase',
        'phase_due_date',
        'completion_date',
        'is_archived'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'phase_due_date' => 'date',
        'is_archived' => 'boolean',
    ];

    protected $appends = ['status', 'status_class'];

//    public function getUuidAttribute()
//    {
//        return $this->attributes['uuid'];
//    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }


    public function goals(): HasMany
    {
        return $this->hasMany(PerformanceGoal::class);
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(ReviewFeedback::class, 'review_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(PerformanceComment::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ReviewDocument::class);
    }

    public function schedule(): HasOne
    {
        return $this->hasOne(ReviewSchedule::class);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByPhase($query, $phase)
    {
        return $query->where('phase', $phase);
    }

    public function scopeActive($query)
    {
        return $query->where('is_archived', false);
    }

    /**
     * Scope: Get only overdue reviews.
     */
    public function scopeOverdue($query)
    {
        return $query->where('phase', '!=', 'finished')
            ->whereDate('phase_due_date', '<', now());
    }

    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function getTypeDisplayName()
    {
        return match($this->type) {
            'probation' => 'Probation Review',
            'mid-year' => 'Mid-Year Review',
            'annual' => 'Annual Review',
            'urgent' => 'Urgent Review',
            default => ucwords(str_replace('-', ' ', $this->type))
        };
    }

    public function getTypes()
    {
        return [
            'probation' => 'Probation Review',
            'mid-year' => 'Mid-Year Review',
            'annual' => 'Annual Review',
            'urgent' => 'Urgent Review'
        ];
    }

    public function getPhaseDisplayName()
    {
        return match($this->phase) {
            'preparation' => 'Preparation',
            'self' => 'Self Assessment',
            'manager' => 'Manager Assessment',
            'multi-source' => 'Multi-Source Feedback',
            'review' => 'Review & Discussion',
            'sign-offs' => 'Sign-offs & Documentation',
            'finished' => 'Completed',
            default => ucwords(str_replace('-', ' ', $this->phase))
        };
    }

    public function getStatusColor()
    {
        if ($this->is_archived) return 'secondary';
        if ($this->phase === 'finished') return 'success';
        if ($this->isOverdue()) return 'danger';
        return 'primary';
    }

    public function isOverdue()
    {
        return $this->phase_due_date &&
               Carbon::now()->isAfter($this->phase_due_date) &&
               $this->phase !== 'finished';
    }

    public function getDaysUntilDue()
    {
        if (!$this->phase_due_date) return null;
        return Carbon::now()->diffInDays($this->phase_due_date, false);
    }

    public function getProgressPercentage()
    {
        $phases = ['preparation', 'self', 'manager', 'multi-source', 'review', 'sign-offs', 'finished'];
        $currentIndex = array_search($this->phase, $phases);

        if ($currentIndex === false) return 0;

        return round(($currentIndex / (count($phases) - 1)) * 100);
    }

    public function getSelfAssessment()
    {
        return $this->feedbacks()->where('source', 'self')->first();
    }

    public function getManagerAssessment()
    {
        return $this->feedbacks()->where('source', 'manager')->first();
    }

    public function getPeerFeedbacks()
    {
        return $this->feedbacks()->where('source', 'peer')->get();
    }

    public function getOverallRating()
    {
        // Calculate overall rating based on manager assessment
        $managerFeedback = $this->getManagerAssessment();
        if (!$managerFeedback) return null;

        return $managerFeedback->getAverageRating();
    }

    public function canAdvanceToNextPhase()
    {
        switch ($this->phase) {
            case 'preparation':
                // Can advance when schedule is set up
                return $this->schedule !== null;

            case 'self':
                // Can advance when self assessment is completed
                return $this->getSelfAssessment() !== null;

            case 'manager':
                // Can advance when manager assessment is completed
                return $this->getManagerAssessment() !== null;

            case 'multi-source':
                // Can advance when required peer feedbacks are received
                return $this->getPeerFeedbacks()->count() > 0;

            case 'review':
                // Can advance when meeting is completed (has meeting notes)
                return $this->comments()->where('comment_type', 'meeting_note')->exists();

            case 'sign-offs':
                // Can advance when all required signatures are collected
                $signedDocuments = $this->documents()
                    ->where('requires_signature', true)
                    ->get()
                    ->filter(fn($doc) => $doc->isFullySigned());

                return $signedDocuments->count() > 0;

            default:
                return false;
        }
    }

    public function getStatusAttribute()
    {
        if ($this->phase === 'finished') {
            return 'completed';
        }

        if ($this->phase_due_date && now()->greaterThan($this->phase_due_date)) {
            return 'overdue';
        }

        return 'ongoing';
    }

    public function getStatusClassAttribute()
    {
        if ($this->phase === 'finished') {
            return 'success';
        }

        if ($this->phase_due_date && now()->greaterThan($this->phase_due_date)) {
            return 'danger';
        }

        return 'warning';
    }

    /**
     * Move review to a new phase with optional due date.
     */
    public function moveToPhase(string $phase, ?Carbon $dueDate = null): void
    {
        $this->phase = $phase;
        $this->phase_due_date = $dueDate;
        $this->save();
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
