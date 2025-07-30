<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use mysql_xdevapi\Table;
use Spatie\Permission\Models\Role;
class ActivityRatings extends Model
{
    use HasFactory;


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uuid',
        'assignment_id',
        'manager_id',
        'rating',
        'comments',
        'rated_at',
    ];

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function assignment()
    {
        return $this->belongsTo(ActivityUserAssignment::class, 'assignment_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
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
