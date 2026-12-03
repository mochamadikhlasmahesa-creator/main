<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mahasiswa_19251981_Controller;

Route::resource('mahasiswa', Mahasiswa_19251981_Controller::class);
Route::get('/', function () {
    return view('welcome');
});


