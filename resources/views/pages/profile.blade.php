<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profil Pengguna - Jejak Kata</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Fonts & Custom Style -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .font-display {
            font-family: 'Playfair Display', serif;
        }

        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-hover {
            transition: all .3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .nav-link {
            position: relative;
            transition: .3s;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: width .3s;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .profile-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 200px;
            border-radius: 0 0 20px 20px;
        }

        .profile-pic {
            width: 150px;
            height: 150px;
            border: 5px solid white;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .tab-button {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .tab-button.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .tab-button:not(.active):hover {
            background: #f8fafc;
        }

        .article-card {
            transition: all 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
        }

        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            background: #e9d8fd;
            color: #6b46c1;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .badge-published {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-draft {
            background: #fef3c7;
            color: #92400e;
        }

        .progress-bar {
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 4px;
            transition: width 0.5s ease;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f7fafc;
            color: #4a5568;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-3px);
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>

<body class="bg-gray-50">

    <!-- Navbar -->
    @include('layouts.navbar')

    <!-- Profile Header -->
    <div class="profile-bg"></div>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 pb-12">
        <!-- Profile Info Section -->
        <section class="bg-white rounded-2xl shadow-sm p-6 mb-8">
            <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                <!-- Profile Picture -->
                <div class="relative -mt-24 md:-mt-28">
                    @if(Auth::user()->profile_image && Auth::user()->profile_image != 'images/default.png')
                        <img src="{{ asset('storage/'. Auth::user()->profile_image) }}" 
                             alt="{{ auth()->user()->name }}" 
                             class="profile-pic rounded-full object-cover">
                    @else
                        <div class="profile-pic rounded-full bg-gradient-to-br from-purple-400 to-indigo-500 flex items-center justify-center text-white text-4xl font-bold">
                            {{ substr(auth()->user()->name, 0, 2) }}
                        </div>
                    @endif
                    <div class="absolute bottom-2 right-2 w-6 h-6 bg-green-500 rounded-full border-2 border-white"></div>
                </div>

                <!-- Profile Details -->
                <div class="flex-1">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                        <div>
                            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">{{ auth()->user()->name }}</h1>
                            <p class="text-gray-600 mt-1">{{ auth()->user()->email }}</p>
                        </div>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <span class="badge bg-red-100 text-red-800">
                                    <i class="fas fa-crown mr-2"></i>
                                    Administrator
                                </span>
                            @else
                                <span class="badge bg-blue-100 text-blue-800">
                                    <i class="fas fa-user mr-2"></i>
                                    Penulis
                                </span>
                            @endif
                        @endauth
                    </div>

                    <p class="text-gray-700 mb-4">
                        {{ auth()->user()->bio ?? 'Penulis di Jejak Kata. Berbagi cerita dan inspirasi melalui tulisan.' }}
                    </p>

                    <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                        <div class="flex items-center gap-1">
                            <i class="far fa-calendar"></i>
                            <span>Bergabung {{ auth()->user()->created_at->format('F Y') }}</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i class="fas fa-newspaper"></i>
                            <span>{{ $userArticles->count() }} Artikel</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i class="fas fa-heart"></i>
                            <span>{{ $totalLikes }} Suka Diterima</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Stats Cards -->
                <div class="space-y-4">
                    <div class="stats-card text-center">
                        <p class="text-3xl font-bold text-gray-900">{{ $userArticles->count() }}</p>
                        <p class="text-gray-600">Total Artikel</p>
                    </div>
                    <div class="stats-card text-center">
                        <p class="text-3xl font-bold text-gray-900">{{ $publishedArticles }}</p>
                        <p class="text-gray-600">Artikel Published</p>
                    </div>
                    <div class="stats-card text-center">
                        <p class="text-3xl font-bold text-gray-900">{{ $draftArticles }}</p>
                        <p class="text-gray-600">Artikel Draft</p>
                    </div>
                </div>

                <!-- User Stats -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-chart-bar text-purple-600"></i>
                        Statistik
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Likes</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalLikes }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Komentar</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalComments }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Artikel Populer</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $mostLikedArticle ? $mostLikedArticle->likes_count : 0 }}</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
                    <div class="space-y-3">
                        <a href="{{ route('create-article') }}" 
                           class="w-full bg-purple-600 text-white px-4 py-3 rounded-lg font-medium hover:bg-purple-700 transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-plus"></i>
                            Tulis Artikel Baru
                        </a>
                        <a href="{{ route('profile.edit') }}" 
                           class="w-full border border-gray-300 text-gray-700 px-4 py-3 rounded-lg font-medium hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-edit"></i>
                            Edit Profil
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3">
                <!-- Tab Navigation -->
                <div class="bg-white rounded-2xl shadow-sm p-4 mb-6">
                    <div class="flex flex-wrap gap-2">
                        <div class="tab-button active" data-tab="articles">
                            <i class="fas fa-newspaper mr-2"></i>
                            Artikel Saya
                        </div>
                    </div>
                </div>

                <!-- Articles Tab -->
                <div id="articles" class="tab-content active">
                    @if($userArticles->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($userArticles as $article)
                                <div class="article-card bg-white rounded-2xl shadow-sm overflow-hidden">
                                    @if($article->thumbnail)
                                        <img src="{{ asset('storage/' . $article->thumbnail) }}" 
                                             alt="{{ $article->title }}" 
                                             class="h-40 w-full object-cover">
                                    @else
                                        <div class="h-40 bg-gradient-to-br from-purple-400 to-indigo-500 flex items-center justify-center text-white">
                                            <i class="fas fa-newspaper text-3xl"></i>
                                        </div>
                                    @endif
                                    <div class="p-5">
                                        @if($article->category)
                                            <span class="badge mb-3">{{ $article->category->name }}</span>
                                        @endif
                                        <span class="badge {{ $article->status == 'published' ? 'badge-published' : 'badge-draft' }} mb-2 ml-2">
                                            {{ ucfirst($article->status) }}
                                        </span>

                                        <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">
                                            <a href="{{ route('article.show', $article->id_article) }}" class="hover:text-purple-600">
                                                {{ $article->title }}
                                            </a>
                                        </h3>
                                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                            {{ Str::limit(strip_tags($article->content), 120) }}
                                        </p>
                                        <div class="flex justify-between items-center text-sm text-gray-500">
                                            <div class="flex items-center gap-4">
                                                <span class="flex items-center gap-1">
                                                    <i class="far fa-heart"></i>
                                                    {{ $article->likes_count ?? 0 }}
                                                </span>
                                                <span class="flex items-center gap-1">
                                                    <i class="far fa-comment"></i>
                                                    {{ $article->comments_count ?? 0 }}
                                                </span>
                                            </div>
                                            <span>{{ $article->created_at->diffForHumans() }}</span>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="flex gap-2 mt-4 pt-4 border-t border-gray-100">
                                            <a href="{{ route('article.show', $article->id_article) }}" 
                                               class="flex-1 text-center bg-gray-100 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                                                Lihat
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Load More -->
                        <div class="text-center mt-8">
                            <a href="{{ route('create-article') }}" 
                               class="border-purple-600 border-2 text-purple-600 px-8 py-3 rounded-full font-semibold hover:bg-purple-600 hover:text-white transition-colors inline-block">
                                Tulis Artikel Baru
                            </a>
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="bg-white rounded-2xl shadow-sm p-8 text-center">
                            <i class="fas fa-edit text-4xl text-gray-300 mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Artikel</h3>
                            <p class="text-gray-500 mb-6">Mulai menulis artikel pertama Anda dan bagikan cerita Anda.</p>
                            <a href="{{ route('create-article') }}" 
                               class="inline-block bg-purple-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-purple-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                Tulis Artikel Baru
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Stats Tab -->
                <div id="stats" class="tab-content hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="stats-card">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Aktivitas</h3>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Total Artikel</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $userArticles->count() }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Total Likes Diterima</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $totalLikes }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Total Komentar Diterima</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $totalComments }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="stats-card">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Artikel</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">Published</span>
                                    <span class="font-semibold text-green-600">{{ $publishedArticles }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">Draft</span>
                                    <span class="font-semibold text-yellow-600">{{ $draftArticles }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">Scheduled</span>
                                    <span class="font-semibold text-blue-600">{{ $scheduledArticles }}</span>
                                </div>
                            </div>
                        </div>

                        @if($mostLikedArticle)
                            <div class="stats-card md:col-span-2">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Artikel Terpopuler</h3>
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                    @if($mostLikedArticle->thumbnail)
                                        <img src="{{ asset('storage/' . $mostLikedArticle->thumbnail) }}" 
                                             alt="{{ $mostLikedArticle->title }}" 
                                             class="w-16 h-16 rounded-lg object-cover">
                                    @else
                                        <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center text-white">
                                            <i class="fas fa-newspaper"></i>
                                        </div>
                                    @endif
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900 line-clamp-1">{{ $mostLikedArticle->title }}</h4>
                                        <p class="text-sm text-gray-600">{{ $mostLikedArticle->likes_count }} likes • {{ $mostLikedArticle->comments_count }} komentar</p>
                                    </div>
                                    <a href="{{ route('article.show', $mostLikedArticle->id_article) }}" 
                                       class="text-purple-600 hover:text-purple-700 font-medium">
                                        Lihat →
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Script -->
    <script>
        // Mobile menu toggle
        const mobileBtn = document.getElementById("mobileBtn");
        const mobileMenu = document.getElementById("mobileMenu");
        
        if (mobileBtn && mobileMenu) {
            mobileBtn.onclick = () => mobileMenu.classList.toggle("hidden");
        }

        // Tab functionality
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and contents
                document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

                // Add active class to clicked button
                button.classList.add('active');

                // Show corresponding content
                const tabId = button.dataset.tab;
                document.getElementById(tabId).classList.add('active');
            });
        });
    </script>

</body>
</html>