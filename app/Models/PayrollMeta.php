<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class PayrollMeta extends Model
{
    use HasFactory;


    protected $table = 'payroll_metas';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['pay_id','meta_key', 'meta_value'];

    public function payroll()
    {
        return $this->belongsTo(Payroll::class, 'pay_id');
    }

}
