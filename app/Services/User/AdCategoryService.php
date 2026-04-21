<?php

namespace App\Services\User;

use App\Models\AdCategory;

class AdCategoryService{
    public static function List(){
        return AdCategory::orderBy('order', 'asc')->get();
    }
}