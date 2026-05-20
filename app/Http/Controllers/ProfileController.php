<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Like;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        // Artikel user
        $userArticles = Article::with(['category'])
            ->withCount(['likes', 'comments'])
            ->where('user_id', $user->id_user)
            ->latest()
            ->get();

        // Statistik artikel
        $publishedArticles = $userArticles->where('status', 'published')->count();
        $draftArticles = $userArticles->where('status', 'draft')->count();
        $scheduledArticles = $userArticles->where('status', 'scheduled')->count();

        // Total likes dari semua artikel user
        $totalLikes = Like::whereHas('likeable', function ($query) use ($user) {
            $query->where('user_id', $user->id_user);
        })->count();

        // Total komentar di artikel user
        $totalComments = Comment::whereHas('article', function ($query) use ($user) {
            $query->where('user_id', $user->id_user);
        })->count();

        // Artikel dengan likes terbanyak
        $mostLikedArticle = Article::withCount(['likes', 'comments'])
            ->where('user_id', $user->id_user)
            ->where('status', 'published')
            ->orderBy('likes_count', 'desc')
            ->first();

        return view('pages.profile', compact(
            'userArticles',
            'publishedArticles',
            'draftArticles',
            'scheduledArticles',
            'totalLikes',
            'totalComments',
            'mostLikedArticle'
        ));
    }

    public function edit()
    {
        return view('pages.edit-profile');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id_user . ',id_user',
            'bio' => 'nullable|string|max:500',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'bio' => $request->bio,
        ];

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($user->profile_image && $user->profile_image != 'images/default.png') {
                Storage::delete('public/' . $user->profile_image);
            }

        // Store new image
            $imagePath = $request->file('profile_image')->store('profile-images', 'public');
            $data['profile_image'] = $imagePath;
        }

        // Use a query update by primary key since the model instance doesn't expose an update method
        User::where('id_user', $user->id_user)->update($data);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui!');
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();

        // Optional: Delete user's profile image
        if ($user->profile_image && $user->profile_image != 'images/default.png') {
            Storage::delete('public/' . $user->profile_image);
        }

        // Logout user
        Auth::logout();

        // Delete user (use query delete because model instance may not support delete)
        User::where('id_user', $user->id_user)->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Akun Anda berhasil dihapus.');
    }
}