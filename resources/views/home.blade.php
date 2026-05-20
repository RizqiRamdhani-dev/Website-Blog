<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jejak Kata - Komunitas Penulis</title>
    <script src="https://cdn.tailwindcss.com"></script>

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

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .float-animation {
            animation: float 6s ease-in-out infinite;
        }

        .like-btn:hover {
            transform: scale(1.1);
        }

        .like-active {
            color: #ef4444;
            fill: #ef4444;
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

    <!-- Hero Section -->
    <section class="min-h-screen pt-24 pb-16 px-4 sm:px-6 lg:px-20 hero-gradient text-white">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <!-- Text -->
            <div>
                <h2 class="text-4xl sm:text-5xl md:text-6xl font-display font-bold mb-6 leading-tight">
                    Bagikan Ceritamu, Inspirasi Dunia
                </h2>

                <p class="text-lg sm:text-xl mb-8 text-purple-100">
                    Platform komunitas penulis untuk berbagi ide, pengalaman, dan inspirasi.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a @auth href="{{ route('create-article') }}" @else href="{{ route('login') }}" @endauth
                        class="bg-white text-purple-600 px-6 sm:px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition-all duration-300 shadow-lg flex items-center justify-center gap-2 text-center">
                        Mulai Menulis
                    </a>
                    <a href="{{ route('explore') }}"
                        class="border-2 border-white text-white px-6 sm:px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-purple-600 transition-all duration-300 text-center">
                        Baca Artikel
                    </a>
                </div>

                <div class="flex gap-6 sm:gap-8 mt-8 flex-wrap">
                    <div class="text-center sm:text-left">
                        <p class="text-2xl sm:text-3xl font-bold">{{ $totalUsers }}</p>
                        <p class="text-purple-100 text-sm">Penulis Aktif</p>
                    </div>
                    <div class="text-center sm:text-left">
                        <p class="text-2xl sm:text-3xl font-bold">{{ $totalArticles }}</p>
                        <p class="text-purple-100 text-sm">Artikel</p>
                    </div>
                    <div class="text-center sm:text-left">
                        <p class="text-2xl sm:text-3xl font-bold">{{ $totalLikes + $totalComments }}</p>
                        <p class="text-purple-100 text-sm">Interaksi</p>
                    </div>
                </div>
            </div>

            <!-- Floating Preview -->
            <div class="hidden md:block float-animation">
                <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-6 sm:p-8 border border-white/20">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-10 h-10 sm:w-12 sm:h-12 bg-white/30 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                            {{ isset($latestArticle->user) ? substr($latestArticle->user->name, 0, 2) : 'JK' }}
                        </div>
                        <div class="flex-1 space-y-2">
                            <div class="h-3 bg-white/30 rounded w-1/2"></div>
                            <div class="h-2 bg-white/20 rounded w-1/3"></div>
                        </div>
                    </div>
                    <div class="space-y-3">
                        @if(isset($latestArticle))
                            <div class="h-4 bg-white/30 rounded w-3/4"></div>
                            <div class="h-4 bg-white/30 rounded w-full"></div>
                            <div class="h-4 bg-white/30 rounded w-5/6"></div>
                        @else
                            <div class="h-4 bg-white/30 rounded w-3/4"></div>
                            <div class="h-4 bg-white/30 rounded w-full"></div>
                            <div class="h-4 bg-white/30 rounded w-2/3"></div>
                        @endif
                        <div class="h-32 bg-white/20 rounded-2xl mt-6"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tab Filter -->
    <section class="py-6 bg-white border-b px-4 sm:px-6 lg:px-20">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex-1">
                    <h1 class="text-2xl text-black font-semibold">Artikel Terbaru</h1>
                    <p class="text-black/70 text-sm mt-1">Kumpulan tulisan yang dibuat oleh para pengguna Jejak Kata.
                        Temukan
                        cerita, wawasan, dan ide baru yang dibagikan setiap hari.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Feed -->
    <section class="py-12 px-4 sm:px-6 lg:px-20 bg-gray-50">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                @forelse($articles as $article)
                    <article class="card-hover bg-white rounded-2xl overflow-hidden shadow-md p-6">
                        <div class="flex items-center gap-3 mb-4">
                            @if($article->user->profile_image && $article->user->profile_image != 'images/default.png')
                                <img src="{{ asset('storage/' . $article->user->profile_image) }}"
                                    alt="{{ $article->user->name }}"
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover">
                            @else
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                    {{ substr($article->user->name, 0, 2) }}
                                </div>
                            @endif
                            <div>
                                <p class="font-semibold text-gray-900">{{ $article->user->name }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ $article->created_at->diffForHumans() }} •
                                    {{ ceil(str_word_count(strip_tags($article->content)) / 200) }} min baca
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4">
                            <div class="flex-1">
                                @if($article->category)
                                    <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-xs font-medium">
                                        {{ $article->category->name }}
                                    </span>
                                @endif
                                <a href="{{ route('article.show', $article->id_article) }}"
                                    class="block text-xl sm:text-2xl font-display font-bold my-3 hover:text-purple-600 cursor-pointer line-clamp-2">
                                    {{ $article->title }}
                                </a>
                                <p class="text-gray-600 line-clamp-3">
                                    {{ Str::limit(strip_tags($article->content), 150) }}
                                </p>
                            </div>
                            @if($article->thumbnail)
                                <div class="sm:w-32 sm:h-32 w-full h-48">
                                    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}"
                                        class="w-full h-full object-cover rounded-xl">
                                </div>
                            @else
                                <div
                                    class="sm:w-32 sm:h-32 w-full h-48 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-xl flex items-center justify-center text-white text-sm text-center p-2">
                                    Thumbnail Tidak Tersedia
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t mt-4">
                            <!-- Like -->
                            <a href="{{ route('article.show', $article->id_article) }}#likes"
                                class="flex items-center gap-2 text-gray-600 hover:text-red-500 transition-colors">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 0 0 0 6.364L12 20.364l7.682-7.682a4.5 4.5 0 0 0-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 0 0-6.364 0z" />
                                </svg>
                                <span class="text-sm sm:text-base">{{ $article->likes_count ?? 0 }}</span>
                            </a>

                            <!-- Comments -->
                            <a href="{{ route('article.show', $article->id_article) }}#comments"
                                class="flex items-center gap-2 text-gray-600 hover:text-purple-600 transition-colors">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 8h10M7 12h4m1 8l-4-4H5V4h14v12h-3l-4 4z" />
                                </svg>
                                <span class="text-sm sm:text-base">{{ $article->comments_count ?? 0 }}</span>
                            </a>

                            <!-- Read More -->
                            <a href="{{ route('article.show', $article->id_article) }}"
                                class="text-purple-600 hover:text-purple-700 font-medium text-sm sm:text-base">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="bg-white rounded-2xl shadow-md p-8 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Artikel</h3>
                        <p class="text-gray-600 mb-4">Jadilah yang pertama membagikan cerita dan inspirasi!</p>
                        <a href="{{ route('create-article') }}"
                            class="bg-purple-600 text-white px-6 py-2 rounded-full font-semibold hover:bg-purple-700 transition-colors inline-block">
                            Mulai Menulis
                        </a>
                    </div>
                @endforelse

                <!-- Load More -->
                @if($articles->count() > 0)
                    <div class="text-center pt-6">
                        <a href="{{ route('explore') }}"
                            class="border-purple-600 border-2 text-purple-600 px-8 py-3 rounded-full font-semibold hover:bg-purple-600 hover:text-white transition-colors inline-block">
                            Lihat Semua Artikel
                        </a>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <aside class="space-y-6">
                <!-- Trending Articles -->
                <div class="bg-white p-6 rounded-2xl shadow">
                    <h4 class="text-xl font-bold mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292z" />
                        </svg>
                        Trending Hari Ini
                    </h4>

                    <div class="space-y-3">
                        @forelse($trendingArticles as $trending)
                            <a href="{{ route('article.show', $trending->id_article) }}"
                                class="block p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                                <p class="font-medium text-gray-900 group-hover:text-purple-600 line-clamp-2">
                                    {{ $trending->title }}
                                </p>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $trending->likes_count }} likes • {{ $trending->comments_count }} komentar
                                </p>
                            </a>
                        @empty
                            <p class="text-gray-500 text-sm">Belum ada artikel trending</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <!-- ============ SCRIPT ========== -->
    <script>
        // Mobile menu toggle
        const mobileBtn = document.getElementById("mobileBtn");
        const mobileMenu = document.getElementById("mobileMenu");

        if (mobileBtn && mobileMenu) {
            mobileBtn.onclick = () => mobileMenu.classList.toggle("hidden");
        }

        // Like button toggle effect
        document.querySelectorAll(".like-btn").forEach(btn => {
            btn.onclick = function (e) {
                e.preventDefault();
                this.classList.toggle("like-active");

                // Update like count (simulasi)
                const likeCount = this.querySelector('span');
                if (this.classList.contains('like-active')) {
                    likeCount.textContent = parseInt(likeCount.textContent) + 1;
                } else {
                    likeCount.textContent = parseInt(likeCount.textContent) - 1;
                }
            };
        });
    </script>

    <!-- Footer -->
    @include('layouts.footer')

</body>

</html>