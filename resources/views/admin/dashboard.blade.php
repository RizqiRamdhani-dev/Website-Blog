@extends('admin.layout')

@section('content')

    <!-- Main Content -->
    <div class="main-content flex-1 flex flex-col" id="mainContent">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm border-b border-gray-100 z-20">
            <div class="flex items-center justify-between p-6">
                <div class="flex items-center gap-4">
                    <h2 class="text-2xl font-display font-bold text-gray-900">Dashboard</h2>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 p-6 overflow-hidden">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Total Artikel</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalArticles }}</p>
                            <p class="text-sm text-green-600 mt-1">
                                <i class="fas fa-newspaper mr-1"></i>
                                Jumlah Artikel Saat Ini
                            </p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Total Users</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalUsers }}</p>
                            <p class="text-sm text-green-600 mt-1">
                                <i class="fas fa-users mr-1"></i>
                                Jumlah User Terdaftar
                            </p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-green-400 to-blue-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Artikel Published</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $publishedArticles }}</p>
                            <p class="text-sm text-blue-600 mt-1">
                                <i class="fas fa-check-circle mr-1"></i>
                                Artikel Aktif
                            </p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-green-400 to-emerald-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Komentar Baru</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $pendingComments }}</p>
                            <p class="text-sm text-orange-600 mt-1">
                                <i class="fas fa-comments mr-1"></i>
                                Menunggu Approval
                            </p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-orange-400 to-red-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-comments text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts and Tables -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Recent Articles -->
                <div class="chart-container">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Artikel Terbaru</h3>
                        <a href="{{ route('admin.articles.index') }}"
                            class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="space-y-4">
                        @forelse($recentArticles as $article)
                            <div
                                class="items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center text-white font-semibold text-sm">
                                        {{ substr($article->user->name, 0, 2) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-900 truncate">{{ $article->title }}</p>
                                        <p class="text-sm text-gray-500">
                                            {{ $article->user->name }} • {{ $article->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                                <span
                                    class="badge badge-{{ $article->status == 'published' ? 'success' : ($article->status == 'draft' ? 'warning' : 'info') }}">
                                    {{ ucfirst($article->status) }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-4 text-gray-500">
                                <i class="fas fa-newspaper text-2xl mb-2"></i>
                                <p>Belum ada artikel</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Users -->
                <div class="chart-container">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">User Terbaru</h3>
                        <a href="{{ route('admin.users.index') }}"
                            class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="space-y-4">
                        @forelse($recentUsers as $user)
                            <div
                                class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="flex items-center gap-3">
                                    @if($user->profile_image && $user->profile_image != 'images/default.png')
                                        <img src="{{ asset('storage/' . $user->profile_image) }}" alt="{{ $user->name }}"
                                            class="w-10 h-10 rounded-full object-cover">
                                    @else
                                        <div
                                            class="w-10 h-10 bg-gradient-to-br from-blue-400 to-cyan-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                            {{ substr($user->name, 0, 2) }}
                                        </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-900 truncate">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-500 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <span class="badge badge-{{ $user->role == 'admin' ? 'danger' : 'info' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-4 text-gray-500">
                                <i class="fas fa-users text-2xl mb-2"></i>
                                <p>Belum ada user</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Additional Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Categories Stats -->
                <div class="chart-container">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Kategori</h3>
                        <span class="text-2xl font-bold text-blue-600">{{ $totalCategories }}</span>
                    </div>
                    <p class="text-sm text-gray-600">Total kategori artikel</p>
                </div>

                <!-- Comments Stats -->
                <div class="chart-container">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Komentar</h3>
                        <span class="text-2xl font-bold text-green-600">{{ $totalComments }}</span>
                    </div>
                    <p class="text-sm text-gray-600">Total komentar</p>
                </div>

                <!-- Likes Stats -->
                <div class="chart-container">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Likes</h3>
                        <span class="text-2xl font-bold text-red-600">{{ $totalLikes }}</span>
                    </div>
                    <p class="text-sm text-gray-600">Total likes artikel & komentar</p>
                </div>
            </div>
        </main>
    </div>

    <style>
        .stat-card {
            @apply bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow;
        }

        .chart-container {
            @apply bg-white rounded-xl shadow-sm border border-gray-100 p-6;
        }

        .badge {
            @apply px-3 py-1 rounded-full text-xs font-medium;
        }

        .badge-success {
            @apply bg-green-100 text-green-800;
        }

        .badge-warning {
            @apply bg-yellow-100 text-yellow-800;
        }

        .badge-info {
            @apply bg-blue-100 text-blue-800;
        }

        .badge-danger {
            @apply bg-red-100 text-red-800;
        }
    </style>

@endsection