<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Profil - Jejak Kata</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navbar -->
    @include('layouts.navbar')

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Profil</h1>
            <p class="text-gray-600">Kelola informasi profil Anda untuk mengontrol, melindungi, dan mengamankan akun</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-8">
                    <div class="flex flex-col items-center text-center mb-6">
                        <!-- Foto Profil Sidebar - PERBAIKAN: Pastikan aspect ratio benar -->
                        <div class="relative mb-4">
                            @if(auth()->user()->profile_image && auth()->user()->profile_image != 'images/default.png')
                                <img src="{{ asset('storage/' . auth()->user()->profile_image) }}"
                                    alt="{{ auth()->user()->name }}"
                                    class="w-24 h-24 rounded-full object-cover border-4 border-purple-100">
                            @else
                                <div
                                    class="w-24 h-24 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-full flex items-center justify-center text-white font-bold text-2xl border-4 border-purple-100">
                                    {{ substr(auth()->user()->name, 0, 2) }}
                                </div>
                            @endif
                            <div
                                class="absolute bottom-1 right-1 w-5 h-5 bg-green-500 rounded-full border-2 border-white">
                            </div>
                        </div>
                        <div>
                            <h2 class="font-semibold text-gray-900 text-lg">{{ auth()->user()->name }}</h2>
                            <p class="text-sm text-gray-500 mt-1">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <nav class="space-y-2">
                        <a href="{{ route('profil') }}"
                            class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition-colors">
                            <i class="fas fa-user w-5 h-5"></i>
                            Profil Saya
                        </a>
                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-3 px-4 py-3 bg-purple-50 text-purple-600 rounded-lg font-medium">
                            <i class="fas fa-edit w-5 h-5"></i>
                            Edit Profil
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Profile Information Form -->
                <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6">Informasi Profil</h3>

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-check-circle"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas fa-exclamation-circle"></i>
                                <span class="font-medium">Terjadi kesalahan:</span>
                            </div>
                            <ul class="list-disc list-inside text-sm">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <!-- Profile Picture -->
                        <div class="mb-8">
                            <label class="block text-sm font-medium text-gray-700 mb-4">Foto Profil</label>
                            <div class="flex flex-col sm:flex-row items-center gap-6">
                                <!-- Preview Area - PERBAIKAN: Container yang lebih baik -->
                                <div class="relative flex-shrink-0">
                                    <div id="profilePreviewContainer" class="relative">
                                        @if(auth()->user()->profile_image && auth()->user()->profile_image != 'images/default.png')
                                            <img id="profilePreview"
                                                src="{{ asset('storage/' . auth()->user()->profile_image) }}"
                                                alt="{{ auth()->user()->name }}"
                                                class="w-32 h-32 rounded-full object-cover border-4 border-purple-100 shadow-md">
                                        @else
                                            <div id="profilePreview"
                                                class="w-32 h-32 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-full flex items-center justify-center text-white font-bold text-2xl border-4 border-purple-100 shadow-md">
                                                {{ substr(auth()->user()->name, 0, 2) }}
                                            </div>
                                        @endif
                                        <div
                                            class="absolute bottom-2 right-2 w-6 h-6 bg-green-500 rounded-full border-2 border-white shadow-sm">
                                        </div>
                                    </div>
                                </div>

                                <!-- Upload Controls - PERBAIKAN: Layout yang lebih jelas -->
                                <div class="flex-1 space-y-3">
                                    <div>
                                        <input type="file" name="profile_image" id="profile_image" accept="image/*"
                                            class="hidden">
                                        <label for="profile_image"
                                            class="cursor-pointer bg-purple-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-purple-700 transition-colors inline-flex items-center gap-2 shadow-md">
                                            <i class="fas fa-camera"></i>
                                            Pilih Foto Baru
                                        </label>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-sm text-gray-600 font-medium">Rekomendasi:</p>
                                        <p class="text-sm text-gray-500">Format: JPG, PNG • Maksimal 10MB</p>
                                        <p class="text-sm text-gray-500">Rasio 1:1 (persegi) untuk hasil terbaik</p>
                                    </div>
                                    @error('profile_image')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Name -->
                        <div class="mb-6">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                placeholder="Masukkan nama lengkap Anda">
                            @error('name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-6">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" id="email"
                                value="{{ old('email', auth()->user()->email) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                placeholder="Masukkan email Anda">
                            @error('email')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Bio -->
                        <div class="mb-8">
                            <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                            <textarea name="bio" id="bio" rows="4"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                placeholder="Ceritakan sedikit tentang diri Anda...">{{ old('bio', auth()->user()->bio) }}</textarea>
                            <p class="text-sm text-gray-500 mt-1">Maksimal 500 karakter</p>
                            @error('bio')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-100">
                            <button type="submit"
                                class="bg-purple-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-purple-700 transition-colors flex items-center justify-center gap-2 shadow-md">
                                <i class="fas fa-save"></i>
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('profil') }}"
                                class="border border-gray-300 text-gray-700 px-8 py-3 rounded-lg font-medium hover:bg-gray-50 transition-colors text-center">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Danger Zone -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-red-200">
                    <h3 class="text-xl font-semibold text-red-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-exclamation-triangle"></i>
                        Zona Berbahaya
                    </h3>
                    <p class="text-gray-600 mb-4">Tindakan ini tidak dapat dibatalkan. Ini akan menghapus akun Anda
                        secara permanen dan menghapus semua data Anda.</p>

                    <form action="{{ route('profile.destroy') }}" method="POST" id="deleteForm">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDelete()"
                            class="bg-red-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-red-700 transition-colors flex items-center gap-2">
                            <i class="fas fa-trash"></i>
                            Hapus Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    <script>
        // Preview image ketika memilih file baru - PERBAIKAN: Fungsi yang lebih robust
        document.getElementById('profile_image').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi ukuran file (max 10MB)
                if (file.size > 10 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 10MB.');
                    this.value = '';
                    return;
                }

                // Validasi tipe file
                if (!file.type.match('image/jpeg') && !file.type.match('image/png') && !file.type.match('image/jpg')) {
                    alert('Format file tidak didukung. Hanya JPG dan PNG yang diizinkan.');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    const previewContainer = document.getElementById('profilePreviewContainer');
                    const existingPreview = document.getElementById('profilePreview');

                    // Hapus preview yang ada
                    if (existingPreview) {
                        existingPreview.remove();
                    }

                    // Buat elemen img baru
                    const newImg = document.createElement('img');
                    newImg.id = 'profilePreview';
                    newImg.src = e.target.result;
                    newImg.className = 'w-32 h-32 rounded-full object-cover border-4 border-purple-100 shadow-md';
                    newImg.alt = 'Preview Foto Profil';

                    // Tambahkan status indicator
                    const statusIndicator = document.createElement('div');
                    statusIndicator.className = 'absolute bottom-2 right-2 w-6 h-6 bg-green-500 rounded-full border-2 border-white shadow-sm';

                    // Bersihkan container dan tambahkan elemen baru
                    previewContainer.innerHTML = '';
                    previewContainer.appendChild(newImg);
                    previewContainer.appendChild(statusIndicator);
                }
                reader.readAsDataURL(file);
            }
        });

        // Konfirmasi hapus akun
        function confirmDelete() {
            if (confirm('Apakah Anda yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan dan semua data Anda akan hilang!')) {
                document.getElementById('deleteForm').submit();
            }
        }

        // Validasi real-time untuk bio
        document.getElementById('bio')?.addEventListener('input', function () {
            const maxLength = 500;
            const currentLength = this.value.length;
            const counter = document.getElementById('bioCounter') || (() => {
                const counterEl = document.createElement('div');
                counterEl.id = 'bioCounter';
                counterEl.className = 'text-sm text-gray-500 mt-1';
                this.parentNode.appendChild(counterEl);
                return counterEl;
            })();

            counter.textContent = `${currentLength}/${maxLength} karakter`;

            if (currentLength > maxLength) {
                counter.classList.add('text-red-600');
            } else {
                counter.classList.remove('text-red-600');
            }
        });

        // Trigger input event untuk inisialisasi counter
        document.getElementById('bio')?.dispatchEvent(new Event('input'));
    </script>
</body>

</html>