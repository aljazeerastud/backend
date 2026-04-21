<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OTP extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'channel',
        'used_at'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
