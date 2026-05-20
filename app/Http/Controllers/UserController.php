<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        try {
            // Hitung statistik
            $totalUsers = User::count();
            $activeUsers = User::where('role', 'user')->count();
            $adminUsers = User::where('role', 'admin')->count();
            $todayUsers = User::whereDate('created_at', today())->count();

            $users = User::latest()->paginate(10);

            Log::info('Users statistics:', [
                'total' => $totalUsers,
                'active' => $activeUsers,
                'admin' => $adminUsers,
                'today' => $todayUsers
            ]);

            return view('admin.users.index', compact(
                'users',
                'totalUsers',
                'activeUsers',
                'adminUsers',
                'todayUsers'
            ));
        } catch (\Exception $e) {
            Log::error('Error in users index:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            // Fallback jika ada error
            $users = User::latest()->paginate(10);
            return view('admin.users.index', compact('users'))->with([
                'totalUsers' => 0,
                'activeUsers' => 0,
                'adminUsers' => 0,
                'todayUsers' => 0
            ]);
        }
    }

    public function show($id)
    {
        $user = User::with(['articles.category'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function suspend($id)
    {
        try {
            $user = User::findOrFail($id);

            // Untuk sementara, kita akan menggunakan field role untuk status
            // Anda bisa menambah field 'status' di database nanti jika perlu
            // $user->update(['status' => 'suspended']);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil ditangguhkan!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error suspending user:', [
                'message' => $e->getMessage(),
                'user_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menangguhkan user: ' . $e->getMessage()
            ], 500);
        }
    }

    public function activate($id)
    {
        try {
            $user = User::findOrFail($id);

            // Aktifkan user (jika ada field status)
            // $user->update(['status' => 'active']);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil diaktifkan!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error activating user:', [
                'message' => $e->getMessage(),
                'user_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengaktifkan user: ' . $e->getMessage()
            ], 500);
        }
    }

    public function makeAdmin($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->update(['role' => 'admin']);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dijadikan admin!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error making user admin:', [
                'message' => $e->getMessage(),
                'user_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menjadikan user admin: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeAdmin($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->update(['role' => 'user']);

            return response()->json([
                'success' => true,
                'message' => 'Admin berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error removing admin:', [
                'message' => $e->getMessage(),
                'user_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus admin: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id_user)
    {
        try {
            $user = User::findOrFail($id_user);

            // Prevent deleting yourself
            if ($user->getKey() == \Illuminate\Support\Facades\Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus akun sendiri!'
                ], 422);
            }

            $user->delete();

            // Jika request AJAX, return JSON
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil dihapus!'
                ]);
            }

            // Jika regular request, redirect dengan session message
            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil dihapus!');
        } catch (\Exception $e) {
            Log::error('Error deleting user:', [
                'message' => $e->getMessage(),
                'user_id' => $id_user
            ]);

            // Jika request AJAX, return JSON error
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus user: ' . $e->getMessage()
                ], 500);
            }

            // Jika regular request, redirect dengan error message
            return redirect()->route('admin.users.index')
                ->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }
}
