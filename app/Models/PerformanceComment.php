<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PerformanceComment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'performance_review_id',
        'commenter_id',
        'comment_type',
        'section',
        'comment',
        'attachments',
        'is_confidential',
        'is_development_focused',
        'visibility',
        'commented_at',
        'replied_to'
    ];

    protected $casts = [
        'attachments' => 'array',
        'is_confidential' => 'boolean',
        'is_development_focused' => 'boolean',
        'commented_at' => 'datetime',
    ];

    protected $appends = ['uuid'];

    public function getUuidAttribute()
    {
        return $this->attributes['uuid'];
    }

    public function performanceReview(): BelongsTo
    {
        return $this->belongsTo(PerformanceReview::class);
    }

    public function commenter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'commenter_id', 'uuid');
    }

    public function parentComment(): BelongsTo
    {
        return $this->belongsTo(PerformanceComment::class, 'replied_to', 'uuid');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(PerformanceComment::class, 'replied_to', 'uuid');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('comment_type', $type);
    }

    public function scopeConfidential($query)
    {
        return $query->where('is_confidential', true);
    }

    public function scopeDevelopmentFocused($query)
    {
        return $query->where('is_development_focused', true);
    }

    public function scopeByVisibility($query, $visibility)
    {
        return $query->where('visibility', $visibility);
    }

    public function scopeBySection($query, $section)
    {
        return $query->where('section', $section);
    }

    public function scopeTopLevel($query)
    {
        return $query->whereNull('replied_to');
    }

    public function getCommentTypeDisplayName()
    {
        return match($this->comment_type) {
            'self_assessment' => 'Self Assessment',
            'manager_feedback' => 'Manager Feedback',
            'peer_feedback' => 'Peer Feedback',
            'development_note' => 'Development Note',
            'meeting_note' => 'Meeting Note',
            'goal_progress' => 'Goal Progress',
            'general' => 'General Comment',
            default => ucwords(str_replace('_', ' ', $this->comment_type))
        };
    }

    public function getVisibilityDisplayName()
    {
        return match($this->visibility) {
            'employee_manager_hr' => 'Employee, Manager & HR',
            'manager_hr_only' => 'Manager & HR Only',
            'hr_only' => 'HR Only',
            'public' => 'Public',
            default => ucwords(str_replace('_', ' ', $this->visibility))
        };
    }

    public function canBeViewedBy($user)
    {
        // HR can see everything
        if ($user->hasRole('hr')) {
            return true;
        }

        // Check visibility settings
        switch ($this->visibility) {
            case 'hr_only':
                return $user->hasRole('hr');
            
            case 'manager_hr_only':
                return $user->hasRole(['hr', 'manager']);
            
            case 'employee_manager_hr':
                // Get the employee being reviewed
                $employee = $this->performanceReview->employee;
                return $user->hasRole(['hr', 'manager']) || 
                       $user->employee_id === $employee->id;
            
            case 'public':
                return true;
            
            default:
                return false;
        }
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
            if (empty($model->commented_at)) {
                $model->commented_at = now();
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