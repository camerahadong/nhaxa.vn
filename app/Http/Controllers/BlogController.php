<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\TopicalGroup;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::published()->latest('published_at');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $posts = $query->paginate(12);
        $categories = Post::published()->select('category')->distinct()->pluck('category');
        $featuredPosts = Post::published()->latest('published_at')->take(3)->get();

        return view('blog.index', compact('posts', 'categories', 'featuredPosts'));
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)->published()->firstOrFail();

        $relatedPosts = Post::published()
            ->where('category', $post->category)
            ->where('id', '!=', $post->id)
            ->latest()
            ->take(3)
            ->get();

        if ($relatedPosts->count() < 3) {
            $relatedPosts = Post::published()
                ->where('id', '!=', $post->id)
                ->latest()
                ->take(3)
                ->get();
        }

        return view('blog.show', compact('post', 'relatedPosts'));
    }

    public function topic($slug)
    {
        $group = TopicalGroup::where('slug', $slug)->firstOrFail();

        $pillar = Post::published()
            ->where('role', 'pillar')
            ->where('focus_keyword', $group->keyword)
            ->first();

        $supporting = Post::published()
            ->where('role', 'supporting')
            ->where('pillar_keyword', $group->keyword)
            ->latest('published_at')
            ->get();

        return view('blog.topic', compact('group', 'pillar', 'supporting'));
    }
}
