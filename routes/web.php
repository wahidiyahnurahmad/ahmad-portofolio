<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EducationHistoryController;

Route::get('/photo', function () {
    return view('photo');
});
Route::get('/education', [EducationHistoryController::class, 'index']);