<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'date', 'in_time', 'out_time', 'status'
    ];
    protected $casts = [
    'date' => 'date',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

