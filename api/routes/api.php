<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InquiryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->prefix('v1')->group(function(){
    Route::post('/login',[AuthController::class,'login']);
    
});


Route::middleware('auth:sanctum')->prefix('v1')->group(function(){

    //Authentication
    Route::post('/register',[AuthController::class,'register']);
    Route::post('/logout',[AuthController::class,'logout']);

    //Inquiries
    Route::post('/inquiries',[InquiryController::class,'send']);
    Route::put('/inquiries/{id}',[InquiryController::class,'update']);
    Route::delete('/inquiries/{id}',[InquiryController::class,'delete']);
    Route::get('/inquiries/{id}',[InquiryController::class,'show']);

    //Appointments
    Route::post('/appointments',[AppointmentController::class,'send']);
    Route::put('/appointments/{id}',[AppointmentController::class,'update']);
    Route::delete('/appointments/{id}',[AppointmentController::class,'delete']);
    Route::get('/appointments/{id}',[AppointmentController::class,'show']);

    //Schedules
    Route::post('/schedules',[AppointmentController::class,'send']);
    Route::put('/schedules/{id}',[AppointmentController::class,'update']);
    Route::delete('/schedules/{id}',[AppointmentController::class,'delete']);
    Route::get('/schedules/{id}',[AppointmentController::class,'show']);

});
