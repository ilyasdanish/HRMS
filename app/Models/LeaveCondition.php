<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
class LeaveCondition extends Model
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
        'leave_type_id',
        'gender',
        'min_tenure',
        'approval_required',
        'max_days_full_pay',
        'max_days_half_pay',
        'max_days_no_pay',
        'valid_during_probation',
        'misconduct_disqualifies',
        'safety_violation_disqualifies',
        'report_within_days',
        'validity_period_days',
        'allow_multiple_instances',
        'extensions',
        'medical_certificate_required',
        'religion'
    ];

    public function leaveType()
    {
        return $this->belongsTo(LeaveTypes::class);
    }

    public function departments()
    {
        return $this->belongsToMany(Department::class, 'leave_condition_department');
    }

    public function positions()
    {
        return $this->belongsToMany(Position::class, 'leave_condition_position');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'leave_condition_role');
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'leave_condition_employee');
    }

    public function regions()
    {
        return $this->belongsToMany(Region::class, 'leave_condition_region');
    }

    protected static function boot()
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
