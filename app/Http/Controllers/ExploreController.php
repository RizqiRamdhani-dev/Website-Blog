<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ExploreController extends Controller
{
    public function index()
    {
        try {
            // Ambil artikel yang sudah published dengan pagination
            $articles = Article::with(['category', 'user'])
                ->where('status', 'published')
                ->latest('created_at')
                ->paginate(9);

            // Ambil kategori untuk filter
            $categories = Category::all();

            // Ambil penulis populer
            $popularWriters = User::withCount(['articles' => function ($query) {
                $query->where('status', 'published');
            }])
                ->whereHas('articles', function ($query) {
                    $query->where('status', 'published');
                })
                ->orderBy('articles_count', 'desc')
                ->take(5)
                ->get();

            // Hitung total artikel untuk stats
            $totalArticles = Article::where('status', 'published')->count();

            // Hitung jumlah artikel per kategori
            $categoryCounts = Category::withCount(['articles' => function ($query) {
                $query->where('status', 'published');
            }])->get();

            return view('pages.explore', compact(
                'articles',
                'categories',
                'popularWriters',
                'categoryCounts',
                'totalArticles'
            ));
        } catch (\Exception $e) {
            Log::error('Error in explore index:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            // Fallback dengan data kosong
            return view('pages.explore')->with([
                'articles' => collect(),
                'categories' => collect(),
                'popularWriters' => collect(),
                'categoryCounts' => collect(),
                'totalArticles' => 0
            ]);
        }
    }

    public function show($id_article)
    {
        try {
            logger("Looking for article with ID: " . $id_article);

            // Cari artikel tanpa filter status dulu untuk debugging
            $article = Article::with(['category', 'user'])
                ->where('id_article', $id_article)
                ->first();

            if (!$article) {
                logger("Article not found with ID: " . $id_article);
                abort(404, "Artikel dengan ID {$id_article} tidak ditemukan");
            }

            logger("Article found: " . $article->title . " | Status: " . $article->status);

            // Jika status bukan published, tetap tampilkan untuk debugging
            if ($article->status !== 'published') {
                logger("Article not published: " . $article->id_article);
            }

            $relatedArticles = Article::with(['category', 'user'])
                ->where('status', 'published')
                ->where('id_category', $article->id_category)
                ->where('id_article', '!=', $id_article)
                ->latest('created_at')
                ->take(3)
                ->get();

            return view('pages.article-detail', compact('article', 'relatedArticles'));
        } catch (\Exception $e) {
            logger("Error in show method: " . $e->getMessage());
            abort(404, 'Artikel tidak ditemukan');
        }
    }
    public function search(Request $request)
    {
        try {
            $query = Article::with(['category', 'user'])
                ->where('status', 'published');

            // Search term
            if ($request->has('q') && !empty($request->q)) {
                $searchTerm = $request->q;

                $query->where(function ($q) use ($searchTerm) {
                    $q->where('title', 'like', "%{$searchTerm}%")
                        ->orWhere('content', 'like', "%{$searchTerm}%")
                        ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                            $userQuery->where('name', 'like', "%{$searchTerm}%");
                        })
                        ->orWhereHas('category', function ($catQuery) use ($searchTerm) {
                            $catQuery->where('name', 'like', "%{$searchTerm}%");
                        });
                });
            }

            // Category filter
            if ($request->has('category') && !empty($request->category) && $request->category !== 'all') {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('name', 'like', "%{$request->category}%");
                });
            }

            // Sort by latest
            $query->latest('created_at');

            $articles = $query->paginate(9);

            // Jika request AJAX, return JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'articles' => $articles,
                    'html' => view('components.articles-grid', compact('articles'))->render()
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Invalid request'
            ], 400);
        } catch (\Exception $e) {
            Log::error('Error in search:', [
                'message' => $e->getMessage(),
                'request' => $request->all()
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat mencari artikel'
                ], 500);
            }

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan'
            ], 500);
        }
    }
}
