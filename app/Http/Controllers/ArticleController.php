<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(){
        $articles = [
            ["id"=>1, "title"=>"first Article", "caption"=>"Caption One", "category"=>"learn", "is_new"=>true],
            ["id"=>2, "title"=>"second Article", "caption"=>"Caption Two", "category"=>"programming", "is_new"=>false],
            ["id"=>3, "title"=>"third Article", "caption"=>"Caption Three", "category"=>"hardware", "is_new"=>false],
            ["id"=>4, "title"=>"fourth Article", "caption"=>"Caption Four", "category"=>"bot", "is_new"=>true],
        ];
        return view("home",compact("articles"));
    }
    public function show($id){

        $articles = [
            1 => ["id"=>1, "title"=>"first Article", "caption"=>"Caption One", "category"=>"learn", "is_new"=>true],
            2 => ["id"=>2, "title"=>"second Article", "caption"=>"Caption Two", "category"=>"programming", "is_new"=>false],
            3 => ["id"=>3, "title"=>"third Article", "caption"=>"Caption Three", "category"=>"hardware", "is_new"=>false],
            4 => ["id"=>4, "title"=>"fourth Article", "caption"=>"Caption Four", "category"=>"bot", "is_new"=>true],
        ];
        return view("article",["article"=>$articles[$id]]);
    }
}
