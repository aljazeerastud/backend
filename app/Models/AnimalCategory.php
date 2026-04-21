<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnimalCategory extends Model
{
    protected $fillable = [
        'ar_name',
        'en_name',
        'animal_category_id'
    ];

    protected $appends = [
        'name'
    ];

    public function getNameAttribute(){
        return app()->getLocale() == 'en' ? $this->attributes['en_name'] : $this->attributes['ar_name'];
    }

    public function parent_animal_category(){
        return $this->belongsTo(AnimalCategory::class);
    }

    public function animal_sub_categories(){
        return $this->hasMany(AnimalCategory::class);
    }
}
