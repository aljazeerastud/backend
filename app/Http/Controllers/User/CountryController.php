<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Responses\Response;
use App\Services\User\CountryService;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index(){
        return Response::Success(CountryService::List(), __('messages.countries_fetched'));
    }

    public function show($country){
        return Response::Success(CountryService::GetDetails($country), __('messages.country_details_fetched'));
    }
}
