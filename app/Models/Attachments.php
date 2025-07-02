<?php

namespace App\Models;

use http\Env\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Attachments extends Model
{
    use HasFactory;
    protected $fillable = ['record_id', 'type', 'filename', 'path', 'filetype'];

    public function leave()
    {
        return $this->belongsTo(Leave::class, 'record_id');
    }

    public function promotion()
    {
        return $this->belongsTo(Promotions::class, 'record_id');
    }

    public function demotion()
    {
        return $this->belongsTo(Demotions::class, 'record_id');
    }

    public function termination()
    {
        return $this->belongsTo(Terminations::class, 'record_id');
    }

    public function resignation()
    {
        return $this->belongsTo(Resignation::class, 'record_id');
    }

    public function policy()
    {
        return $this->belongsTo(Policy::class, 'record_id');
    }

    public function saveAttachment($request, $model, $type = 'any'){
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
                $path = $file->storeAs('uploads/global/attachments', $filename, 'public');

                $files= [
                    'record_id' => $model->id,
                    'filename' => $file->getClientOriginalName(),
                    'path' => $path,
                    'type' => $type,
                    'filetype' => $file->getClientMimeType(),
                ];
                $this::create($files);
            }
        }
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
