<?php

use App\Http\Controllers\api\CategoryController;
use App\Http\Controllers\api\CourseContoller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get("/categories" , [CategoryController::class , 'index']);
Route::get("/categories/{id}" , [CategoryController::class , 'show']);
Route::get("/courses/{id}" , [CourseContoller::class , 'show']);
Route::get("/services" , [CategoryController::class , 'index']);
// not complete register 
Route::get("/register/create" , [CategoryController::class , 'create']);

