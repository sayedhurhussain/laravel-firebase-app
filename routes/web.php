<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::resource('users', 'App\Http\Controllers\UserController');

Route::get('/', function () {
    return redirect()->route('users.index');
});

