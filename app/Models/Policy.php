<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
class Policy extends Model
{
    use HasFactory;

    protected $keyType = 'string'; // Specify key type
    public $incrementing = false; // Disable auto-incrementing

    protected $table = 'policy';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'user_id',
        'status',
        'date'
    ];



    public function departments()
    {
        return $this->belongsToMany(Department::class, 'policy_department');
    }

    public function positions()
    {
        return $this->belongsToMany(Position::class, 'policy_position');
    }

    public function regions()
    {
        return $this->belongsToMany(Region::class, 'policy_region');
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'policy_employee');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachments::class, 'record_id')->where('type', 'policy')->orderByDesc('updated_at');
    }

    public function latestAttachment()
    {
        return $this->hasOne(Attachments::class, 'record_id')->latest();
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
