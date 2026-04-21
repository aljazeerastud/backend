<?php

namespace App\Services\User;

use App\Models\Country;

class CountryService{
    public static function List(){
        return Country::orderBy(app()->getLocale() . '_name', 'asc')->get();
    }

    public static function GetDetails($country){
        return Country::with('states')->where('id', $country)->first();
    }
}