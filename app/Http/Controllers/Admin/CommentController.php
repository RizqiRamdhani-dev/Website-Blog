<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CommentController extends Controller
{
    public function index()
    {
        try {
            // Hitung statistik komentar
            $totalComments = Comment::count();
            $pendingComments = Comment::where('status', 'pending')->count();
            $approvedComments = Comment::where('status', 'approved')->count();
            $rejectedComments = Comment::where('status', 'rejected')->count();

            // Ambil komentar dengan pagination
            $comments = Comment::with(['article', 'user', 'replies'])
                ->latest()
                ->paginate(15);

            return view('admin.comments.index', compact(
                'comments',
                'totalComments',
                'pendingComments',
                'approvedComments',
                'rejectedComments'
            ));
        } catch (\Exception $e) {
            Log::error('Error in comments index:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            // Fallback jika ada error
            $comments = Comment::with(['article', 'user'])->latest()->paginate(15);
            return view('admin.comments.index', compact('comments'))->with([
                'totalComments' => 0,
                'pendingComments' => 0,
                'approvedComments' => 0,
                'rejectedComments' => 0
            ]);
        }
    }

    public function changeStatus(Request $request, $id)
    {
        try {
            $comment = Comment::findOrFail($id);

            $request->validate([
                'status' => 'required|in:pending,approved,rejected'
            ]);

            $comment->update(['status' => $request->status]);

            return response()->json([
                'success' => true,
                'message' => 'Status komentar berhasil diubah!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error changing comment status:', [
                'message' => $e->getMessage(),
                'comment_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status komentar: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $comment = Comment::findOrFail($id);

            // Hapus juga replies jika ada
            $comment->replies()->delete();
            $comment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Komentar berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting comment:', [
                'message' => $e->getMessage(),
                'comment_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus komentar: ' . $e->getMessage()
            ], 500);
        }
    }
}