<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use mysql_xdevapi\Table;
use Spatie\Permission\Models\Role;
class Activity extends Model
{
    use HasFactory;


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uuid',
        'title',
        'start_date',
        'end_date',
        'status',
    ];

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function getStatusAttribute()
    {
        if ($this->is_archived) {
            return 'archived';
        }

        $today = Carbon::today();

        if ($today->lt(Carbon::parse($this->start_date))) {
            return 'upcoming';
        } elseif ($today->between(Carbon::parse($this->start_date), Carbon::parse($this->end_date))) {
            return 'ongoing';
        } else {
            return 'completed';
        }
    }

    public function assignments()
    {
        return $this->hasMany(ActivityUserAssignment::class);
    }

    public function sections()
    {
        return $this->hasMany(ActivitySection::class);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
        });

    }

}
