<?php

use App\Http\Controllers\test1controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\democontroller;
use App\Http\Controllers\testcontroller;

Route::get('/',[testcontroller::class,'hello'])->name('demo');
Route::get('/hello',[test1controller::class,'hello'])->name('hello');

Route::post('/submit_date',[test1controller::class,'form_date'])->name('submit');
