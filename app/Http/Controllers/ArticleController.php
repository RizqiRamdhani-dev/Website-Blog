<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // PASTIKAN INI ADA
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ArticleController extends Controller
{
    public function create()
    {
        $categories = Category::all();

        Log::info('User accessing create article form:', [
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->name ?? 'Unknown'
        ]);

        return view('creates.article', compact('categories'));
    }

    public function store(Request $request)
    {
        Log::info('=== USER ARTICLE STORE PROCESS START ===');
        Log::info('User ID:', ['user_id' => Auth::id()]);
        Log::info('Request Data:', $request->except(['content']));

        try {
            // Validasi data
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
                'category_id' => 'required|exists:categories,id_category',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
                'status' => 'required|in:draft,published,scheduled'
            ]);

            Log::info('Validation passed');

            // Handle thumbnail upload
            $thumbnailPath = null;
            if ($request->hasFile('thumbnail')) {
                $thumbnailPath = $request->file('thumbnail')->store('articles/thumbnails', 'public');
                Log::info('Thumbnail stored:', ['path' => $thumbnailPath]);
            }

            // Create article
            $articleData = [
                'title' => $validated['title'],
                'content' => $validated['content'],
                'category_id' => $validated['category_id'],
                'thumbnail' => $thumbnailPath,
                'status' => $validated['status'],
                'user_id' => Auth::id()
            ];

            Log::info('Creating article with data:', $articleData);

            $article = Article::create($articleData);

            Log::info('Article created successfully:', [
                'id_article' => $article->id_article,
                'title' => $article->title
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Artikel berhasil disimpan!',
                'article_id' => $article->id_article,
                'redirect_url' => route('home')
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed:', $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan validasi',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Article creation failed:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan artikel: ' . $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        try {
            // Hitung statistik
            $totalArticles = Article::count();
            $publishedArticles = Article::where('status', 'published')->count();
            $draftArticles = Article::where('status', 'draft')->count();
            $scheduledArticles = Article::where('status', 'scheduled')->count();

            $categories = Category::withCount('articles')->get();

            // Gunakan pagination instead of get()
            $articles = Article::with(['category', 'user'])
                ->latest()
                ->paginate(10);

            Log::info('Articles statistics:', [
                'total' => $totalArticles,
                'published' => $publishedArticles,
                'draft' => $draftArticles,
                'scheduled' => $scheduledArticles
            ]);

            return view('admin.articles.index', compact(
                'articles',
                'totalArticles',
                'publishedArticles',
                'draftArticles',
                'scheduledArticles'
            ));
        } catch (\Exception $e) {
            Log::error('Error in articles index:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            // Fallback jika ada error
            $articles = Article::with(['category', 'user'])->latest()->paginate(10);
            return view('admin.articles.index', compact('articles'))->with([
                'totalArticles' => 0,
                'publishedArticles' => 0,
                'draftArticles' => 0,
                'scheduledArticles' => 0
            ]);
        }
    }

    public function changeStatus(Request $request, $id)
    {
        try {
            $article = Article::findOrFail($id);

            $request->validate([
                'status' => 'required|in:draft,published,scheduled'
            ]);

            $article->update(['status' => $request->status]);

            return response()->json([
                'success' => true,
                'message' => 'Status artikel berhasil diubah!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error changing article status:', [
                'message' => $e->getMessage(),
                'article_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status artikel: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $article = Article::findOrFail($id);

            // Delete thumbnail if exists
            if ($article->thumbnail) {
                Storage::disk('public')->delete($article->thumbnail);
            }

            $article->delete();

            // Jika request AJAX, return JSON
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Artikel berhasil dihapus!'
                ]);
            }

            // Jika regular request, redirect dengan session message
            return redirect()->route('admin.articles.index')
                ->with('success', 'Artikel berhasil dihapus!');
        } catch (\Exception $e) {
            Log::error('Error deleting article:', [
                'message' => $e->getMessage(),
                'article_id' => $id
            ]);

            // Jika request AJAX, return JSON error
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus artikel: ' . $e->getMessage()
                ], 500);
            }

            // Jika regular request, redirect dengan error message
            return redirect()->route('admin.articles.index')
                ->with('error', 'Gagal menghapus artikel: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $article = Article::with([
            'category',
            'user',
            'comments' => function ($query) {
                $query->whereNull('parent_id')
                    ->where('status', 'approved')
                    ->with(['user', 'likes', 'replies' => function ($q) {
                        $q->where('status', 'approved')
                            ->with(['user', 'likes']);
                    }]);
            },
            'likes'
        ])->findOrFail($id);

        // Calculate read time (assuming 200 words per minute)
        $wordCount = str_word_count(strip_tags($article->content));
        $readTime = max(1, ceil($wordCount / 200));

        // Get related articles (same category, exclude current)
        $relatedArticles = Article::where('category_id', $article->category_id)
            ->where('id_article', '!=', $id)
            ->where('status', 'published')
            ->limit(3)
            ->get();

        // PERBAIKAN: Gunakan fully qualified namespace untuk Auth
        $userLike = false;
        if (Auth::check()) {
            $userLike = $article->likes->contains('user_id', Auth::id());
        }

        // Load comments count and likes count
        $article->loadCount(['comments', 'likes']);

        return view('pages.article-detail', compact(
            'article',
            'readTime',
            'relatedArticles',
            'userLike'
        ));
    }
}
