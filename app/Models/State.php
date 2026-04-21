<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = [
        'ar_name',
        'en_name',
        'country_id'
    ];

    protected $appends = [
        'name'
    ];

    public function getNameAttribute(){
        return app()->getLocale() == 'en' ? $this->attributes['en_name'] : $this->attributes['ar_name'];
    }

    public function country(){
        return $this->belongsTo(Country::class);
    }
}
