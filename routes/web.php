<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get("/",function(){
    view("welcome");
});

Route::get("/admin",[AdminController::class,"index"])->name("panel.index");
Route::get("/admin/article/create",[ArticleController::class,"create"])->name("article.create");