<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masa Depan AI - Jejak Kata</title>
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

        .article-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0 60px;
        }

        .like-btn {
            transition: all 0.3s ease;
        }

        .like-btn:hover {
            transform: scale(1.1);
        }

        .like-active {
            color: #ef4444;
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
            max-height: 200px;
            margin-top: 1rem;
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
    <header class="article-header mt-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <span class="badge bg-white/20 text-white border-0">Teknologi</span>
                <h1 class="text-4xl md:text-5xl font-display font-bold mt-4 mb-6 leading-tight">
                    Masa Depan AI: Bagaimana Kecerdasan Buatan Mengubah Cara Kita Bekerja
                </h1>
                <p class="text-xl text-purple-100 max-w-3xl mx-auto mb-8">
                    Revolusi AI telah tiba dan sedang mengubah lanskap pekerjaan modern dengan cara yang tidak terduga.
                    Bagaimana kita beradaptasi?
                </p>

                <div class="flex items-center justify-center gap-6 text-purple-100">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                            <span class="font-bold">AP</span>
                        </div>
                        <div class="text-left">
                            <p class="font-semibold text-white">Andi Pratama</p>
                            <p class="text-sm">Penulis Teknologi</p>
                        </div>
                    </div>
                    <div class="h-8 w-px bg-white/30"></div>
                    <div class="text-left">
                        <p class="text-sm">Dibaca 1.2K kali</p>
                        <p class="text-sm">2 jam lalu • 5 min baca</p>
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
                    <div
                        class="w-full h-80 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-2xl mb-8 flex items-center justify-center text-white text-2xl font-bold">
                        Ilustrasi Kecerdasan Buatan
                    </div>

                    <p>Dalam beberapa tahun terakhir, kita telah menyaksikan percepatan perkembangan kecerdasan buatan
                        (AI) yang luar biasa. Dari asisten virtual hingga sistem analitik prediktif, AI telah merambah
                        berbagai aspek kehidupan kita, termasuk dunia kerja.</p>

                    <p>Tidak seperti revolusi industri sebelumnya yang menggantikan tenaga fisik, revolusi AI kali ini
                        menargetkan kemampuan kognitif manusia. Lalu, bagaimana kita harus menyikapi perubahan ini?</p>

                    <h2>Transformasi di Berbagai Sektor</h2>

                    <p>Industri kesehatan menggunakan AI untuk mendiagnosis penyakit dengan akurasi yang lebih tinggi.
                        Di sektor keuangan, algoritma AI digunakan untuk mendeteksi penipuan dan mengelola portofolio
                        investasi. Sementara di manufaktur, robot yang dilengkapi AI dapat bekerja 24/7 dengan presisi
                        yang konsisten.</p>

                    <blockquote>
                        "AI bukan tentang menggantikan manusia, melainkan memperkuat kemampuan kita. Masa depan adalah
                        tentang kolaborasi antara manusia dan mesin."
                        <footer>- Dr. Sarah Chen, AI Researcher</footer>
                    </blockquote>

                    <p>Namun, transformasi ini tidak datang tanpa tantangan. Banyak pekerjaan tradisional akan berubah
                        atau bahkan hilang, sementara pekerjaan baru yang belum terbayangkan sebelumnya akan muncul.</p>

                    <h2>Keterampilan yang Dibutuhkan di Era AI</h2>

                    <p>Untuk tetap relevan di era AI, kita perlu mengembangkan keterampilan yang tidak mudah digantikan
                        oleh mesin:</p>

                    <ul class="list-disc list-inside space-y-2 mb-6">
                        <li>Kreativitas dan inovasi</li>
                        <li>Kecerdasan emosional dan empati</li>
                        <li>Pemikiran kritis dan analitis</li>
                        <li>Kemampuan beradaptasi dan belajar terus-menerus</li>
                        <li>Kolaborasi dan kerja tim</li>
                    </ul>

                    <p>Pendidikan dan pelatihan ulang (reskilling) menjadi kunci untuk mempersiapkan tenaga kerja
                        menghadapi perubahan ini. Perusahaan dan pemerintah perlu bekerja sama menciptakan ekosistem
                        yang mendukung transisi ini.</p>

                    <h2>Etika dan Tanggung Jawab</h2>

                    <p>Seiring dengan kemajuan AI, isu etika menjadi semakin penting. Kita perlu memastikan bahwa
                        pengembangan AI dilakukan dengan pertimbangan moral yang matang, termasuk privasi data, bias
                        algoritma, dan akuntabilitas.</p>

                    <p>Regulasi yang tepat diperlukan untuk memastikan AI digunakan untuk kebaikan bersama, bukan hanya
                        keuntungan segelintir pihak.</p>

                    <p>Masa depan AI penuh dengan potensi dan tantangan. Dengan persiapan yang tepat dan pendekatan yang
                        bertanggung jawab, kita dapat membentuk masa depan di mana manusia dan AI bekerja sama
                        menciptakan dunia yang lebih baik.</p>

                    <!-- Tags -->
                    <div class="border-t border-gray-200 pt-6 mt-8">
                        <div class="flex flex-wrap">
                            <span class="tag">#AI</span>
                            <span class="tag">#Teknologi</span>
                            <span class="tag">#MasaDepan</span>
                            <span class="tag">#Pekerjaan</span>
                            <span class="tag">#Inovasi</span>
                        </div>
                    </div>
                </div>

                <!-- Action Bar -->
                <div class="bg-white rounded-2xl shadow-sm p-6 mt-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-6">
                            <!-- Like Button -->
                            <button class="flex items-center gap-2 like-btn" id="likeBtn">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 0 0 0 6.364L12 20.364l7.682-7.682a4.5 4.5 0 0 0-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 0 0-6.364 0z" />
                                </svg>
                                <span id="likeCount">256</span>
                            </button>

                            <!-- Comment Button -->
                            <button class="flex items-center gap-2 text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 8h10M7 12h4m1 8l-4-4H5V4h14v12h-3l-4 4z" />
                                </svg>
                                <span>42</span>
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

                        <!-- Bookmark Button -->
                        <button class="flex items-center gap-2 text-gray-600" id="bookmarkBtn">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                            <span class="hidden md:inline">Simpan</span>
                        </button>
                    </div>
                </div>

                <!-- Comments Section -->
                <div class="bg-white rounded-2xl shadow-sm p-8 mt-6">
                    <h3 class="text-2xl font-display font-bold mb-6">Komentar (42)</h3>

                    <!-- Comment Form -->
                    <div class="bg-gray-50 rounded-2xl p-6 mb-8">
                        <textarea placeholder="Tulis komentarmu di sini..."
                            class="w-full h-24 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors resize-none"></textarea>
                        <div class="flex justify-between items-center mt-4">
                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Komentarmu akan tampil setelah disetujui</span>
                            </div>
                            <button
                                class="bg-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-purple-700 transition-colors">
                                Kirim Komentar
                            </button>
                        </div>
                    </div>

                    <!-- Comments List -->
                    <div class="space-y-6">
                        <!-- Comment 1 -->
                        <div class="comment-card bg-gray-50 rounded-2xl p-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center text-white font-bold">
                                    RD
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Rina Desiana</h4>
                                            <p class="text-sm text-gray-500">2 jam lalu</p>
                                        </div>
                                        <button class="text-gray-400 hover:text-purple-600">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                    </div>
                                    <p class="text-gray-700 mb-3">
                                        Artikel yang sangat insightful! Saya setuju bahwa kita perlu fokus pada
                                        pengembangan soft skills yang tidak bisa digantikan AI. Di perusahaan kami, kami
                                        sudah mulai program reskilling untuk mempersiapkan karyawan menghadapi
                                        transformasi digital.
                                    </p>
                                    <div class="flex items-center gap-4 text-sm">
                                        <button class="flex items-center gap-1 text-gray-500 hover:text-purple-600">
                                            <i class="far fa-thumbs-up"></i>
                                            <span>12</span>
                                        </button>
                                        <button
                                            class="flex items-center gap-1 text-gray-500 hover:text-purple-600 reply-btn">
                                            <i class="far fa-comment"></i>
                                            <span>Balas</span>
                                        </button>
                                    </div>

                                    <!-- Replies -->
                                    <div class="mt-4 space-y-4 border-l-2 border-gray-200 pl-4 ml-3">
                                        <!-- Reply 1 -->
                                        <div class="flex items-start gap-3">
                                            <div
                                                class="w-8 h-8 bg-gradient-to-br from-green-400 to-blue-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                                AP
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center justify-between mb-1">
                                                    <h5 class="font-semibold text-gray-900 text-sm">Andi Pratama</h5>
                                                    <p class="text-xs text-gray-500">1 jam lalu</p>
                                                </div>
                                                <p class="text-gray-700 text-sm">
                                                    Terima kasih atas komentarnya, Rina! Program reskilling memang
                                                    kunci. Bisa share pengalaman implementasinya di perusahaan Anda?
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Reply Form (Hidden by default) -->
                                    <div class="reply-form mt-3">
                                        <div class="flex gap-3">
                                            <div
                                                class="w-8 h-8 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                                AK
                                            </div>
                                            <div class="flex-1">
                                                <textarea placeholder="Tulis balasan..."
                                                    class="w-full h-16 px-3 py-2 border border-gray-300 rounded-lg text-sm resize-none"></textarea>
                                                <div class="flex justify-end gap-2 mt-2">
                                                    <button class="text-sm text-gray-600 cancel-reply">Batal</button>
                                                    <button
                                                        class="bg-purple-600 text-white px-4 py-1 rounded-lg text-sm">Balas</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Comment 2 -->
                        <div class="comment-card bg-gray-50 rounded-2xl p-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-12 h-12 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center text-white font-bold">
                                    TS
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Tono Suteja</h4>
                                            <p class="text-sm text-gray-500">3 jam lalu</p>
                                        </div>
                                        <button class="text-gray-400 hover:text-purple-600">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                    </div>
                                    <p class="text-gray-700 mb-3">
                                        Bagaimana dengan pekerja kreatif seperti desainer dan penulis? Apakah AI juga
                                        akan menggantikan peran kami? Saya khawatir dengan perkembangan AI generative
                                        seperti DALL-E dan GPT.
                                    </p>
                                    <div class="flex items-center gap-4 text-sm">
                                        <button class="flex items-center gap-1 text-gray-500 hover:text-purple-600">
                                            <i class="far fa-thumbs-up"></i>
                                            <span>8</span>
                                        </button>
                                        <button
                                            class="flex items-center gap-1 text-gray-500 hover:text-purple-600 reply-btn">
                                            <i class="far fa-comment"></i>
                                            <span>Balas</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Sidebar -->
            <aside class="lg:col-span-1 space-y-6">
                <!-- Floating Actions -->
                <div class="floating-action">
                    <div class="flex flex-col items-center">
                        <button class="action-btn like-btn" id="sidebarLikeBtn">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 0 0 0 6.364L12 20.364l7.682-7.682a4.5 4.5 0 0 0-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 0 0-6.364 0z" />
                            </svg>
                        </button>
                        <button class="action-btn" id="sidebarBookmarkBtn">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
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
                            AP
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Andi Pratama</h3>
                        <p class="text-gray-600 text-sm mb-4">Penulis Teknologi & AI Enthusiast</p>
                        <p class="text-gray-700 text-sm mb-4">
                            Menulis tentang teknologi masa depan dan dampaknya terhadap masyarakat. Percaya bahwa
                            teknologi harus melayani manusia.
                        </p>
                        <button
                            class="w-full bg-purple-600 text-white py-2 rounded-lg font-medium hover:bg-purple-700 transition-colors">
                            Ikuti Penulis
                        </button>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Script -->
    <script>
        // Mobile menu toggle
        document.getElementById("mobileBtn").onclick = () =>
            document.getElementById("mobileMenu").classList.toggle("hidden");

        // Like functionality
        const likeBtns = document.querySelectorAll('.like-btn');
        const likeCount = document.getElementById('likeCount');
        let isLiked = false;
        let likes = 256;

        likeBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                isLiked = !isLiked;

                if (isLiked) {
                    likes++;
                    likeBtns.forEach(b => {
                        b.classList.add('like-active');
                        b.querySelector('svg').style.fill = '#ef4444';
                    });
                } else {
                    likes--;
                    likeBtns.forEach(b => {
                        b.classList.remove('like-active');
                        b.querySelector('svg').style.fill = 'none';
                    });
                }

                likeCount.textContent = likes;
            });
        });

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
                        title: 'Masa Depan AI: Bagaimana Kecerdasan Buatan Mengubah Cara Kita Bekerja',
                        text: 'Artikel menarik tentang dampak AI di dunia kerja',
                        url: window.location.href,
                    });
                } else {
                    // Fallback for browsers that don't support Web Share API
                    navigator.clipboard.writeText(window.location.href);
                    alert('Link artikel telah disalin ke clipboard!');
                }
            });
        });

        // Reply functionality
        const replyBtns = document.querySelectorAll('.reply-btn');

        replyBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const replyForm = btn.closest('.comment-card').querySelector('.reply-form');
                const isActive = replyForm.classList.contains('active');

                // Close all other reply forms
                document.querySelectorAll('.reply-form.active').forEach(form => {
                    if (form !== replyForm) {
                        form.classList.remove('active');
                    }
                });

                // Toggle current reply form
                if (!isActive) {
                    replyForm.classList.add('active');
                } else {
                    replyForm.classList.remove('active');
                }
            });
        });

        // Cancel reply
        document.querySelectorAll('.cancel-reply').forEach(btn => {
            btn.addEventListener('click', () => {
                btn.closest('.reply-form').classList.remove('active');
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
    </script>

</body>

</html>