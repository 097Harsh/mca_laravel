<?php

use App\Http\Controllers\test1controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\democontroller;
use App\Http\Controllers\testcontroller;

Route::get('/',[testcontroller::class,'hello'])->name('demo');
Route::get('/hello',[test1controller::class,'hello'])->name('hello');

Route::post('/submit_date',[test1controller::class,'form_date'])->name('submit');
Route::get('/fetch_record',[test1controller::class,'showUsers'])->name('record');
//delete
Route::get('/delete/{id}',[test1controller::class,'delete_record'])->name('delete');
//edit record
Route::get('/edit_record/{id}',[test1controller::class,'edit_record'])->name('edit');
Route::post('/update',[test1controller::class,'update_record'])->name('update');