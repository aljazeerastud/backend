<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = [
        'ar_name',
        'en_name',
        'flag'
    ];

    protected $appends = [
        'name'
    ];

    public function getFlagAttribute(){
        return asset('storage/' . $this->attributes['flag']);
    }

    public function getNameAttribute(){
        return app()->getLocale() == 'en' ? $this->attributes['en_name'] : $this->attributes['ar_name'];
    }

    public function states(){
        return $this->hasMany(State::class)->orderBy(app()->getLocale() . '_name', 'asc');
    }
}
