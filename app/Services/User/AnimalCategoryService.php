<?php

namespace App\Services\User;

use App\Models\AnimalCategory;

class AnimalCategoryService{
    public static function List(){
        return AnimalCategory::whereNull('animal_category_id')->orderBy(app()->getLocale() . '_name', 'asc')->get();
    }

    public static function GetDetails($animal_category){
        return AnimalCategory::with('animal_sub_categories')->where('id', $animal_category)->first();
    }
}