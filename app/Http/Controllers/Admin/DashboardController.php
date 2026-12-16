<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Message;
use App\Models\Post;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalPosts' => Post::count(),
            'publishedPosts' => Post::where('status', 'published')->count(),
            'totalCategories' => Category::count(),
            'totalComments' => Comment::count(),
            'totalMessages' => Message::count(),
            'latestPosts' => Post::with(['category', 'user'])->latest()->take(5)->get(),
        ]);
    }
}
