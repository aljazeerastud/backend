<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Responses\Response;
use App\Services\User\AdCategoryService;
use Illuminate\Http\Request;

class AdCategoryController extends Controller
{
    public function index(){
        return Response::Success(AdCategoryService::List(), __('messages.ad_categories_fetched'));
    }
}
