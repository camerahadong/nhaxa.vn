<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Post;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $newUsersThisMonth = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $totalPosts = Post::count();
        $publishedPosts = Post::where('status', 'published')->count();
        $totalContacts = Contact::count();
        $unreadContacts = Contact::unread()->count();

        return view('admin.dashboard', compact('totalUsers', 'newUsersThisMonth', 'totalPosts', 'publishedPosts', 'totalContacts', 'unreadContacts'));
    }
}
