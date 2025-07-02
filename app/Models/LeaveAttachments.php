<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveAttachments extends Model
{
    use HasFactory;
    protected $fillable = ['leave_id', 'filename', 'path', 'filetype'];

    public function leave()
    {
        return $this->belongsTo(Leave::class);
    }
}
