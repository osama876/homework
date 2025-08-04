<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Tempcontroller;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [Tempcontroller::class,'home'])->name('home');
Route::get('/profile', [Tempcontroller::class,'profile'])->name('profile');
Route::get('/setting', [Tempcontroller::class,'setting'])->name('setting');
Route::get('/invoice', [Tempcontroller::class,'invoice'])->name('invoice');
Route::get('/blank', [Tempcontroller::class,'blank'])->name('blank');
Route::get('/signin', [Tempcontroller::class,'signin'])->name('signin');
Route::get('/signup',[Tempcontroller::class,'signup'])->name('signup');
Route::get('/alert',[Tempcontroller::class,'alert'])->name('alert');
Route::get('/grid',[Tempcontroller::class,'grid'])->name('grid');
Route::get('/card',[Tempcontroller::class,'card'])->name('card');
Route::get('/typo',[Tempcontroller::class,'typo'])->name('typo');
Route::get('/button',[Tempcontroller::class,'button'])->name('button');
Route::get('/general',[Tempcontroller::class,'general'])->name('general');
Route::get('/icon',[Tempcontroller::class,'icon'])->name('icon');
Route::get('/form',[Tempcontroller::class,'form'])->name('form');
Route::get('/chart',[Tempcontroller::class,'chart'])->name('chart');
Route::get('/maps',[Tempcontroller::class,'maps'])->name('maps');
