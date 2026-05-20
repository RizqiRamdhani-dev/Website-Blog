<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggleArticleLike($id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
        }

        $article = Article::findOrFail($id);

        $existingLike = Like::where([
            'likeable_id' => $article->id_article,
            'likeable_type' => Article::class,
            'user_id' => Auth::id()
        ])->first();

        if ($existingLike) {
            $existingLike->delete();
            $liked = false;
        } else {
            Like::create([
                'likeable_id' => $article->id_article,
                'likeable_type' => Article::class,
                'user_id' => Auth::id()
            ]);
            $liked = true;
        }

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $article->likes()->count()
        ]);
    }

    public function toggleCommentLike($id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
        }

        $comment = Comment::findOrFail($id);

        $existingLike = Like::where([
            'likeable_id' => $comment->id_comment,
            'likeable_type' => Comment::class,
            'user_id' => Auth::id()
        ])->first();

        if ($existingLike) {
            $existingLike->delete();
            $liked = false;
        } else {
            Like::create([
                'likeable_id' => $comment->id_comment,
                'likeable_type' => Comment::class,
                'user_id' => Auth::id()
            ]);
            $liked = true;
        }

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $comment->likes()->count()
        ]);
    }
}