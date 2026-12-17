<?php

use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\StageController;
use Illuminate\Support\Facades\Route;

// 設計書 2.3 のルーティング
Route::get('/', [StageController::class, 'index'])->name('home');
Route::get('/stages/{stage:code}', [StageController::class, 'show'])->name('stages.show');
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');
Route::get('/menu', [MenuController::class, 'suggest'])->name('menu.suggest');
Route::post('/recipes/{recipe}/favorite', [FavoriteController::class, 'store'])->name('favorites.store');
Route::delete('/recipes/{recipe}/favorite', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
