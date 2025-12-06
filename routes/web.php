<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/contact',[
    SiteController::class,
    'contact'
])->name('contact.store');
