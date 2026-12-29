<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Override;

class ArticleController extends Controller
{
   
   
    public function create(){
        return view("panel.articles.create");
    }
    public function store(Request $request){
        $request->validate([
            "title" => "required|string|min:3|max:15",
            "category" => "required|string|min:3",
            "caption" => "required|string|min:3",
        ]);
        Article::create([
            "title" => $request->input("title"),
            "category" => $request->input("category"),
            "caption" => $request->input("caption"),
            "is_new" => $request->boolean("is_new"),
        ]);
        return redirect()->route("article.create")->with("articleCreated","Article created successfuuly");
        
    }
   
}
