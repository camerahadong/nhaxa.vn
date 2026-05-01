<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Post;
use App\Models\Artisan;
use App\Models\Testimonial;
use App\Models\Lookbook;
use App\Models\Store;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()->featured()->orderBy('sort_order')->take(5)->get();
        $posts = Post::where('status', 'published')->latest('published_at')->take(6)->get();
        $artisans = Artisan::active()->orderBy('sort_order')->get();
        $testimonials = Testimonial::active()->orderBy('sort_order')->get();
        $lookbooks = Lookbook::active()->orderBy('sort_order')->get();
        $stores = Store::active()->orderBy('sort_order')->get();

        return view('welcome', compact('featuredProducts', 'posts', 'artisans', 'testimonials', 'lookbooks', 'stores'));
    }

    public function village()
    {
        $blogPost = Post::where('slug', 'lang-nghe-lua-to-tam-nha-xa')->published()->first();
        $villageImages = SiteSetting::getMany([
            'village_hero_image', 'village_about_image', 'village_process_image',
            'village_product_image', 'village_auth_image', 'village_health_image',
            'village_tour_image', 'village_shop_image',
        ]);
        return view('pages.village', compact('blogPost', 'villageImages'));
    }
}
