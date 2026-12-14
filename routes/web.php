<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get("/",[ArticleController::class,"index"])->name("home");
Route::get("/article/{id}",[ArticleController::class,"show"])->name("article.show");
