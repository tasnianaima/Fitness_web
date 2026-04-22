<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bmi extends Model
{
    protected $fillable = [
        'user_id',
        'height',
        'weight',
        'bmi',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}