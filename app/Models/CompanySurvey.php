<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class CompanySurvey extends Model
{
    use HasFactory;

    protected $table = 'company_survey';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'template_id',
        'user_id',
        'status',
        'start',
        'end',
        'sent_to_employee',
        'repeat_period',
        'initial_sent_out_date',
        'visibility_days',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(Templates::class, 'template_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(CompanySurveyFormData::class, 'survey_id');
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
