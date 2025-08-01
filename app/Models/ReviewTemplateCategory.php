<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReviewTemplateCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_id',
        'category_name',
        'category_description',
        'sort_order',
        'is_required'
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    protected $appends = ['uuid'];

    public function getUuidAttribute()
    {
        return $this->attributes['uuid'];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(ReviewTemplate::class);
    }

    public function criteria(): HasMany
    {
        return $this->hasMany(ReviewTemplateCriteria::class, 'category_id')->orderBy('sort_order');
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