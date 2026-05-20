<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tulis Artikel - Jejak Kata</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Include jQuery for easier AJAX -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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

        .editor-toolbar {
            border: 1px solid #e2e8f0;
            border-bottom: none;
            border-radius: 8px 8px 0 0;
            padding: 8px;
            background: #f8fafc;
        }

        .editor-content {
            border: 1px solid #e2e8f0;
            border-radius: 0 0 8px 8px;
            min-height: 400px;
            padding: 16px;
            background: white;
        }

        .editor-content:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .toolbar-btn {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 6px 10px;
            margin: 0 2px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .toolbar-btn:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .toolbar-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            background: #e9d8fd;
            color: #6b46c1;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.875rem;
            margin-right: 8px;
            margin-bottom: 8px;
        }

        .tag-remove {
            margin-left: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .thumbnail-preview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 10px;
            display: none;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .float-animation {
            animation: float 6s ease-in-out infinite;
        }

        .loading {
            display: none;
        }
    </style>
</head>

<body class="bg-gray-50">

    <!-- Navbar -->
    @include('layouts.navbar')

    <!-- Main Content -->
    <main class="pt-20 pb-12 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-display font-bold text-gray-900">Tulis Artikel Baru</h1>
            <p class="text-gray-600 mt-2">Bagikan ide, pengalaman, dan inspirasimu dengan komunitas Jejak Kata</p>
        </div>

        <!-- Success/Error Messages -->
        <div id="messageContainer" class="mb-6"></div>

        <form id="articleForm" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Form Section -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Judul Artikel -->
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Artikel *</label>
                        <input type="text" id="title" name="title"
                            placeholder="Tulis judul menarik yang akan menarik perhatian pembaca"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                            required>
                    </div>

                    <!-- Konten Artikel -->
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                        <div class="editor-toolbar">
                            <div class="flex flex-wrap gap-1">
                                <button type="button" class="toolbar-btn" data-command="bold" title="Bold">
                                    <i class="fas fa-bold"></i>
                                </button>
                                <button type="button" class="toolbar-btn" data-command="italic" title="Italic">
                                    <i class="fas fa-italic"></i>
                                </button>
                                <button type="button" class="toolbar-btn" data-command="underline" title="Underline">
                                    <i class="fas fa-underline"></i>
                                </button>
                                <div class="border-l border-gray-300 mx-2"></div>
                                <button type="button" class="toolbar-btn" data-command="insertUnorderedList"
                                    title="Bullet List">
                                    <i class="fas fa-list-ul"></i>
                                </button>
                                <button type="button" class="toolbar-btn" data-command="insertOrderedList"
                                    title="Numbered List">
                                    <i class="fas fa-list-ol"></i>
                                </button>
                                <div class="border-l border-gray-300 mx-2"></div>
                                <button type="button" class="toolbar-btn" data-command="formatBlock"
                                    data-value="blockquote" title="Quote">
                                    <i class="fas fa-quote-right"></i>
                                </button>
                                <button type="button" class="toolbar-btn" data-command="createLink" title="Insert Link">
                                    <i class="fas fa-link"></i>
                                </button>
                                <button type="button" class="toolbar-btn" data-command="insertImage"
                                    title="Insert Image">
                                    <i class="fas fa-image"></i>
                                </button>
                            </div>
                        </div>
                        <div id="editor" class="editor-content" contenteditable="true">
                            
                        </div>
                        <textarea id="content" name="content" class="hidden" required></textarea>
                    </div>

                    <!-- Kategori & Tag -->
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                                <select name="category_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                    required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id_category }}">
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tag</label>
                                <div class="flex">
                                    <input type="text" id="tagInput" placeholder="Tambahkan tag"
                                        class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                    <button type="button" id="addTagBtn"
                                        class="bg-purple-600 text-white px-4 rounded-r-lg hover:bg-purple-700 transition-colors">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <div id="tagContainer" class="mt-3 flex flex-wrap">
                                    <!-- Tags will be added here dynamically -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Thumbnail -->
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Thumbnail Artikel</label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="hidden">
                        <div id="thumbnailUploadArea"
                            class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-purple-400 transition-colors cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-500">Klik untuk mengunggah gambar thumbnail</p>
                            <p class="text-sm text-gray-400 mt-2">Rekomendasi: 1200x630px, maks 10MB</p>
                        </div>
                        <img id="thumbnailPreview" class="thumbnail-preview rounded-lg" src="" alt="Preview thumbnail">
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Status Publikasi -->
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Publikasi</h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input type="radio" id="draft" name="status" value="draft"
                                    class="h-4 w-4 text-purple-600 focus:ring-purple-500" checked>
                                <label for="draft" class="ml-2 block text-sm text-gray-700">Simpan sebagai draft</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" id="publish" name="status" value="published"
                                    class="h-4 w-4 text-purple-600 focus:ring-purple-500">
                                <label for="publish" class="ml-2 block text-sm text-gray-700">Publikasikan
                                    sekarang</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" id="schedule" name="status" value="scheduled"
                                    class="h-4 w-4 text-purple-600 focus:ring-purple-500">
                                <label for="schedule" class="ml-2 block text-sm text-gray-700">Jadwalkan
                                    publikasi</label>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <button type="submit"
                                class="w-full bg-purple-600 text-white py-3 rounded-lg font-medium hover:bg-purple-700 transition-colors flex items-center justify-center gap-2">
                                <i class="fas fa-save"></i>
                                Simpan Artikel
                            </button>
                            <div id="loading" class="loading text-center mt-2">
                                <i class="fas fa-spinner fa-spin text-purple-600"></i>
                                <span class="text-sm text-gray-600 ml-2">Menyimpan artikel...</span>
                            </div>
                            <button type="button" id="previewBtn"
                                class="w-full mt-3 border border-purple-600 text-purple-600 py-3 rounded-lg font-medium hover:bg-purple-50 transition-colors">
                                Pratinjau
                            </button>
                        </div>
                    </div>

                    <!-- Tips Menulis -->
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-lightbulb text-yellow-500"></i>
                            Tips Menulis
                        </h3>
                        <ul class="space-y-3 text-sm text-gray-600">
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-green-500 mt-1"></i>
                                <span>Gunakan judul yang menarik perhatian</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-green-500 mt-1"></i>
                                <span>Buat paragraf pembuka yang kuat</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-green-500 mt-1"></i>
                                <span>Gunakan gambar untuk memperjelas poin</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-green-500 mt-1"></i>
                                <span>Baca ulang sebelum mempublikasikan</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Statistik -->
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistik</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Kata</span>
                                <span id="wordCount" class="font-medium">0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Karakter</span>
                                <span id="charCount" class="font-medium">0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Waktu Baca</span>
                                <span id="readTime" class="font-medium">0 menit</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Script -->
    <script>
        // Mobile menu toggle
        document.getElementById("mobileBtn").onclick = () =>
            document.getElementById("mobileMenu").classList.toggle("hidden");

        // Tag functionality
        const tagInput = document.getElementById('tagInput');
        const addTagBtn = document.getElementById('addTagBtn');
        const tagContainer = document.getElementById('tagContainer');
        const tags = [];

        addTagBtn.addEventListener('click', addTag);
        tagInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                addTag();
            }
        });

        function addTag() {
            const tagText = tagInput.value.trim();
            if (tagText && !tags.includes(tagText)) {
                tags.push(tagText);
                const tag = document.createElement('div');
                tag.className = 'tag';
                tag.innerHTML = `
                    ${tagText}
                    <span class="tag-remove" onclick="removeTag('${tagText}')">×</span>
                `;
                tagContainer.appendChild(tag);
                tagInput.value = '';
            }
        }

        function removeTag(tagText) {
            const index = tags.indexOf(tagText);
            if (index > -1) {
                tags.splice(index, 1);
            }
            // Remove from DOM
            const tagElements = tagContainer.getElementsByClassName('tag');
            for (let tag of tagElements) {
                if (tag.textContent.includes(tagText)) {
                    tag.remove();
                }
            }
        }

        // Editor toolbar functionality
        document.querySelectorAll('.toolbar-btn').forEach(button => {
            button.addEventListener('click', () => {
                const command = button.dataset.command;
                const value = button.dataset.value;

                if (command === 'createLink') {
                    const url = prompt('Masukkan URL:');
                    if (url) {
                        document.execCommand(command, false, url);
                    }
                } else if (command === 'insertImage') {
                    const url = prompt('Masukkan URL gambar:');
                    if (url) {
                        document.execCommand(command, false, url);
                    }
                } else if (value) {
                    document.execCommand(command, false, value);
                } else {
                    document.execCommand(command, false, null);
                }

                // Update active state for format buttons
                if (command === 'formatBlock') {
                    document.querySelectorAll('.toolbar-btn').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    button.classList.add('active');
                }

                updateContent();
            });
        });

        // Thumbnail upload functionality
        const thumbnailInput = document.getElementById('thumbnail');
        const thumbnailUploadArea = document.getElementById('thumbnailUploadArea');
        const thumbnailPreview = document.getElementById('thumbnailPreview');

        thumbnailUploadArea.addEventListener('click', () => {
            thumbnailInput.click();
        });

        thumbnailInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 10 * 1024 * 1024) {
                    showMessage('Ukuran file maksimal 10MB', 'error');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    thumbnailPreview.src = e.target.result;
                    thumbnailPreview.style.display = 'block';
                    thumbnailUploadArea.style.display = 'none';
                }
                reader.readAsDataURL(file);
            }
        });

        // Word count functionality
        const editor = document.getElementById('editor');
        const contentInput = document.getElementById('content');

        editor.addEventListener('input', updateContent);

        function updateContent() {
            const content = editor.innerHTML;
            contentInput.value = content;

            const text = editor.innerText;
            const wordCount = text.trim() ? text.trim().split(/\s+/).length : 0;
            const charCount = text.length;
            const readTime = Math.ceil(wordCount / 200);

            document.getElementById('wordCount').textContent = wordCount;
            document.getElementById('charCount').textContent = charCount;
            document.getElementById('readTime').textContent = `${readTime} menit`;
        }

        // Form submission
        document.getElementById('articleForm').addEventListener('submit', function (e) {
            e.preventDefault();

            // Update content sebelum submit
            updateContent();

            const formData = new FormData(this);

            // Validasi required fields
            const title = document.getElementById('title').value.trim();
            const content = document.getElementById('content').value.trim();
            const category = document.querySelector('select[name="category_id"]').value;

            if (!title) {
                showMessage('Judul artikel harus diisi', 'error');
                return;
            }

            if (!content || content === '<p>Mulai menulis artikel menarikmu di sini...</p>') {
                showMessage('Konten artikel harus diisi', 'error');
                return;
            }

            if (!category) {
                showMessage('Kategori harus dipilih', 'error');
                return;
            }

            // Show loading
            document.getElementById('loading').style.display = 'block';
            const submitBtn = document.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            // Gunakan route untuk user
            fetch('{{ route("articles.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
                .then(response => {
                    console.log('Response status:', response.status);

                    // Cek jika response adalah JSON
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.includes('application/json')) {
                        return response.json();
                    } else {
                        // Jika bukan JSON, baca sebagai text untuk debug
                        return response.text().then(text => {
                            console.error('Expected JSON but got:', text.substring(0, 500));
                            throw new Error('Server returned HTML instead of JSON');
                        });
                    }
                })
                .then(data => {
                    console.log('Response data:', data);

                    if (data.success) {
                        showMessage(data.message, 'success');
                        setTimeout(() => {
                            window.location.href = data.redirect_url || '{{ route("home") }}';
                        }, 1500);
                    } else {
                        let errorMessage = data.message || 'Terjadi kesalahan';
                        if (data.errors) {
                            errorMessage += ': ' + Object.values(data.errors).flat().join(', ');
                        }
                        showMessage(errorMessage, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showMessage('Terjadi kesalahan: ' + error.message, 'error');
                })
                .finally(() => {
                    document.getElementById('loading').style.display = 'none';
                    submitBtn.disabled = false;
                });
        });
        
        // Preview functionality
        document.getElementById('previewBtn').addEventListener('click', function () {
            // Update content before preview
            updateContent();

            // Open preview in new window
            const previewWindow = window.open('', '_blank');
            const title = document.getElementById('title').value || 'Judul Artikel';
            const content = document.getElementById('content').value || '<p>Isi artikel akan ditampilkan di sini...</p>';

            previewWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Pratinjau: ${title}</title>
                    <style>
                        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
                        .article-title { font-size: 2em; margin-bottom: 20px; }
                        .article-content { line-height: 1.6; }
                    </style>
                </head>
                <body>
                    <h1 class="article-title">${title}</h1>
                    <div class="article-content">${content}</div>
                </body>
                </html>
            `);
            previewWindow.document.close();
        });

        // Show message function
        function showMessage(message, type) {
            const messageContainer = document.getElementById('messageContainer');
            const bgColor = type === 'success' ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200';
            const textColor = type === 'success' ? 'text-green-800' : 'text-red-800';
            const borderColor = type === 'success' ? 'border-green-200' : 'border-red-200';

            messageContainer.innerHTML = `
        <div class="p-4 rounded-lg border ${bgColor} ${borderColor}">
            <div class="flex items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} ${textColor} mr-2"></i>
                <span class="${textColor}">${message}</span>
            </div>
        </div>
    `;

            // Auto hide after 5 seconds
            setTimeout(() => {
                messageContainer.innerHTML = '';
            }, 5000);
        }

        // Initialize content
        updateContent();
    </script>

</body>

</html>