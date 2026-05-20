@extends('admin.layout')

@section('content')
    <div class="main-content flex-1 flex flex-col" id="mainContent">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm border-b border-gray-100 z-20">
            <div class="flex items-center justify-between p-6">
                <div class="flex items-center gap-4">
                    <h2 class="text-2xl font-display font-bold text-gray-900">Manajemen Komentar</h2>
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
                            <p class="text-sm text-gray-600">Total Komentar</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalComments ?? 0 }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-comments text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Menunggu</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $pendingComments ?? 0 }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Disetujui</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $approvedComments ?? 0 }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-green-400 to-blue-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Ditolak</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $rejectedComments ?? 0 }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-red-400 to-pink-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-times-circle text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comments Table -->
            <div class="chart-container bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Daftar Komentar</h3>
                    <div class="flex gap-4">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                            <input type="text" id="searchInput"
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 w-64"
                                placeholder="Cari komentar...">
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Komentar
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Artikel
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    User
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Tanggal
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200" id="commentsTable">
                            @forelse($comments as $comment)
                            <tr class="hover:bg-gray-50 transition-colors" data-content="{{ strtolower($comment->content) }}">
                                <td class="px-6 py-4">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm text-gray-900 mb-1">{{ Str::limit($comment->content, 100) }}</p>
                                        @if($comment->parent_id)
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">
                                                <i class="fas fa-reply text-xs"></i>
                                                Balasan
                                            </span>
                                        @endif
                                        @if($comment->replies->count() > 0)
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full ml-2">
                                                <i class="fas fa-comments text-xs"></i>
                                                {{ $comment->replies->count() }} balasan
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        @if($comment->article->thumbnail)
                                        <div class="w-8 h-8 bg-cover bg-center rounded-lg" 
                                             style="background-image: url('{{ asset('storage/' . $comment->article->thumbnail) }}')">
                                        </div>
                                        @else
                                        <div class="w-8 h-8 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-newspaper text-white text-xs"></i>
                                        </div>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-medium text-gray-900 truncate max-w-xs">
                                                {{ Str::limit($comment->article->title, 40) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xs font-medium">
                                            {{ substr($comment->user->name ?? 'UU', 0, 2) }}
                                        </div>
                                        <span class="text-sm text-gray-900">{{ $comment->user->name ?? 'Unknown User' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'approved' => 'bg-green-100 text-green-800',
                                            'rejected' => 'bg-red-100 text-red-800'
                                        ];
                                        $statusIcons = [
                                            'pending' => 'fa-clock',
                                            'approved' => 'fa-check-circle',
                                            'rejected' => 'fa-times-circle'
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$comment->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        <i class="fas {{ $statusIcons[$comment->status] ?? 'fa-question' }} text-xs"></i>
                                        {{ ucfirst($comment->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                        {{ $comment->created_at->format('d M Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $comment->created_at->format('H:i') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <!-- Tombol Approve (hanya untuk pending/rejected) -->
                                        @if($comment->status !== 'approved')
                                            <button onclick="changeStatus({{ $comment->id_comment }}, 'approved')" 
                                                class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                                title="Setujui">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif

                                        <!-- Tombol Reject (hanya untuk pending/approved) -->
                                        @if($comment->status !== 'rejected')
                                        <button onclick="changeStatus({{ $comment->id_comment }}, 'rejected')" 
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        @endif

                                        <!-- Tombol Pending (hanya untuk approved/rejected) -->
                                        @if($comment->status !== 'pending')
                                        <button onclick="changeStatus({{ $comment->id_comment }}, 'pending')" 
                                            class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors"
                                            title="Tunda">
                                            <i class="fas fa-clock"></i>
                                        </button>
                                        @endif

                                        <!-- Tombol Hapus -->
                                        <button onclick="deleteComment({{ $comment->id_comment }}, this)" 
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-comments text-4xl text-gray-300 mb-4"></i>
                                        <p class="text-lg font-medium text-gray-900">Belum ada komentar</p>
                                        <p class="text-gray-600 mt-1">Komentar dari user akan muncul di sini</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if(method_exists($comments, 'links'))
                <div class="mt-6 flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan {{ $comments->firstItem() }} - {{ $comments->lastItem() }} dari {{ $comments->total() }} komentar
                    </div>
                    <div class="flex gap-2">
                        {{ $comments->links() }}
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
        const rows = document.querySelectorAll('#commentsTable tr');
        
        rows.forEach(row => {
            const content = row.getAttribute('data-content');
            if (content && content.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Change status function
    async function changeStatus(commentId, status) {
        const statusText = {
            'approved': 'setujui',
            'rejected': 'tolak', 
            'pending': 'tunda'
        };

        if (confirm(`Yakin ingin ${statusText[status]} komentar ini?`)) {
            try {
                const response = await fetch(`/admin/comments/${commentId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: status })
                });

                const data = await response.json();
                
                if (data.success) {
                    showMessage(data.message, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showMessage('Gagal mengubah status: ' + data.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Terjadi kesalahan saat mengubah status', 'error');
            }
        }
    }

    // Delete comment function dengan AJAX
    async function deleteComment(commentId, button) {
        if (confirm('Yakin ingin menghapus komentar ini? Tindakan ini tidak dapat dibatalkan.')) {
            try {
                // Show loading state
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                button.disabled = true;

                const response = await fetch(`/admin/comments/${commentId}`, {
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
                        updateStats();
                    }, 500);
                } else {
                    showMessage('Gagal menghapus komentar: ' + data.message, 'error');
                    // Reset button
                    button.innerHTML = originalHTML;
                    button.disabled = false;
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Terjadi kesalahan saat menghapus komentar', 'error');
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

    // Function to update stats (optional)
    function updateStats() {
        // You can implement real-time stats update here if needed
        setTimeout(() => {
            location.reload();
        }, 1500);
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

        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
@endsection