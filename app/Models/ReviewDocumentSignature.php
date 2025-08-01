<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReviewDocumentSignature extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'signer_id',
        'signer_role',
        'signed_at',
        'signature_method',
        'signature_data',
        'ip_address',
        'comments',
        'is_valid'
    ];

    protected $casts = [
        'signed_at' => 'datetime',
        'is_valid' => 'boolean',
    ];

    protected $appends = ['uuid'];

    public function getUuidAttribute()
    {
        return $this->attributes['uuid'];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(ReviewDocument::class);
    }

    public function signer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signer_id', 'uuid');
    }

    public function scopeValid($query)
    {
        return $query->where('is_valid', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('signer_role', $role);
    }

    public function getSignerRoleDisplayName()
    {
        return match($this->signer_role) {
            'employee' => 'Employee',
            'manager' => 'Manager',
            'hr' => 'HR Representative',
            'senior_management' => 'Senior Management',
            default => ucwords(str_replace('_', ' ', $this->signer_role))
        };
    }

    public function getSignatureMethodDisplayName()
    {
        return match($this->signature_method) {
            'digital' => 'Digital Signature',
            'electronic' => 'Electronic Signature',
            'wet_signature' => 'Wet Signature (Scanned)',
            default => ucwords(str_replace('_', ' ', $this->signature_method))
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
            if (empty($model->signed_at)) {
                $model->signed_at = now();
            }
            if (empty($model->ip_address)) {
                $model->ip_address = request()->ip();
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