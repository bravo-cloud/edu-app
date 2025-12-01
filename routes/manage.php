<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ManagerAuthController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\YearController;
use App\Http\Middleware\managerAuth;
use App\Http\Middleware\teacherAuth;
use App\Models\Lession;
use Illuminate\Support\Facades\Route;

Route::get('x' , function(){
    return "welcome omar" ;
}) ;










Route::get('login_form' , [ManagerAuthController::class , 'show_form'])->name('manager.auth.form') ;
Route::post('login_manager' , [ManagerAuthController::class , 'login_check'])->name('manager.auth.login') ;




Route::middleware(managerAuth::class)->group(function(){

    Route::get("index" , function(){
         return view('dashboard.pages.index') ;
    })->name('dash.index') ;


    Route::get("ms" , [MessageController::class , 'index'])->name('message.index') ;
    Route::post("ms_up" , [MessageController::class , 'up_ms'])->name('message.update') ;


    Route::resource('year' , YearController::class) ;
    Route::resource('sub' , SubController::class) ;
    Route::resource('teacher', TeacherController::class);
    Route::resource('manager', ManagerController::class);
    Route::resource('student', StudentController::class);


    Route::get('logout' , [ManagerAuthController::class , 'logout'])->name('manager.auth.logout') ;

}) ;


Route::middleware(teacherAuth::class)->group(function(){
        Route::get("index2" , function(){
         return view('dashboard.pages.index') ;
    })->name('dash.index2') ;


    Route::get('profile' , function(){
        return view('dashboard.pages.auth.profile') ;
    })->name('tech.profile') ;


    Route::resource('course' , CourseController::class) ;
    Route::resource('lesson' , LessonController::class) ;

}) ;




?>
