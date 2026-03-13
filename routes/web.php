<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharsController;

Route::get('/', function () {
    return redirect()->route('characters.index');
});

Route::resource('characters', CharsController::class);