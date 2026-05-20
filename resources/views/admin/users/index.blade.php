@extends('admin.layout')

@section('content')
    <div class="main-content flex-1 flex flex-col" id="mainContent">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm border-b border-gray-100 z-20">
            <div class="flex items-center justify-between p-6">
                <div class="flex items-center gap-4">
                    <h2 class="text-2xl font-display font-bold text-gray-900">Manajemen User</h2>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 p-6 overflow-auto">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Total User</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalUsers ?? 0 }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">User Biasa</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $activeUsers ?? 0 }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-green-400 to-blue-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-check text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Admin</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $adminUsers ?? 0 }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-red-400 to-pink-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-shield text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Baru Hari Ini</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $todayUsers ?? 0 }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-plus text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users Table -->
            <div class="chart-container bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Daftar User</h3>
                    <div class="flex gap-4">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                            <input type="text" id="searchInput"
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 w-64"
                                placeholder="Cari user...">
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    User
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Email
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Role
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Bergabung
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200" id="usersTable">
                            @forelse($users as $user)
                            <tr class="hover:bg-gray-50 transition-colors" data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($user->profile_image && $user->profile_image !== 'images/default.png')
                                        <div class="w-10 h-10 bg-cover bg-center rounded-full" 
                                             style="background-image: url('{{ asset('storage/' . $user->profile_image) }}')">
                                        </div>
                                        @else
                                        <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-full flex items-center justify-center text-white font-semibold">
                                            {{ substr($user->name, 0, 2) }}
                                        </div>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <p class="font-medium text-gray-900 truncate">{{ $user->name }}</p>
                                            <p class="text-sm text-gray-500 truncate">{{ '@' . Str::slug($user->name) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-gray-900 truncate">{{ $user->email }}</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum verifikasi' }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $roleColors = [
                                            'admin' => 'bg-red-100 text-red-800',
                                            'user' => 'bg-green-100 text-green-800'
                                        ];
                                        $roleIcons = [
                                            'admin' => 'fa-user-shield',
                                            'user' => 'fa-user'
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold {{ $roleColors[$user->role] ?? 'bg-gray-100 text-gray-800' }}">
                                        <i class="fas {{ $roleIcons[$user->role] ?? 'fa-user' }} text-xs"></i>
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                        {{ $user->created_at->format('d M Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $user->created_at->diffForHumans() }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <!-- Tombol Lihat Detail -->
                                        <a href="{{ route('admin.users.show', $user->id_user) }}" 
                                           class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <!-- Tombol Jadikan Admin (hanya untuk user biasa) -->
                                        @if($user->role === 'user')
                                        <button onclick="makeAdmin({{ $user->id_user }})" 
                                                class="p-2 text-purple-600 hover:bg-purple-50 rounded-lg transition-colors"
                                                title="Jadikan Admin">
                                            <i class="fas fa-user-shield"></i>
                                        </button>
                                        @endif

                                        <!-- Tombol Hapus Admin (hanya untuk admin, dan bukan diri sendiri) -->
                                        @if($user->role === 'admin' && $user->id_user != auth()->id())
                                        <button onclick="removeAdmin({{ $user->id_user }})" 
                                                class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors"
                                                title="Hapus Admin">
                                            <i class="fas fa-user"></i>
                                        </button>
                                        @endif

                                        <!-- Tombol Hapus User (bukan diri sendiri) -->
                                        @if($user->id_user != auth()->id())
                                        <button onclick="deleteUser({{ $user->id_user }}, this)" 
                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Hapus User">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @else
                                        <span class="p-2 text-gray-400 cursor-not-allowed" title="Tidak dapat menghapus akun sendiri">
                                            <i class="fas fa-trash"></i>
                                        </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                                        <p class="text-lg font-medium text-gray-900">Belum ada user</p>
                                        <p class="text-gray-600 mt-1">User yang terdaftar akan muncul di sini</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if(method_exists($users, 'links'))
                <div class="mt-6 flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} user
                    </div>
                    <div class="flex gap-2">
                        {{ $users->links() }}
                    </div>
                </div>
                @endif
            </div>
        </main>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#usersTable tr');
            
            rows.forEach(row => {
                const name = row.getAttribute('data-name');
                const email = row.getAttribute('data-email');
                
                if ((name && name.includes(searchTerm)) || (email && email.includes(searchTerm))) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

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

        // Delete user function dengan AJAX
        async function deleteUser(userId, button) {
            if (confirm('Yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.')) {
                try {
                    // Show loading state
                    const originalHTML = button.innerHTML;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    button.disabled = true;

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
                        // Remove the row from table
                        const row = button.closest('tr');
                        row.style.opacity = '0';
                        setTimeout(() => {
                            row.remove();
                            // Update stats
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        }, 500);
                    } else {
                        showMessage('Gagal menghapus user: ' + data.message, 'error');
                        // Reset button
                        button.innerHTML = originalHTML;
                        button.disabled = false;
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showMessage('Terjadi kesalahan saat menghapus user', 'error');
                    // Reset button
                    button.innerHTML = originalHTML;
                    button.disabled = false;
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
        .stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .chart-container {
            transition: all 0.3s ease;
        }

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

        /* Animasi untuk hapus baris */
        tr {
            transition: opacity 0.3s ease;
        }
    </style>
@endsection