<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $article->title }} - Jejak Kata</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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

        .article-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0 60px;
            margin-top: 64px;
        }

        .like-btn {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .like-btn:hover {
            transform: scale(1.1);
        }

        .like-active {
            color: #ef4444 !important;
        }

        .like-active svg {
            fill: #ef4444;
        }

        .comment-card {
            transition: all 0.3s ease;
            border-radius: 12px;
        }

        .comment-card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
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

        .article-content {
            line-height: 1.8;
            font-size: 1.125rem;
        }

        .article-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.875rem;
            font-weight: 700;
            margin: 2rem 0 1rem;
            color: #1f2937;
        }

        .article-content p {
            margin-bottom: 1.5rem;
            color: #4b5563;
        }

        .article-content blockquote {
            border-left: 4px solid #667eea;
            padding-left: 1.5rem;
            margin: 2rem 0;
            font-style: italic;
            color: #6b7280;
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 0 8px 8px 0;
        }

        .article-content img {
            border-radius: 12px;
            margin: 2rem 0;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .floating-action {
            position: sticky;
            top: 100px;
        }

        .action-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 12px;
            cursor: pointer;
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: #e5e7eb;
            z-index: 100;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            width: 0%;
            transition: width 0.3s ease;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            background: #f3f4f6;
            color: #4b5563;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            margin-right: 8px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }

        .tag:hover {
            background: #667eea;
            color: white;
        }

        .reply-form {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .reply-form.active {
            max-height: 500px;
            margin-top: 1rem;
        }

        .article-meta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .comment-like-btn {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .comment-like-btn.liked {
            color: #ef4444;
        }

        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        @media (max-width: 768px) {
            .article-header {
                padding: 60px 0 40px;
                margin-top: 64px;
            }
            
            .article-meta {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navbar -->
    @include('layouts.navbar')

    <!-- Progress Bar -->
    <div class="progress-bar">
        <div class="progress-fill" id="readingProgress"></div>
    </div>

    <!-- Article Header -->
    <header class="article-header">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <span class="badge bg-white/20 text-white border-0">{{ $article->category->name ?? 'No Category' }}</span>
                <h1 class="text-4xl md:text-5xl font-display font-bold mt-4 mb-6 leading-tight">
                    {{ $article->title }}
                </h1>
                <p class="text-xl text-purple-100 max-w-3xl mx-auto mb-8">
                    {{ Str::limit(strip_tags($article->content), 150) }}
                </p>

                <div class="article-meta text-purple-100">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                            <span class="font-bold">{{ substr($article->user->name, 0, 2) }}</span>
                        </div>
                        <div class="text-left">
                            <p class="font-semibold text-white">{{ $article->user->name }}</p>
                            <p class="text-sm">Penulis</p>
                        </div>
                    </div>
                    <div class="h-8 w-px bg-white/30"></div>
                    <div class="text-left">
                        <p class="text-sm">{{ $article->created_at->diffForHumans() }}</p>
                        <p class="text-sm">{{ $readTime }} min baca</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Article Content -->
            <article class="lg:col-span-3">
                <div class="bg-white rounded-2xl shadow-sm p-8 article-content">
                    <!-- Featured Image -->
                    @if($article->thumbnail)
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}"
                            class="w-full h-80 object-cover rounded-2xl mb-8">
                    @else
                        <div
                            class="w-full h-80 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-2xl mb-8 flex items-center justify-center text-white text-2xl font-bold">
                            {{ $article->title }}
                        </div>
                    @endif

                    <!-- Article Content -->
                    {!! $article->content !!}

                    {{-- <!-- Tags -->
                    <div class="border-t border-gray-200 pt-6 mt-8">
                        <div class="flex flex-wrap">
                            <span class="tag">#{{ $article->category->name ?? 'Uncategorized' }}</span>
                            <span class="tag">#Artikel</span>
                            <span class="tag">#Blog</span>
                        </div>
                    </div> --}}
                </div>

                <!-- Action Bar -->
                <div class="bg-white rounded-2xl shadow-sm p-6 mt-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-6">
                            <!-- Like Button -->
<button class="flex items-center gap-2 like-btn {{ isset($userLike) && $userLike ? 'like-active' : '' }}" 
        id="likeBtn" 
        data-article-id="{{ $article->id_article }}">
    <svg class="w-6 h-6" fill="{{ isset($userLike) && $userLike ? '#ef4444' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4.318 6.318a4.5 4.5 0 0 0 0 6.364L12 20.364l7.682-7.682a4.5 4.5 0 0 0-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 0 0-6.364 0z" />
    </svg>
    <span id="likeCount">{{ $article->likes_count ?? 0 }}</span>
</button>

<!-- Comment Button -->
<button class="flex items-center gap-2 text-gray-600 scroll-to-comments">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M7 8h10M7 12h4m1 8l-4-4H5V4h14v12h-3l-4 4z" />
    </svg>
    <span id="commentCount">{{ $article->comments_count ?? 0 }}</span>
</button>

                            <!-- Share Button -->
                            <button class="flex items-center gap-2 text-gray-600" id="shareBtn">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                </svg>
                                <span>Bagikan</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Comments Section -->
                <div class="bg-white rounded-2xl shadow-sm p-8 mt-6" id="commentsSection">
                    <h3 class="text-2xl font-display font-bold mb-6">Komentar (<span id="commentCountDisplay">{{ $article->comments_count }}</span>)</h3>

                    <!-- Comment Form -->
                    @auth
                        <div class="bg-gray-50 rounded-2xl p-6 mb-8">
                            <textarea placeholder="Tulis komentarmu di sini..."
                                class="w-full h-24 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors resize-none" 
                                id="commentText"></textarea>
                            <div class="flex justify-between items-center mt-4">
                                <div class="flex items-center gap-2 text-sm text-gray-500">
                                    <i class="fas fa-info-circle"></i>
                                    <span>Komentarmu akan tampil setelah disetujui</span>
                                </div>
                                <button id="submitComment"
                                    class="bg-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-purple-700 transition-colors">
                                    Kirim Komentar
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 rounded-2xl p-6 mb-8 text-center">
                            <p class="text-gray-600 mb-4">Silakan login untuk memberikan komentar</p>
                            <a href="{{ route('login') }}" 
                               class="bg-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-purple-700 transition-colors">
                                Login
                            </a>
                        </div>
                    @endauth

                    <!-- Comments List -->
                    <div class="space-y-6" id="commentsList">
                        @if($article->comments->count() > 0)
                            @foreach($article->comments as $comment)
                                @include('partials.comment', ['comment' => $comment])
                            @endforeach
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-comments text-4xl mb-4 text-gray-300"></i>
                                <p>Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </article>

            <!-- Sidebar -->
            <aside class="lg:col-span-1 space-y-6">
                <!-- Floating Actions -->
                <div class="floating-action">
                    <div class="flex flex-col items-center">
                        <button class="action-btn like-btn {{ isset($userLike) && $userLike ? 'like-active' : '' }}" 
        id="sidebarLikeBtn"
        data-article-id="{{ $article->id_article }}">
    <svg class="w-6 h-6" fill="{{ isset($userLike) && $userLike ? '#ef4444' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4.318 6.318a4.5 4.5 0 0 0 0 6.364L12 20.364l7.682-7.682a4.5 4.5 0 0 0-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 0 0-6.364 0z" />
    </svg>
</button>
                        <button class="action-btn" id="sidebarShareBtn">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Author Info -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="text-center">
                        <div
                            class="w-20 h-20 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-xl font-bold">
                            {{ substr($article->user->name, 0, 2) }}
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $article->user->name }}</h3>
                        <p class="text-gray-600 text-sm mb-4">Penulis</p>
                        <p class="text-gray-700 text-sm mb-4">
                            Menulis tentang berbagai topik menarik dan berbagi pengalaman melalui tulisan.
                        </p>
                    </div>
                </div>

                <!-- Related Articles -->
                @if($relatedArticles->count() > 0)
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Artikel Terkait</h3>
                        <div class="space-y-4">
                            @foreach($relatedArticles as $related)
                                <div class="flex items-start gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                                    @if($related->thumbnail)
                                        <img src="{{ asset('storage/' . $related->thumbnail) }}" 
                                             alt="{{ $related->title }}"
                                             class="w-16 h-16 object-cover rounded-lg flex-shrink-0">
                                    @else
                                        <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-lg flex-shrink-0 flex items-center justify-center text-white text-xs">
                                            {{ substr($related->title, 0, 2) }}
                                        </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-semibold text-gray-900 text-sm leading-tight mb-1">
                                            <a href="{{ route('article.show', $related->id_article) }}" class="hover:text-purple-600">
                                                {{ Str::limit($related->title, 50) }}
                                            </a>
                                        </h4>
                                        <p class="text-gray-500 text-xs">{{ $related->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Script -->
    <script>
        // CSRF Token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Mobile menu toggle
        document.getElementById("mobileBtn")?.addEventListener('click', () => {
            document.getElementById("mobileMenu").classList.toggle("hidden");
        });

        // Like functionality
        const likeBtns = document.querySelectorAll('.like-btn');
        const likeCount = document.getElementById('likeCount');
        let isLiked = {{ isset($userLike) && $userLike ? 'true' : 'false' }};
        let likes = {{ $article->likes_count ?? 0 }};

        async function toggleLike(articleId) {
            try {
                const response = await fetch('{{ route("article.like", $article->id_article) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ article_id: articleId })
                });

                const data = await response.json();

                if (data.success) {
                    isLiked = data.liked;
                    likes = data.likes_count;

                    // Update UI
                    likeBtns.forEach(btn => {
                        if (isLiked) {
                            btn.classList.add('like-active');
                            btn.querySelector('svg').style.fill = '#ef4444';
                        } else {
                            btn.classList.remove('like-active');
                            btn.querySelector('svg').style.fill = 'none';
                        }
                    });

                    likeCount.textContent = likes;
                }
            } catch (error) {
                console.error('Error toggling like:', error);
                alert('Terjadi kesalahan saat menyukai artikel');
            }
        }

        likeBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const articleId = btn.getAttribute('data-article-id');
                toggleLike(articleId);
            });
        });

        // Comment like functionality
        function setupCommentLikeListeners() {
            document.querySelectorAll('.comment-like-btn').forEach(btn => {
                btn.addEventListener('click', async function() {
                    const commentId = this.getAttribute('data-comment-id');
                    const likeCountEl = this.querySelector('.comment-like-count');
                    
                    try {
                        const response = await fetch(`/comments/${commentId}/like`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.classList.toggle('liked', data.liked);
                            likeCountEl.textContent = data.likes_count;
                        }
                    } catch (error) {
                        console.error('Error toggling comment like:', error);
                    }
                });
            });
        }

        // Bookmark functionality
        const bookmarkBtns = document.querySelectorAll('#bookmarkBtn, #sidebarBookmarkBtn');
        let isBookmarked = false;

        bookmarkBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                isBookmarked = !isBookmarked;

                if (isBookmarked) {
                    bookmarkBtns.forEach(b => {
                        b.querySelector('svg').style.fill = '#667eea';
                        if (b.querySelector('span')) {
                            b.querySelector('span').textContent = 'Tersimpan';
                        }
                    });
                } else {
                    bookmarkBtns.forEach(b => {
                        b.querySelector('svg').style.fill = 'none';
                        if (b.querySelector('span')) {
                            b.querySelector('span').textContent = 'Simpan';
                        }
                    });
                }
            });
        });

        // Share functionality
        const shareBtns = document.querySelectorAll('#shareBtn, #sidebarShareBtn');

        shareBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                if (navigator.share) {
                    navigator.share({
                        title: '{{ $article->title }}',
                        text: '{{ Str::limit(strip_tags($article->content), 100) }}',
                        url: window.location.href,
                    });
                } else {
                    // Fallback for browsers that don't support Web Share API
                    navigator.clipboard.writeText(window.location.href);
                    alert('Link artikel telah disalin ke clipboard!');
                }
            });
        });

        // Scroll to comments
        document.querySelectorAll('.scroll-to-comments').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('commentsSection').scrollIntoView({ 
                    behavior: 'smooth' 
                });
            });
        });

        // Reading progress
        window.addEventListener('scroll', () => {
            const winHeight = window.innerHeight;
            const docHeight = document.documentElement.scrollHeight;
            const scrollTop = window.pageYOffset;
            const scrollPercent = (scrollTop / (docHeight - winHeight)) * 100;
            document.getElementById('readingProgress').style.width = scrollPercent + '%';
        });

        // Comment functionality
        document.getElementById('submitComment')?.addEventListener('click', async function() {
            const commentText = document.getElementById('commentText').value.trim();
            
            if (!commentText) {
                alert('Silakan tulis komentar terlebih dahulu');
                return;
            }

            const submitBtn = this;
            const originalText = submitBtn.textContent;

            // Show loading state
            submitBtn.textContent = 'Mengirim...';
            submitBtn.disabled = true;

            try {
                const response = await fetch('{{ route("comments.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        article_id: {{ $article->id_article }},
                        content: commentText,
                        parent_id: null
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Clear textarea
                    document.getElementById('commentText').value = '';

                    // Update comment count
                    const commentCountDisplay = document.getElementById('commentCountDisplay');
                    const commentCount = document.getElementById('commentCount');
                    const currentCount = parseInt(commentCountDisplay.textContent);
                    commentCountDisplay.textContent = currentCount + 1;
                    commentCount.textContent = currentCount + 1;

                    alert('Komentar berhasil dikirim! Menunggu persetujuan admin.');
                } else {
                    alert('Gagal mengirim komentar: ' + (data.message || 'Terjadi kesalahan'));
                }
            } catch (error) {
                console.error('Error submitting comment:', error);
                alert('Terjadi kesalahan saat mengirim komentar');
            } finally {
                // Reset button state
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        });

        // Reply functionality
        function setupReplyListeners() {
            document.querySelectorAll('.reply-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const commentId = this.getAttribute('data-comment-id');
                    const replyForm = document.getElementById(`reply-form-${commentId}`);
                    replyForm.classList.toggle('active');
                });
            });

            document.querySelectorAll('.submit-reply').forEach(btn => {
                btn.addEventListener('click', async function() {
                    const commentId = this.getAttribute('data-comment-id');
                    const replyText = document.getElementById(`reply-text-${commentId}`).value.trim();
                    
                    if (!replyText) {
                        alert('Silakan tulis balasan terlebih dahulu');
                        return;
                    }

                    try {
                        const response = await fetch('{{ route("comments.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                article_id: {{ $article->id_article }},
                                content: replyText,
                                parent_id: commentId
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            document.getElementById(`reply-text-${commentId}`).value = '';
                            document.getElementById(`reply-form-${commentId}`).classList.remove('active');
                            alert('Balasan berhasil dikirim! Menunggu persetujuan admin.');
                        }
                    } catch (error) {
                        console.error('Error submitting reply:', error);
                        alert('Terjadi kesalahan saat mengirim balasan');
                    }
                });
            });
        }

        // Initialize event listeners
        document.addEventListener('DOMContentLoaded', function() {
            setupCommentLikeListeners();
            setupReplyListeners();
        });
    </script>

</body>

</html>