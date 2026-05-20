<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalArticles' => Article::count(),
            'totalUsers' => User::count(),
            'publishedArticles' => Article::where('status', 'published')->count(),
            'pendingComments' => Comment::where('status', 'pending')->count(),
            'totalCategories' => Category::count(),
            'totalComments' => Comment::count(),
            'totalLikes' => Like::count(),
        ];

        $recentArticles = Article::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', array_merge($stats, [
            'recentArticles' => $recentArticles,
            'recentUsers' => $recentUsers,
        ]));
    }
}