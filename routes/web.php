<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get("/slider",function(){
    return ["name"=> "Salomon", "last"=>"Omid"];
});
Route::get("/user/{id}",function($id){
    return "User => $id";
});
Route::any("/test",function(){
    return "Any";
});

Route::redirect("/old","/new");
