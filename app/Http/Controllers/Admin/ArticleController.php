<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArticleController extends Controller
{
    public function create(){
        return view("panel.articles.create");
    }
    public function store(Request $request){
        $request->validate([
            "title" => "string | required | min:3 | max:15"
        ]);
        
    }
    public function test(){
      /*   DB::insert("INSERT INTO articles (
            title, category, caption, is_new) 
            VALUES (?,?,?,?)",
            ['Title 1', 'Caption 1', 'Description 1',true]
        ); */
        /* DB::table("articles")->insert([
            'title' => 'Title 2', 
            'category' => 'Caption 2', 
            'caption' =>'Description 2', 
            'is_new' => false
        ]);  */
        /* Article::create(
            [
            'title' => 'Title 3', 
            'category' => 'Caption 3', 
            'caption' =>'Description 3', 
            'is_new' => false
        ]); */
        
        /* $articles = DB::table('articles')->get(); */
        $articles = Article::latest()->get();
        return view("test",compact("articles"));

    }
}
