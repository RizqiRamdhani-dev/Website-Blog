<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
        }

        $request->validate([
            'article_id' => 'required|exists:articles,id_article',
            'content' => 'required|string|min:3|max:1000',
            'parent_id' => 'nullable|exists:comments,id_comment'
        ]);

        // Cek apakah artikel exists
        $article = Article::find($request->article_id);
        if (!$article) {
            return response()->json(['success' => false, 'message' => 'Artikel tidak ditemukan'], 404);
        }

        Comment::create([
            'article_id' => $request->article_id,
            'user_id' => Auth::id(),
            'content' => $request->input('content'),
            'parent_id' => $request->parent_id,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil dikirim dan menunggu persetujuan admin'
        ]);
    }
}