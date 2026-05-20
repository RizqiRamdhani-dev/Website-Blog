@extends('admin.layout')

@section('content')
<div class="main-content flex-1 flex flex-col" id="mainContent">
    <!-- Top Bar -->
    <header class="bg-white shadow-sm border-b border-gray-100 z-20">
        <div class="flex items-center justify-between p-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2 text-gray-600 hover:text-purple-600 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-2xl font-display font-bold text-gray-900">Tambah Kategori Baru</h2>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 p-6 overflow-auto">
        <div class="max-w-2xl mx-auto">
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

            <!-- Form Container -->
            <div class="chart-container">
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Nama Kategori -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors @error('name') border-red-500 @enderror"
                            placeholder="Masukkan nama kategori"
                            required
                        >
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @else
                            <p class="text-sm text-gray-500 mt-1">Contoh: Teknologi, Bisnis, Kesehatan</p>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="mb-6">
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                            Slug <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="slug"
                            name="slug"
                            value="{{ old('slug') }}"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors @error('slug') border-red-500 @enderror"
                            placeholder="slug-otomatis-tergenerate"
                            required
                        >
                        @error('slug')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @else
                            <p class="text-sm text-gray-500 mt-1">Slug akan otomatis tergenerate dari nama kategori</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi Kategori
                        </label>
                        <textarea 
                            id="description"
                            name="description"
                            rows="4"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors resize-none @error('description') border-red-500 @enderror"
                            placeholder="Deskripsikan kategori ini..."
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @else
                            <p class="text-sm text-gray-500 mt-1">Deskripsi singkat tentang kategori ini (opsional)</p>
                        @enderror
                    </div>

                    <!-- Upload Gambar -->
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-700 mb-4">
                            Gambar Kategori
                        </label>
                        
                        <!-- Image Preview -->
                        <div id="imagePreview" class="mb-4 hidden">
                            <div class="relative inline-block">
                                <img id="previewImage" class="w-32 h-32 object-cover rounded-lg border-2 border-gray-300">
                                <button type="button" id="removeImage" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition-colors">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Upload Area -->
                        <div id="uploadArea" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-purple-400 transition-colors cursor-pointer">
                            <input 
                                type="file" 
                                id="image"
                                name="image"
                                accept="image/*"
                                class="hidden"
                            >
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mb-3">
                                    <i class="fas fa-cloud-upload-alt text-gray-400 text-xl"></i>
                                </div>
                                <p class="text-gray-600 mb-1">
                                    <span class="text-purple-600 font-medium">Klik untuk upload</span> atau drag & drop
                                </p>
                                <p class="text-sm text-gray-500">PNG, JPG, JPEG (Max. 2MB)</p>
                            </div>
                        </div>
                        @error('image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.categories.index') }}" class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors text-center">
                            Batal
                        </a>
                        <button type="submit" class="flex-1 px-6 py-3 bg-purple-600 text-white rounded-lg font-medium hover:bg-purple-700 transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-plus"></i>
                            Tambah Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<script>
    // Generate slug from category name
    document.getElementById('name').addEventListener('input', function(e) {
        const name = e.target.value;
        const slug = name
            .toLowerCase()
            .replace(/[^a-z0-9 -]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim();
        
        document.getElementById('slug').value = slug;
    });

    // Image upload functionality
    const imageInput = document.getElementById('image');
    const uploadArea = document.getElementById('uploadArea');
    const imagePreview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    const removeImage = document.getElementById('removeImage');

    // Click to upload
    uploadArea.addEventListener('click', () => {
        imageInput.click();
    });

    // File input change
    imageInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleImageFile(e.target.files[0]);
        }
    });

    // Handle image file
    function handleImageFile(file) {
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('Harap pilih file gambar (PNG, JPG, JPEG)');
            return;
        }

        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file harus kurang dari 2MB');
            return;
        }

        // Preview image
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.src = e.target.result;
            imagePreview.classList.remove('hidden');
            uploadArea.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    // Remove image
    removeImage.addEventListener('click', (e) => {
        e.preventDefault();
        imageInput.value = '';
        imagePreview.classList.add('hidden');
        uploadArea.classList.remove('hidden');
    });

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const slug = document.getElementById('slug').value.trim();

        if (!name) {
            e.preventDefault();
            alert('Nama kategori harus diisi');
            document.getElementById('name').focus();
            return;
        }

        if (!slug) {
            e.preventDefault();
            alert('Slug kategori harus diisi');
            document.getElementById('slug').focus();
            return;
        }

        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        submitBtn.disabled = true;
    });
</script>

<style>
    .chart-container {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
    }
</style>
@endsection