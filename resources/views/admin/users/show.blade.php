@extends('admin.layout')

@section('content')
    <div class="main-content flex-1 flex flex-col" id="mainContent">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm border-b border-gray-100 z-20">
            <div class="flex items-center justify-between p-6">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.users.index') }}" class="text-purple-600 hover:text-purple-700 transition-colors">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h2 class="text-2xl font-display font-bold text-gray-900">Detail User</h2>
                </div>
                <div class="flex gap-3">
                    @if($user->id_user != auth()->id())
                        @if($user->role === 'user')
                        <button onclick="makeAdmin({{ $user->id_user }})" 
                                class="flex items-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-lg font-medium hover:bg-purple-700 transition-colors">
                            <i class="fas fa-user-shield"></i>
                            Jadikan Admin
                        </button>
                        @else
                        <button onclick="removeAdmin({{ $user->id_user }})" 
                                class="flex items-center gap-2 px-4 py-2 bg-yellow-600 text-white rounded-lg font-medium hover:bg-yellow-700 transition-colors">
                            <i class="fas fa-user"></i>
                            Hapus Admin
                        </button>
                        @endif
                        
                        <button onclick="deleteUser({{ $user->id_user }})" 
                                class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash"></i>
                            Hapus User
                        </button>
                    @endif
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 p-6 overflow-auto">
            <div class="max-w-4xl mx-auto">
                <!-- User Profile Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <div class="flex flex-col md:flex-row gap-6 items-start">
                        <!-- Profile Image -->
                        <div class="flex-shrink-0">
                            @if($user->profile_image && $user->profile_image !== 'images/default.png')
                            <div class="w-24 h-24 bg-cover bg-center rounded-full border-4 border-white shadow-lg" 
                                 style="background-image: url('{{ asset('storage/' . $user->profile_image) }}')">
                            </div>
                            @else
                            <div class="w-24 h-24 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-full border-4 border-white shadow-lg flex items-center justify-center text-white text-2xl font-bold">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                            @endif
                        </div>

                        <!-- User Info -->
                        <div class="flex-1">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                                <div>
                                    <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                                    <p class="text-gray-600">{{ Str::slug($user->role) }}</p>
                                </div>
                                <div class="mt-2 md:mt-0">
                                    @php
                                        $roleColors = [
                                            'admin' => 'bg-red-100 text-red-800 border-red-200',
                                            'user' => 'bg-green-100 text-green-800 border-green-200'
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border {{ $roleColors[$user->role] ?? 'bg-gray-100 text-gray-800 border-gray-200' }}">
                                        <i class="fas {{ $user->role === 'admin' ? 'fa-user-shield' : 'fa-user' }}"></i>
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Stats -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-gray-900">{{ $user->articles->count() }}</p>
                                    <p class="text-sm text-gray-600">Artikel</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-gray-900">0</p>
                                    <p class="text-sm text-gray-600">Followers</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-gray-900">0</p>
                                    <p class="text-sm text-gray-600">Following</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-gray-900">{{ $user->created_at->diffForHumans() }}</p>
                                    <p class="text-sm text-gray-600">Bergabung</p>
                                </div>
                            </div>

                            <!-- Bio -->
                            @if($user->bio)
                            <div class="mb-4">
                                <h3 class="text-sm font-semibold text-gray-900 mb-2">Bio</h3>
                                <p class="text-gray-700">{{ $user->bio }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- User Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Account Information -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-user-circle text-purple-600"></i>
                            Informasi Akun
                        </h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Email</p>
                                <p class="text-gray-900">{{ $user->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Status Email</p>
                                <p class="flex items-center gap-2">
                                    @if($user->email_verified_at)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle"></i>
                                        Terverifikasi
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock"></i>
                                        Belum Verifikasi
                                    </span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Bergabung Pada</p>
                                <p class="text-gray-900">{{ $user->created_at->format('d F Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Terakhir Update</p>
                                <p class="text-gray-900">{{ $user->updated_at->format('d F Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Activity Information -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-chart-line text-purple-600"></i>
                            Aktivitas
                        </h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Artikel</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $user->articles->count() }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Artikel Dipublikasi</p>
                                <p class="text-2xl font-bold text-green-600">
                                    {{ $user->articles->where('status', 'published')->count() }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Artikel Draft</p>
                                <p class="text-2xl font-bold text-yellow-600">
                                    {{ $user->articles->where('status', 'draft')->count() }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Articles -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                            <i class="fas fa-newspaper text-purple-600"></i>
                            Artikel Terbaru
                        </h3>
                        <a href="{{ route('admin.articles.index') }}?user={{ $user->id_user }}" 
                           class="text-sm text-purple-600 hover:text-purple-700 font-medium">
                            Lihat Semua
                        </a>
                    </div>

                    @if($user->articles->count() > 0)
                    <div class="space-y-4">
                        @foreach($user->articles->take(5) as $article)
                        <div class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            @if($article->thumbnail)
                            <div class="w-16 h-16 bg-cover bg-center rounded-lg flex-shrink-0" 
                                 style="background-image: url('{{ asset('storage/' . $article->thumbnail) }}')">
                            </div>
                            @else
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <h4 class="font-medium text-gray-900 truncate">{{ $article->title }}</h4>
                                <div class="flex items-center gap-4 mt-1">
                                    <span class="text-sm text-gray-600">{{ $article->category->name ?? 'No Category' }}</span>
                                    <span class="text-sm text-gray-500">{{ $article->created_at->diffForHumans() }}</span>
                                    @php
                                        $statusColors = [
                                            'published' => 'text-green-600',
                                            'draft' => 'text-yellow-600',
                                            'scheduled' => 'text-blue-600'
                                        ];
                                    @endphp
                                    <span class="text-sm font-medium {{ $statusColors[$article->status] ?? 'text-gray-600' }}">
                                        {{ ucfirst($article->status) }}
                                    </span>
                                </div>
                            </div>
                            <a href="{{ route('admin.articles.show', $article->id_article) }}" 
                               class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-8">
                        <i class="fas fa-newspaper text-4xl text-gray-300 mb-4"></i>
                        <p class="text-lg font-medium text-gray-900">Belum ada artikel</p>
                        <p class="text-gray-600 mt-1">User ini belum membuat artikel</p>
                    </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <script>
        // Make user admin
        async function makeAdmin(userId) {
            if (confirm('Yakin ingin menjadikan user ini admin?')) {
                try {
                    const response = await fetch(`/admin/users/${userId}/make-admin`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    const data = await response.json();
                    
                    if (data.success) {
                        showMessage(data.message, 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        showMessage('Gagal menjadikan admin: ' + data.message, 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showMessage('Terjadi kesalahan saat menjadikan admin', 'error');
                }
            }
        }

        // Remove admin
        async function removeAdmin(userId) {
            if (confirm('Yakin ingin menghapus status admin dari user ini?')) {
                try {
                    const response = await fetch(`/admin/users/${userId}/remove-admin`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    const data = await response.json();
                    
                    if (data.success) {
                        showMessage(data.message, 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        showMessage('Gagal menghapus admin: ' + data.message, 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showMessage('Terjadi kesalahan saat menghapus admin', 'error');
                }
            }
        }

        // Delete user
        async function deleteUser(userId) {
            if (confirm('Yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.')) {
                try {
                    const response = await fetch(`/admin/users/${userId}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();
                    
                    if (data.success) {
                        showMessage(data.message, 'success');
                        setTimeout(() => {
                            window.location.href = '{{ route('admin.users.index') }}';
                        }, 1000);
                    } else {
                        showMessage('Gagal menghapus user: ' + data.message, 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showMessage('Terjadi kesalahan saat menghapus user', 'error');
                }
            }
        }

        // Function to show message
        function showMessage(message, type) {
            // Create message container if not exists
            let messageContainer = document.getElementById('messageContainer');
            if (!messageContainer) {
                messageContainer = document.createElement('div');
                messageContainer.id = 'messageContainer';
                messageContainer.className = 'fixed top-4 right-4 z-50';
                document.body.appendChild(messageContainer);
            }

            const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

            const messageElement = document.createElement('div');
            messageElement.className = `${bgColor} text-white px-6 py-4 rounded-lg shadow-lg mb-2 flex items-center gap-2 animate-fade-in`;
            messageElement.innerHTML = `
                <i class="fas ${icon}"></i>
                <span>${message}</span>
            `;

            messageContainer.appendChild(messageElement);

            // Auto remove after 5 seconds
            setTimeout(() => {
                messageElement.style.opacity = '0';
                messageElement.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    messageElement.remove();
                }, 300);
            }, 5000);
        }
    </script>

    <style>
        /* Animasi untuk message */
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.3s ease-out;
        }
    </style>
@endsection