<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

Route::get('/welcome', function () {
    $name = "Gomathi";
    return view('welcome', compact('name'));
});

Route::get('/user', [UserController::class, 'index']);

Route::get('/tasks', function () {
    $tasks = DB::table('tasks')->get();
    return $tasks;
});

Route::get('/log-example', function () {

    Log::info('Laravel application started');
    return 'Log created successfully';
});

// view() loads the Blade file.
// compact('name') passes the PHP variable to the view.
// {{ $name }} displays the variable.