<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;

// HOME
Route::get('/', [WebController::class, 'home'])->name('home');

// KATALOG
Route::get('/katalog', [WebController::class, 'katalog'])->name('katalog');


