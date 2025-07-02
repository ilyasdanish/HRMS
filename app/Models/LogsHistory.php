<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogsHistory extends Model
{
    public $timestamps = false;

    protected $table = 'change_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'action_type', // 'Insert', 'Update'
        'record_id',
        'table_name',
        'column_name',
        'old_value',
        'new_value',
        'new_value',
        'user_id'
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function oldValueUser()
    {
        return $this->hasOne(User::class, 'id', 'old_value');
    }

    public function newValueUser()
    {
        return $this->hasOne(User::class, 'id', 'new_value');
    }


}
