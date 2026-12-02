<?php

use App\Http\Controllers\NameController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NameController::class, 'index'])->name('index');
Route::get('/nevek/{name}', [NameController::class, 'show'])->name('show');
