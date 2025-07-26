<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Employee extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'employment_id',
        'first_name',
        'middle_name',
        'last_name',
        'status'
    ];

    protected $appends = ['meta_fields', 'full_name'];

    protected $metaCache = null;
    protected $cachedShift = null;

    protected $cachedUser = null;


    public function fields(): HasMany
    {
        return $this->hasMany(EmployeeMeta::class, 'employee_id');
    }

    public function getMeta(string $key, $default = null)
    {
        if ($this->metaCache === null) {
            // Check if fields are already loaded
            $fields = $this->relationLoaded('fields') ? $this->fields : $this->fields()->get();
            $this->metaCache = $fields->pluck('meta_value', 'meta_key')->toArray();
        }

        return $this->metaCache[$key] ?? $default;
    }

    public function metas(): array
    {
        return $this->fields->pluck('meta_key', 'meta_value')->toArray();
    }

    public function getMetaFieldsAttribute(): array
    {
        if ($this->metaCache === null) {
            $this->metaCache = $this->fields->pluck('meta_value', 'meta_key')->toArray();
        }

        $metaFields = $this->metaCache;

        foreach (['profile_image', 'passport_copy', 'license_copy', 'national_id_copy', 'visa_copy', 'labour_card_copy', 'policy_copy'] as $fileKey) {
            if (!empty($metaFields[$fileKey])) {
                $metaFields[$fileKey] = $metaFields[$fileKey];
            }
        }

        return $metaFields;
    }

    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    public function getRegionIdAttribute()
    {
        return $this->getMeta('region_id');
    }

    public function getRegionAttribute()
    {
        $id = $this->region_id;
        return $id ? Region::find($id) : null;
    }

    public function getDepartmentIdAttribute()
    {
        return $this->getMeta('department_id');
    }

    public function getDepartmentAttribute()
    {
        $id = $this->department_id;
        return $id ? Department::find($id) : null;
    }

    public function getPositionIdAttribute()
    {
        return $this->getMeta('position_id');
    }

    public function getPositionAttribute()
    {
        $id = $this->position_id;
        return $id ? Position::find($id) : null;
    }

    public function getRoleIdAttribute()
    {
        return $this->getMeta('role_id');
    }

    public function getRoleAttribute()
    {
        $id = $this->role_id;
        return $id ? Role::find($id) : null;
    }

    public function getShiftIdAttribute()
    {
        return $this->getMeta('shift_id');
    }

    public function getShiftAttribute()
    {
        if ($this->cachedShift) return $this->cachedShift;

        $id = $this->shift_id;
        return $this->cachedShift = $id ? Shift::find($id) : null;
    }

    public function getBankIdAttribute()
    {
        return $this->getMeta('bank_id');
    }

    public function getBankAttribute()
    {
        $id = $this->bank_id;
        return $id ? Bank::find($id) : null;
    }

    public function getReportEmployeeAttribute()
    {
        $id = $this->getMeta('report_to');
        return $id ? Employee::find($id) : null;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'employee_id');
    }

    public function getCachedUserAttribute()
    {
        if ($this->cachedUser) return $this->cachedUser;

        return $this->cachedUser = $this->user;
    }

    public function changesApprovals(): HasMany
    {
        return $this->hasMany(EmployeeChangesApproval::class);
    }

    public function leaveConditions(): BelongsToMany
    {
        return $this->belongsToMany(LeaveCondition::class, 'leave_condition_employee');
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class, 'employee_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'employee_id');
    }

    public function polices(): BelongsToMany
    {
        return $this->belongsToMany(Policy::class, 'policy_employee');
    }

    public function payrollItems(): HasMany
    {
        return $this->hasMany(PayrollItems::class, 'employee_id');
    }

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslips::class, 'employee_id');
    }

    public function advanceSalaries(): HasMany
    {
        return $this->hasMany(AdvanceSalary::class, 'employee_id');
    }

    public function LeaveBalance(){
        return $this->hasMany(LeaveBalance::class, 'employee_id');
    }

    // Optional: Define a relationship to signed_documents THROUGH the user
    public function signedDocuments()
    {
        return $this->hasManyThrough(
            SignedDocuments::class,
            User::class,
            'employee_id', // Foreign key on users table
            'user_id',     // Foreign key on signed_documents table
            'id',          // Local key on employees table
            'id'           // Local key on users table
        );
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
                        'record_id' => $model->getKey(),
                        'changed_at' => now()
                    ]);
                }
            }
        });

        static::created(function ($model) {
            $userId = Auth::check() ? Auth::id() : 0;

            DB::table('change_logs')->insert([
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
