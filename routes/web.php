<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('teams.index');
});

Route::resource('teams', \App\Http\Controllers\TeamController::class);
