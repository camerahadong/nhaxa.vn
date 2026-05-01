<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()->featured()->orderBy('sort_order')->take(4)->get();
        $posts = Post::where('status', 'published')->latest('published_at')->take(6)->get();

        return view('welcome', compact('featuredProducts', 'posts'));
    }
}
