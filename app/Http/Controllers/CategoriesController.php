<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil kategori dengan count artikel (semua status)
        $categories = Category::withCount(['articles'])->latest()->get();

        // Total artikel di database (semua status)
        $totalArticles = Article::count();

        // Artikel published
        $publishedArticles = Article::where('status', 'published')->count();

        // Artikel draft
        $draftArticles = Article::where('status', 'draft')->count();

        return view('admin.categories.index', compact(
            'categories',
            'totalArticles',
            'publishedArticles',
            'draftArticles'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Tambahkan statistik untuk create page juga jika perlu
        $totalArticles = Article::count();
        $publishedArticles = Article::where('status', 'published')->count();

        return view('admin.categories.create', compact(
            'totalArticles',
            'publishedArticles'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'slug' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Handle image upload
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('categories', 'public');
                $validated['image'] = $imagePath;
            }

            // Create category
            Category::create($validated);

            return redirect()->route('admin.categories.index')
                ->with('success', 'Kategori berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $category = Category::with(['articles' => function ($query) {
            $query->with('user')->latest();
        }])->findOrFail($id);

        // Statistik untuk category detail
        $categoryArticlesCount = $category->articles()->count();
        $publishedArticlesCount = $category->articles()->where('status', 'published')->count();
        $draftArticlesCount = $category->articles()->where('status', 'draft')->count();

        return view('admin.categories.show', compact(
            'category',
            'categoryArticlesCount',
            'publishedArticlesCount',
            'draftArticlesCount'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        // Tambahkan statistik untuk edit page
        $totalArticles = Article::count();
        $categoryArticlesCount = $category->articles()->count();

        return view('admin.categories.edit', compact(
            'category',
            'totalArticles',
            'categoryArticlesCount'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id . ',id_category',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $id . ',id_category',
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($category->image) {
                    Storage::disk('public')->delete($category->image);
                }

                $imagePath = $request->file('image')->store('categories', 'public');
                $validated['image'] = $imagePath;
            }

            // Update category
            $category->update($validated);

            return redirect()->route('admin.categories.index')
                ->with('success', 'Kategori berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);

            // Cek apakah kategori memiliki artikel
            $articleCount = $category->articles()->count();
            if ($articleCount > 0) {
                return redirect()->back()
                    ->with('error', 'Tidak dapat menghapus kategori yang masih memiliki artikel!');
            }

            // Delete image if exists
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }

            $category->delete();

            return redirect()->route('admin.categories.index')
                ->with('success', 'Kategori berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Generate slug from name (AJAX)
     */
    public function generateSlug(Request $request)
    {
        $slug = Str::slug($request->name);
        return response()->json(['slug' => $slug]);
    }

    /**
     * For create article page (get categories)
     */
    public function createArticle()
    {
        $categories = Category::all();
        return view('creates.article', compact('categories'));
    }

    /**
     * Get category statistics (API)
     */
    public function getStatistics()
    {
        $totalCategories = Category::count();
        $totalArticles = Article::count();
        $categoriesWithArticles = Category::withCount('articles')->get();

        return response()->json([
            'total_categories' => $totalCategories,
            'total_articles' => $totalArticles,
            'categories' => $categoriesWithArticles
        ]);
    }
}