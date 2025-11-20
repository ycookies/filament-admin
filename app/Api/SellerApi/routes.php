<?php

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

# 无授权可访问的路由
Route::post('auth/login', 'AuthController@login');
Route::post('auth/logout', 'AuthController@logout');

# 需要授权的路由组
Route::group(['middleware' => ['seller.apiAuth']], function (Router $router) {
    
    // $router->apiResource('/article',ArticleController::class);
});
