<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class EmployeeChangesApproval extends Model
{
    use HasFactory;

    protected $keyType = 'string'; // Specify key type
    public $incrementing = false; // Disable auto-incrementing
    protected $table = 'employee_changes_approval';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'fields',
        'employee_id',
        'user_id',
        'status',
        'approver_id',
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
