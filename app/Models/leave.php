<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class leave extends Model
{
    protected $fillable = ['user_id', 'from_date', 'to_date', 'type', 'reason', 'status'];

public function user()
{
    return $this->belongsTo(User::class);
}

}
