<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
        return "From Test";
    }
}
