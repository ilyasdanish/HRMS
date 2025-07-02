<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveComments extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'leave_id', 'parent_id', 'body'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(LeaveComments::class, 'parent_id');
    }

    public function media()
    {
        return $this->hasMany(LeaveCommentsMedia::class, 'comment_id');
    }
}
