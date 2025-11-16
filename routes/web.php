<?php

use App\Http\Controllers\ActorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ActorController::class, 'index'])->name('actors.index');
Route::get('/create', [ActorController::class, 'create'])->name('actors.create');
Route::post('/submit', [ActorController::class, 'store'])->name('actors.store');
