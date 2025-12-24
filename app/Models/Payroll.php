<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable=[
       'user_id',
       'month',
       'base_salary',
       'working_days',
       'present_days',
       'late_days',
       'absent_days',
       'deduction',
       'net_salary',
    ];
    public function user()
{
    return $this->belongsTo(User::class);
}

}
