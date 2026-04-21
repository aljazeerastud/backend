<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Responses\Response;
use App\Services\User\AnimalCategoryService;
use Illuminate\Http\Request;

class AnimalCategoryController extends Controller
{
    public function index(){
        return Response::Success(AnimalCategoryService::List(), __('animals_categories_fetched'));
    }

    public function show($animal_category){
        return Response::Success(AnimalCategoryService::GetDetails($animal_category), __('animal_category_details_fetched'));
    }
}
