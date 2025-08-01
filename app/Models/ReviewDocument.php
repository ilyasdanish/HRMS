<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReviewDocument extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'performance_review_id',
        'document_type',
        'document_name',
        'file_path',
        'file_name',
        'mime_type',
        'file_size',
        'uploaded_by',
        'uploaded_at',
        'requires_signature',
        'is_final',
        'version',
        'description',
        'metadata'
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'requires_signature' => 'boolean',
        'is_final' => 'boolean',
        'metadata' => 'array',
    ];

    protected $appends = ['uuid', 'file_size_human'];

    public function getUuidAttribute()
    {
        return $this->attributes['uuid'];
    }

    public function getFileSizeHumanAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function performanceReview(): BelongsTo
    {
        return $this->belongsTo(PerformanceReview::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'uuid');
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(ReviewDocumentSignature::class, 'document_id');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('document_type', $type);
    }

    public function scopeFinal($query)
    {
        return $query->where('is_final', true);
    }

    public function scopeRequiresSignature($query)
    {
        return $query->where('requires_signature', true);
    }

    public function scopeLatestVersion($query)
    {
        return $query->orderBy('version', 'desc');
    }

    public function getDocumentTypeDisplayName()
    {
        return match($this->document_type) {
            'self_assessment_pdf' => 'Self Assessment PDF',
            'manager_assessment_pdf' => 'Manager Assessment PDF',
            'consolidated_report' => 'Consolidated Report',
            'development_plan' => 'Development Plan',
            'meeting_minutes' => 'Meeting Minutes',
            'signed_review' => 'Signed Review',
            'goal_worksheet' => 'Goal Worksheet',
            'custom' => 'Custom Document',
            default => ucwords(str_replace('_', ' ', $this->document_type))
        };
    }

    public function getDownloadUrl()
    {
        return Storage::url($this->file_path);
    }

    public function getIconClass()
    {
        return match($this->mime_type) {
            'application/pdf' => 'fas fa-file-pdf text-danger',
            'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'fas fa-file-word text-primary',
            'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'fas fa-file-excel text-success',
            'image/jpeg', 'image/png', 'image/gif' => 'fas fa-file-image text-info',
            default => 'fas fa-file text-secondary'
        };
    }

    public function isSignedByRole($role)
    {
        return $this->signatures()->where('signer_role', $role)->where('is_valid', true)->exists();
    }

    public function isFullySigned()
    {
        if (!$this->requires_signature) {
            return true;
        }

        // Check if all required signatures are present
        $requiredRoles = ['employee', 'manager'];
        
        foreach ($requiredRoles as $role) {
            if (!$this->isSignedByRole($role)) {
                return false;
            }
        }

        return true;
    }

    public function getMissingSignatures()
    {
        if (!$this->requires_signature) {
            return [];
        }

        $requiredRoles = ['employee', 'manager'];
        $missing = [];

        foreach ($requiredRoles as $role) {
            if (!$this->isSignedByRole($role)) {
                $missing[] = $role;
            }
        }

        return $missing;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
            if (empty($model->uploaded_at)) {
                $model->uploaded_at = now();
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

        static::deleting(function ($model) {
            // Delete physical file when model is deleted
            if ($model->file_path && Storage::exists($model->file_path)) {
                Storage::delete($model->file_path);
            }
        });
    }
}