<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class Region extends Model
{
    use HasFactory;

    protected $keyType = 'string'; // Specify key type
    public $incrementing = false; // Disable auto-incrementing

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'short_name',
        'phone',
        'email',
        'address',
        'timezone'
    ];


    public function polices(): BelongsToMany
    {
        return $this->belongsToMany(Policy::class, 'policy_region');
    }

    public function payrolls(): BelongsToMany
    {
        return $this->belongsToMany(Payroll::class, 'payroll');
    }

    public function shifts(): BelongsToMany
    {
        return $this->belongsToMany(Shift::class, 'shifts_region');
    }

    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Documents::class, 'document_regions');
    }

    public function fields(): BelongsToMany
    {
        return $this->belongsToMany(EmployeeFields::class)
            ->withPivot('is_visible', 'is_required')
            ->withTimestamps();
    }

    public function holidays(): BelongsToMany
    {
        return $this->belongsToMany(Holiday::class, 'holidays_region');
    }

    public function classifications(): BelongsToMany
    {
        return $this->belongsToMany(Classifications::class, 'classifications_region');
    }

    public function costCenters(): BelongsToMany
    {
        return $this->belongsToMany(CostCenters::class, 'cost_centers_region');
    }

    public  function banks(): BelongsToMany
    {
        return $this->belongsToMany(Bank::class, 'banks_region');
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });

        static::updating(function ($model) {
            $userId = Auth::check() ? Auth::id() : 0;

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
            $userId = Auth::check() ? Auth::id() : 0;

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
