<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use App\Models\Category;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Jika admin, redirect ke dashboard admin
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Stats untuk hero section
        $stats = [
            'totalUsers' => User::count(),
            'totalArticles' => Article::where('status', 'published')->count(),
            'totalLikes' => Like::count(),
            'totalComments' => Comment::count(),
        ];

        // Artikel terbaru (published saja)
        $articles = Article::with(['user', 'category'])
            ->withCount(['likes', 'comments'])
            ->where('status', 'published')
            ->latest()
            ->take(6)
            ->get();

        // Artikel trending (berdasarkan likes)
        $trendingArticles = Article::with(['user'])
            ->withCount(['likes', 'comments'])
            ->where('status', 'published')
            ->orderBy('likes_count', 'desc')
            ->take(5)
            ->get();

        // Kategori populer - PERBAIKAN DI SINI
        $popularCategories = Category::withCount(['articles' => function ($query) {
            $query->where('status', 'published');
        }])
            ->having('articles_count', '>', 0) // Hanya kategori dengan artikel
            ->orderBy('articles_count', 'desc')
            ->take(8)
            ->get();

        // Alternatif jika masih error:
        // $popularCategories = Category::all()->take(8); // Sementara tanpa count

        // Artikel terbaru untuk preview
        $latestArticle = Article::with('user')
            ->where('status', 'published')
            ->latest()
            ->first();

        return view('home', array_merge($stats, [
            'articles' => $articles,
            'trendingArticles' => $trendingArticles,
            'popularCategories' => $popularCategories,
            'latestArticle' => $latestArticle,
        ]));
    }
}
