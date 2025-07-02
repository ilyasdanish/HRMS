<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class AttendanceClockHistory extends Model
{
    use HasFactory;


    protected $table = 'attendance_clock_history';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['id', 'attendance_id','clock', 'extra_info'];

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

}
