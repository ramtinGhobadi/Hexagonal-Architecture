<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Ad;

class HomeController extends Controller
{
    public function index()
    {
         $posts = Post::where('status','published')->with('user')->latest()->paginate(12);
         $categories = Category::all();
         $tags = Tag::limit(10)->get();
         $ads = Ad::where('status','active')->get();
        return view('index', compact('posts','categories','tags','ads'));
    }

    public function sample(){
        
    }
}
