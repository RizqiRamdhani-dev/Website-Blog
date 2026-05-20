<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Eksplor Artikel - Jejak Kata</title>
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

        .filter-btn {
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
            background: white;
            position: relative;
            overflow: hidden;
        }

        .filter-btn:hover {
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .filter-btn.active::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .filter-btn.active:hover::before {
            left: 100%;
        }

        .article-card {
            transition: all 0.3s ease;
            border-radius: 20px;
            overflow: hidden;
            background: white;
            border: 1px solid #f1f5f9;
        }

        .article-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border-color: #e2e8f0;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            background: linear-gradient(135deg, #e9d8fd 0%, #d6bcfa 100%);
            color: #6b46c1;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            border: 1px solid #d6bcfa;
        }

        .author-avatar {
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
            color: white;
        }

        .load-more-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 36px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .load-more-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }

        .load-more-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .search-box {
            position: relative;
            transition: all 0.3s ease;
            background: white;
            border: 2px solid #f1f5f9;
            border-radius: 16px;
        }

        .search-box:focus-within {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .sticky-sidebar {
            position: sticky;
            top: 100px;
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        .category-card {
            transition: all 0.3s ease;
            border-radius: 16px;
            overflow: hidden;
            background: white;
            border: 1px solid #f1f5f9;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .btn-loading {
            position: relative;
            color: transparent !important;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-right-color: transparent;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .section-title {
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50%;
            height: 3px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }

        .floating-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }

        .floating-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        .newsletter-input {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .newsletter-input:focus {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-purple-50 min-h-screen">

    <!-- Navbar -->
    @include('layouts.navbar')

    <!-- Header Section -->
    <section
        class="pt-28 pb-16 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-white to-purple-50 relative overflow-hidden">
        <!-- Background decoration -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden opacity-10">
            <div class="absolute -top-24 -left-24 w-72 h-72 bg-purple-400 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 -right-32 w-96 h-96 bg-blue-400 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/3 w-80 h-80 bg-indigo-400 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-12">
                <h1 class="text-5xl md:text-6xl font-display font-bold text-gray-900 mb-6">
                    Jelajahi <span class="gradient-text">Dunia Kata</span>
                </h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Temukan inspirasi, pengetahuan, dan cerita menarik dari komunitas penulis terbaik kami
                </p>
            </div>

            <!-- Search and Filter -->
            <div class="max-w-5xl mx-auto">
                <!-- Search Bar -->
                <div class="relative mb-8">
                    <div class="search-box p-1 flex items-center shadow-lg">
                        <div class="flex-1 flex items-center pl-6">
                            <i class="fas fa-search text-gray-400 text-lg mr-4"></i>
                            <input type="text" placeholder="Cari artikel, penulis, atau topik menarik..."
                                class="bg-transparent border-none focus:outline-none w-full text-gray-700 placeholder-gray-500 text-lg py-4"
                                id="searchInput">
                        </div>
                        <button id="searchBtn"
                            class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-8 py-4 rounded-xl font-semibold hover:from-purple-700 hover:to-blue-700 transition-all duration-300 transform hover:scale-105 ml-2 mr-1">
                            <i class="fas fa-search mr-2"></i>
                            Cari
                        </button>
                    </div>
                </div>

                <!-- Category Filter Tabs -->
                <div class="mb-12">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-display font-bold text-gray-900 section-title">
                            Kategori
                        </h2>
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $categories->count() }} kategori
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-3 justify-start" id="categoryFilters">
                        <button class="filter-btn active flex items-center gap-2" data-category="all">
                            <i class="fas fa-layer-group"></i>
                            Semua Kategori
                        </button>
                        @foreach($categories as $category)
                            <button class="filter-btn flex items-center gap-2"
                                data-category="{{ Str::slug($category->name) }}">
                                <i class="fas fa-tag text-sm"></i>
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 -mt-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Articles Grid -->
            <div class="lg:col-span-3">
                <!-- Articles Section -->
                <section class="mb-12">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-3xl font-display font-bold text-gray-900 section-title">
                            Artikel Terkini
                        </h2>
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <i class="fas fa-newspaper"></i>
                            <span id="articlesCount">{{ $totalArticles }} artikel ditemukan</span>
                        </div>
                    </div>

                    <!-- Articles will be loaded here -->
                    <div id="articlesContainer">
                        @include('components.articles-grid', ['articles' => $articles])
                    </div>
                </section>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <div class="sticky-sidebar space-y-6">
                    <!-- Popular Writers -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-crown text-yellow-500"></i>
                            Penulis Terpopuler
                        </h3>
                        <div class="space-y-4">
                            @foreach($popularWriters as $index => $writer)
                                <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                                    <div class="flex-shrink-0 relative">
                                        @if($writer->profile_image && $writer->profile_image !== 'images/default.png')
                                            <div class="w-12 h-12 bg-cover bg-center rounded-full border-2 border-white shadow-md"
                                                style="background-image: url('{{ asset('storage/' . $writer->profile_image) }}')">
                                            </div>
                                        @else
                                            <div
                                                class="author-avatar bg-gradient-to-br from-purple-400 to-indigo-500 w-12 h-12 text-sm shadow-md">
                                                {{ substr($writer->name, 0, 2) }}
                                            </div>
                                        @endif
                                        @if($index < 3)
                                            <div
                                                class="absolute -top-1 -right-1 w-5 h-5 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                                {{ $index + 1 }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-gray-900 truncate">{{ $writer->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $writer->articles_count }} artikel</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- <!-- Newsletter -->
                    <div class="floating-card p-6 text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mb-4">
                                <i class="fas fa-paper-plane text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Tetap Terupdate</h3>
                            <p class="text-purple-100 text-sm mb-4 leading-relaxed">
                                Dapatkan artikel terbaru dan terbaik langsung di inbox email Anda
                            </p>
                            <div class="space-y-3">
                                <input type="email" placeholder="Alamat email Anda"
                                    class="w-full px-4 py-3 rounded-xl newsletter-input text-white placeholder-purple-200 focus:outline-none focus:ring-2 focus:ring-white/50">
                                <button
                                    class="w-full bg-white text-purple-600 py-3 rounded-xl font-bold hover:bg-gray-100 transition-all duration-300 transform hover:scale-105">
                                    Berlangganan Sekarang
                                </button>
                            </div>
                        </div>
                    </div> --}}

                    <!-- Quick Stats -->
                    <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl p-6 text-white">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <i class="fas fa-chart-bar text-blue-400"></i>
                            Statistik Platform
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-300">Total Artikel</span>
                                <span class="font-bold text-white">{{ $totalArticles ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-300">Penulis Aktif</span>
                                <span class="font-bold text-white">{{ $popularWriters->count() }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-300">Kategori</span>
                                <span class="font-bold text-white">{{ $categories->count() }}</span>
                            </div>
                        </div>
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
        document.getElementById("mobileBtn").onclick = () =>
            document.getElementById("mobileMenu").classList.toggle("hidden");

        // State variables
        let currentPage = 1;
        let currentCategory = 'all';
        let currentSearch = '';
        let isLoading = false;
        let searchTimeout;

        // Filter functionality
        const filterBtns = document.querySelectorAll('.filter-btn');

        function updateFilters(category) {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));

            // Add active class to clicked button
            const activeBtn = document.querySelector(`[data-category="${category}"]`);
            if (activeBtn) activeBtn.classList.add('active');

            currentCategory = category;
            currentPage = 1;
            loadArticles();
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                updateFilters(btn.dataset.category);
            });
        });

        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const searchBtn = document.getElementById('searchBtn');

        function performSearch() {
            currentSearch = searchInput.value.trim();
            currentPage = 1;
            loadArticles();
        }

        // Event listeners for search
        searchBtn.addEventListener('click', performSearch);

        // Search on Enter key
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                performSearch();
            }
        });

        // Real-time search dengan debounce
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                currentSearch = e.target.value.trim();
                currentPage = 1;
                loadArticles();
            }, 500);
        });

        // Load articles via AJAX
        async function loadArticles() {
            if (isLoading) return;

            isLoading = true;

            try {
                // Show loading indicator
                if (currentPage === 1) {
                    document.getElementById('articlesContainer').innerHTML = `
                    <div class="text-center py-16">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-blue-400 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-spinner fa-spin text-white text-2xl"></i>
                        </div>
                        <p class="text-gray-600 text-lg">Memuat artikel...</p>
                    </div>
                `;
                }

                // Build URL parameters
                const params = new URLSearchParams({
                    page: currentPage,
                    category: currentCategory === 'all' ? '' : currentCategory,
                    q: currentSearch
                });

                // Make API request
                const response = await fetch(`/explore/search?${params}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    if (currentPage === 1) {
                        document.getElementById('articlesContainer').innerHTML = data.html;
                    } else {
                        // Append content untuk subsequent pages
                        const articlesContainer = document.getElementById('articlesContainer');
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = data.html;

                        const newGrid = tempDiv.querySelector('.grid');
                        const newLoadMore = tempDiv.querySelector('#loadMoreBtn');

                        if (newGrid) {
                            const existingGrid = articlesContainer.querySelector('.grid');
                            if (existingGrid) {
                                existingGrid.innerHTML += newGrid.innerHTML;
                            }
                        }

                        // Update load more button
                        const existingLoadMore = articlesContainer.querySelector('#loadMoreBtn');
                        if (existingLoadMore) {
                            if (newLoadMore) {
                                existingLoadMore.outerHTML = newLoadMore.outerHTML;
                            } else {
                                existingLoadMore.remove();
                            }
                        } else if (newLoadMore) {
                            articlesContainer.appendChild(newLoadMore);
                        }
                    }

                    // Update articles count - PERBAIKAN: Gunakan data.articles.total
                    const articlesCount = document.getElementById('articlesCount');
                    if (articlesCount && data.articles) {
                        articlesCount.textContent = `${data.articles.total} artikel ditemukan`;
                    }

                    // Re-attach event listener to new load more button
                    const loadMoreBtn = document.getElementById('loadMoreBtn');
                    if (loadMoreBtn) {
                        loadMoreBtn.addEventListener('click', loadMore);
                    }

                    // Update URL
                    updateURL();
                }

            } catch (error) {
                console.error('Error loading articles:', error);
                showMessage('Terjadi kesalahan saat memuat artikel', 'error');

                if (currentPage === 1) {
                    document.getElementById('articlesContainer').innerHTML = `
                    <div class="text-center py-16">
                        <div class="w-16 h-16 bg-gradient-to-r from-red-400 to-pink-400 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-exclamation-triangle text-white text-2xl"></i>
                        </div>
                        <p class="text-gray-900 font-semibold text-lg">Gagal memuat artikel</p>
                        <p class="text-gray-600 mt-2 mb-4">Silakan coba lagi</p>
                        <button onclick="loadArticles()" class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-purple-700 hover:to-blue-700 transition-all">
                            Coba Lagi
                        </button>
                    </div>
                `;
                }
            } finally {
                isLoading = false;
            }
        }

        // Load more functionality
        async function loadMore() {
            if (isLoading) return;

            const loadMoreBtn = document.getElementById('loadMoreBtn');
            if (loadMoreBtn) {
                loadMoreBtn.disabled = true;
                loadMoreBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memuat...';
            }

            currentPage++;
            await loadArticles();

            const newLoadMoreBtn = document.getElementById('loadMoreBtn');
            if (newLoadMoreBtn) {
                newLoadMoreBtn.disabled = false;
                newLoadMoreBtn.innerHTML = '<i class="fas fa-sync-alt mr-2"></i>Muat Lebih Banyak';
            }
        }

        // Update URL without page reload
        function updateURL() {
            const params = new URLSearchParams();

            if (currentSearch) params.set('q', currentSearch);
            if (currentCategory !== 'all') params.set('category', currentCategory);
            if (currentPage > 1) params.set('page', currentPage);

            const newURL = `${window.location.pathname}?${params.toString()}`;
            window.history.pushState({ path: newURL }, '', newURL);
        }

        // Handle browser back/forward buttons
        window.addEventListener('popstate', (event) => {
            if (event.state && event.state.path) {
                window.location.href = event.state.path;
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function () {
            const initialLoadMoreBtn = document.getElementById('loadMoreBtn');
            if (initialLoadMoreBtn) {
                initialLoadMoreBtn.addEventListener('click', loadMore);
            }

            const urlParams = new URLSearchParams(window.location.search);
            const searchParam = urlParams.get('q');
            const categoryParam = urlParams.get('category');
            const pageParam = urlParams.get('page');

            if (searchParam) {
                searchInput.value = searchParam;
                currentSearch = searchParam;
            }

            if (categoryParam && categoryParam !== 'all') {
                const categoryBtn = document.querySelector(`[data-category="${categoryParam}"]`);
                if (categoryBtn) {
                    categoryBtn.click();
                } else {
                    currentCategory = categoryParam;
                }
            }

            if (pageParam) {
                currentPage = parseInt(pageParam);
            }

            if (searchParam || categoryParam || pageParam) {
                loadArticles();
            }
        });

        // Function to show message
        function showMessage(message, type) {
            let messageContainer = document.getElementById('messageContainer');
            if (!messageContainer) {
                messageContainer = document.createElement('div');
                messageContainer.id = 'messageContainer';
                messageContainer.className = 'fixed top-6 right-6 z-50 space-y-2';
                document.body.appendChild(messageContainer);
            }

            const bgColor = type === 'success' ? 'bg-gradient-to-r from-green-500 to-emerald-500' : 'bg-gradient-to-r from-red-500 to-pink-500';
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

            const messageElement = document.createElement('div');
            messageElement.className = `${bgColor} text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 animate-fade-in transform transition-all duration-300`;
            messageElement.innerHTML = `
                <i class="fas ${icon} text-lg"></i>
                <span class="font-medium">${message}</span>
            `;

            messageContainer.appendChild(messageElement);

            setTimeout(() => {
                messageElement.style.opacity = '0';
                messageElement.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    messageElement.remove();
                }, 300);
            }, 5000);
        }

    </script>

</body>

</html>