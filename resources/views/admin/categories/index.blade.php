@extends('admin.layout')

@section('content')
    <div class="main-content flex-1 flex flex-col" id="mainContent">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm border-b border-gray-100 z-20">
            <div class="flex items-center justify-between p-6">
                <div class="flex items-center gap-4">
                    <h2 class="text-2xl font-display font-bold text-gray-900">Manajemen Kategori</h2>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 p-6 overflow-auto">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Header with Add Button -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Daftar Kategori</h1>
                    <p class="text-gray-600">Kelola kategori artikel yang tersedia di platform</p>
                </div>
                <a href="{{ route('admin.categories.create') }}"
                    class="flex items-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-lg font-medium hover:bg-purple-700 transition-colors">
                    <i class="fas fa-plus"></i>
                    Tambah Kategori
                </a>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Total Kategori</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $categories->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-tags text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Kategori Aktif</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $categories->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Total Artikel</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalArticles ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-newspaper text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Kategori Baru</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">
                                {{ $categories->where('created_at', '>=', now()->subDays(7))->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-plus-circle text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Categories Grid -->
            <div class="chart-container">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Semua Kategori</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($categories as $category)
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 hover:border-purple-300 transition-colors">
                            <div class="flex items-center justify-between mb-4">
                                @if($category->image)
                                    <div class="relative">
                                        <img src="{{ Storage::disk('public')->exists($category->image) ? Storage::url($category->image) : '/images/placeholder.jpg' }}"
                                            alt="{{ $category->name }}"
                                            class="w-12 h-12 rounded-lg object-cover border-2 border-gray-200"
                                            onerror="this.src='/images/placeholder.jpg'">
                                        <div
                                            class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 rounded-full border-2 border-white">
                                        </div>
                                    </div>
                                @else
                                    <div
                                        class="w-12 h-12 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-folder text-white"></i>
                                    </div>
                                @endif
                                <div class="flex gap-2">
                                    <form action="{{ route('admin.categories.destroy', $category->id_category) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">{{ $category->name }}</h4>
                            <p class="text-sm text-gray-600 mb-4">{{ $category->description ?? 'Tidak ada deskripsi' }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">{{ $category->slug }}</span>
                                <span
                                    class="inline-flex px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                    Aktif
                                </span>
                            </div>
                            @if($category->image)
                                <div class="mt-3 text-xs text-gray-500 truncate">
                                    <i class="fas fa-image mr-1"></i>
                                    {{ basename($category->image) }}
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <!-- Add New Category Card -->
                    <a href="{{ route('admin.categories.create') }}"
                        class="border-2 border-dashed border-gray-300 rounded-xl p-6 hover:border-purple-400 hover:bg-purple-50 transition-colors group cursor-pointer flex items-center justify-center">
                        <div class="text-center">
                            <div
                                class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-100 transition-colors">
                                <i class="fas fa-plus text-gray-400 group-hover:text-purple-600"></i>
                            </div>
                            <p class="text-gray-600 group-hover:text-purple-600 font-medium">Tambah Kategori Baru</p>
                        </div>
                    </a>
                </div>
            </div>
        </main>
    </div>

    <style>
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid #f1f5f9;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .chart-container {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
        }
    </style>

    <script>
        // Debug function to check image paths
        document.addEventListener('DOMContentLoaded', function () {
            const images = document.querySelectorAll('img');
            images.forEach(img => {
                img.addEventListener('error', function () {
                    console.log('Image failed to load:', this.src);
                    this.src = '/images/placeholder.jpg';
                });

                img.addEventListener('load', function () {
                    console.log('Image loaded successfully:', this.src);
                });
            });
        });
    </script>
@endsection