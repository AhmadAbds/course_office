<?php

use App\Http\Controllers\api\CourseContoller;
use App\Http\Controllers\api\RegisterContoller;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DurationController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// welcome to course office
Route::get('/', function () {
    return view('welcome');
})->name("welcome"); 


// login
Route::get('/login' , [AuthController::class , 'showloginform'])->name('login');
Route::post('/login' , [AuthController::class , 'login']);


// register for student
Route::get('/register/create_student' , [RegisterController::class , 'createbystudent'])->name("register.student"); 
Route::post('/register_store_student' , [RegisterController::class , 'storestudent'])->name("register.storestudent");
Route::get('/register/success', function () {
    if (!session('success')) {
        return redirect()->route('welcome');
    }
    return view('register.success'); // تأكد أن اسم الملف success.blade.php
})->name('register.success');



Route::middleware(['auth'])->group(function(){
// update profile
Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');


// Courses
/* Route::Resource('courses' , CourseController::class); */
 Route::get('/courses' , [CourseController::class , 'index'])->name("courses.index"); 
Route::get('/courses/create' , [CourseController::class , 'create'])->name("courses.create"); 
Route::post('/courses' , [CourseController::class , 'store'])->name("courses.store"); 
Route::get('/courses/{course}/edit' , [CourseController::class , 'edit'])->name("courses.edit"); 
Route::put('/courses/{course}' , [CourseController::class , 'update'])->name("courses.update"); 
Route::delete('/courses/{course}' , [CourseController::class , 'destroy'])->name("courses.destroy"); 


// Category :
Route::get('/category' , [CategoryController::class , 'index'])->name("categories.index"); 
Route::get('/category/create' , [CategoryController::class , 'create'])->name("categories.create"); 
Route::post('/category' , [CategoryController::class , 'store'])->name("categories.store"); 
Route::get('/category/{category}' , [CategoryController::class , 'show'])->name("categories.show"); 
Route::get('/category/{category}/edit' , [CategoryController::class , 'edit'])->name("categories.edit"); 
Route::put('/category/{category}' , [CategoryController::class , 'update'])->name("categories.update"); 
Route::delete('/category/{category}' , [CategoryController::class , 'destroy'])->name("categories.destroy");


// Register :
Route::get('/register' , [RegisterController::class , 'index'])->name("register.index"); 
Route::get('/register/create' , [RegisterController::class , 'create'])->name("register.create"); 
Route::post('/register' , [RegisterController::class , 'store'])->name("register.store");
Route::get('/register/{register}/edit' , [RegisterController::class , 'edit'])->name("register.edit"); 
Route::put('/register/{register}' , [RegisterController::class , 'update'])->name("register.update"); 
Route::delete('/register/{register}' , [RegisterController::class , 'destroy'])->name("register.destroy");


// Teacher :
Route::get('/teachers' , [TeacherController::class , 'index'])->name("teachers.index"); 
Route::get('/teachers/create' , [TeacherController::class , 'create'])->name("teachers.create"); 
Route::post('/teachers' , [TeacherController::class , 'store'])->name("teachers.store"); 
Route::get('/teachers/{teacher}' , [TeacherController::class , 'show'])->name("teachers.show"); 
Route::get('/teachers/{teacher}/edit' , [TeacherController::class , 'edit'])->name("teachers.edit"); 
Route::put('/teachers/{teacher}' , [TeacherController::class , 'update'])->name("teachers.update"); 
Route::delete('/teachers/{teacher}' , [TeacherController::class , 'destroy'])->name("teachers.destroy");


// Duration :
Route::get('/durations' , [DurationController::class , 'index'])->name("durations.index"); 
Route::get('/durations/create' , [DurationController::class , 'create'])->name("durations.create"); 
Route::post('/durations' , [DurationController::class , 'store'])->name("durations.store"); 
Route::get('/durations/{duration}' , [DurationController::class , 'show'])->name("durations.show"); 
Route::get('/durations/{duration}/edit' , [DurationController::class , 'edit'])->name("durations.edit"); 
Route::put('/durations/{duration}' , [DurationController::class , 'update'])->name("durations.update"); 
Route::delete('/durations/{duration}' , [DurationController::class , 'destroy'])->name("durations.destroy");


// City :
Route::get('/cities' , [CityController::class , 'index'])->name("cities.index"); 
Route::get('/cities/create' , [CityController::class , 'create'])->name("cities.create"); 
Route::post('/cities' , [CityController::class , 'store'])->name("cities.store"); 
Route::get('/cities/{city}/edit' , [CityController::class , 'edit'])->name("cities.edit"); 
Route::put('/cities/{city}' , [CityController::class , 'update'])->name("cities.update"); 
Route::delete('/cities/{city}' , [CityController::class , 'destroy'])->name("cities.destroy"); 

// Services
Route::resource('services' , ServiceController::class);
Route::get('service/trash' , [ServiceController::class , 'trash'])->name('services.trash');
Route::delete('services/{id}/force-delete' , [ServiceController::class , 'forceDelete'])->name("services.force-delete");
Route::patch("services/{id}/restore" , [ServiceController::class , 'restore'])->name("services.restore");

Route::post('/logout' , [AuthController::class , 'logout'])->name('logout');
});
// courses for student
Route::get('/courses_studnet' , [CourseController::class , 'index_courses_student'])->name("courses.student");
Route::get('/courses/{course}' , [CourseController::class , 'show'])->name("courses.show"); 
