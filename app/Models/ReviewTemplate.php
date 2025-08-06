<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReviewTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'type',
        'is_active',
        'is_default',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];



    public function categories(): HasMany
    {
        return $this->hasMany(ReviewTemplateCategory::class, 'template_id')->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function getTypeDisplayName()
    {
        return match($this->type) {
            'self_assessment' => 'Self Assessment',
            'manager_assessment' => 'Manager Assessment',
            'peer_feedback' => 'Peer Feedback',
            'customer_feedback' => 'Customer Feedback',
            'direct_feedback' => 'Direct Report Feedback',
            default => ucwords(str_replace('_', ' ', $this->type))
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


    }
}
