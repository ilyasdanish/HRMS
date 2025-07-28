<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SurveyUserAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_id', 'user_id', 'assigned_at', 'due_date',
        'submitted_at', 'repeat_batch', 'is_active',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'due_date' => 'datetime',
        'submitted_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function survey()
    {
        return $this->belongsTo(CompanySurvey::class, 'survey_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function formData()
    {
        return $this->hasMany(CompanySurveyFormData::class, 'assignment_id');
    }

    /**
     * Status helper: returns 'Submitted' or 'Pending'
     */
    public function getStatusAttribute()
    {
        return $this->submitted_at ? 'Submitted' : 'Pending';
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
        });
    }
}
