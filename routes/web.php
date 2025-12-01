<?php

use App\Http\Controllers\EduController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\StudentAuthController;
use App\Models\Course;
use Illuminate\Support\Facades\Route;



Route::get('/', [EduController::class , 'index'])->name('edu.index') ;
Route::get('inst' , [EduController::class , 'show_teachers'])->name('edu.inst') ;
Route::get('contact' , [EduController::class , 'show_contact'])->name('edu.contact') ;
Route::post('ms_store' , [EduController::class , 'store_contact']);






Route::get('login' , [StudentAuthController::class , 'show_form'])->name('student.login.form') ;
Route::post('check' , [StudentAuthController::class , 'check'])->name('student.login.check') ;
Route::get('logout' , [StudentAuthController::class , 'logout'])->name('student.logout') ;





Route::get('checkout/{id}' , [PayPalController::class , 'checkout'])->name('payment.checkout') ;
Route::get('create' , [PayPalController::class , 'createPayMent'])->name('payment.create') ;
Route::get('approve' , [PayPalController::class , 'successPayMent'])->name('paypal.success') ;
Route::get('cancel' , [PayPalController::class , 'cancel'])->name('paypal.cancel') ;

