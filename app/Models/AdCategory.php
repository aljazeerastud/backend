<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCategory extends Model
{
    protected $fillable = [
        'ar_name',
        'en_name',
        'icon',
        'ad_price',
        'ad_duration',
        'order'
    ];

    protected $appends = [
        'name'
    ];

    public function getNameAttribute(){
        return app()->getLocale() == 'en' ? $this->attributes['en_name'] : $this->attributes['ar_name'];
    }

    public function getIconAttribute(){
        return asset('storage/' . $this->attributes['icon']);
    }
}
