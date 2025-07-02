<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
class Demotions extends Model
{
    use HasFactory;


    protected $table = 'demotions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'employee_id',
        'user_id',
        'status',
        'approver_id',
        'from_department_id',
        'to_department_id',
        'from_position_id',
        'to_position_id',
        'salary_decrement',
        'demotion_date',
        'applied_at',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function fromDepartment()
    {
        return $this->belongsTo(Department::class, 'from_department_id');
    }

    public function toDepartment()
    {
        return $this->belongsTo(Department::class, 'to_department_id');
    }

    public function fromPosition()
    {
        return $this->belongsTo(Position::class, 'from_position_id');
    }

    public function toPosition()
    {
        return $this->belongsTo(Position::class, 'to_position_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachments::class, 'record_id')->where('type', 'demotion');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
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
