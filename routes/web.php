<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get("/",function(){
    view("welcome");
});

Route::get("/admin",[AdminController::class,"index"])->name("panel.index");
Route::get("/admin/article/create",[ArticleController::class,"create"])->name("article.create");
Route::post("/admin/article/store",[ArticleController::class,"store"])->name("article.store");
Route::get("/admin/article/store",[ArticleController::class,"test"])->name("article.test");