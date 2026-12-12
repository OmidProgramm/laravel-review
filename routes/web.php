<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/home",function(){
    return view("home");
});

Route::get("/user",function(){
    return "User Page";
})->name("user");

Route::get("/user/{id}/{name}",function($id,$name){
    return "<h3>ID => $id</h3> <br><h3>Name => $name</h3>";
})->name("user.id"); 
Route::any("/test",function(){
    return "Any";
});

Route::prefix("/admin")->name("admin.")->group(function(){
    Route::get("/dash",function(){
        return "Admin Dashboard";
    })->name("dash");
    Route::get("/setting",function(){
        return "Admin Setting";
    })->name("setting");
    Route::get("/users",function(){
        return "Admin Users";
    })->name("users");
    Route::get("/products",function(){
        return "Admin Products";
    })->name("products");
});


Route::redirect("/old","/");
