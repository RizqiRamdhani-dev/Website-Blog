@extends('admin.layout')

@section('content')
    <div class="main-content flex-1 flex flex-col" id="mainContent">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm border-b border-gray-100 z-20">
            <div class="flex items-center justify-between p-6">
                <div class="flex items-center gap-4">
                    <h2 class="text-2xl font-display font-bold text-gray-900">Manajemen Artikel</h2>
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
                            <p class="text-sm text-gray-600">Total Artikel</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalArticles ?? 0 }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Dipublikasi</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $publishedArticles ?? 0 }}</p>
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
                            <p class="text-sm text-gray-600">Draft</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $draftArticles ?? 0 }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-edit text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Terjadwal</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $scheduledArticles ?? 0 }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Articles Table -->
            <div class="chart-container bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Daftar Artikel</h3>
                    <div class="flex gap-4">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                            <input type="text" id="searchInput"
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 w-64"
                                placeholder="Cari artikel...">
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Artikel
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Kategori
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Penulis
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
                        <tbody class="divide-y divide-gray-200" id="articlesTable">
                            @forelse($articles as $article)
                            <tr class="hover:bg-gray-50 transition-colors" data-title="{{ strtolower($article->title) }}">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($article->thumbnail)
                                        <div class="w-10 h-10 bg-cover bg-center rounded-lg" 
                                             style="background-image: url('{{ asset('storage/' . $article->thumbnail) }}')">
                                        </div>
                                        @else
                                        <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-newspaper text-white text-sm"></i>
                                        </div>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <p class="font-medium text-gray-900 truncate max-w-xs">{{ $article->title }}</p>
                                            <p class="text-sm text-gray-500 truncate max-w-xs">{{ Str::limit(strip_tags($article->content), 50) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-900">{{ $article->category->name ?? 'No Category' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xs font-medium">
                                            {{ substr($article->user->name ?? 'UU', 0, 2) }}
                                        </div>
                                        <span class="text-sm text-gray-900">{{ $article->user->name ?? 'Unknown User' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'published' => 'bg-green-100 text-green-800',
                                            'draft' => 'bg-yellow-100 text-yellow-800',
                                            'scheduled' => 'bg-blue-100 text-blue-800'
                                        ];
                                        $statusIcons = [
                                            'published' => 'fa-check-circle',
                                            'draft' => 'fa-edit',
                                            'scheduled' => 'fa-clock'
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$article->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        <i class="fas {{ $statusIcons[$article->status] ?? 'fa-question' }} text-xs"></i>
                                        {{ ucfirst($article->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                        {{ $article->created_at->format('d M Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $article->created_at->format('H:i') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <!-- Tombol Publikasikan (hanya untuk draft/scheduled) -->
                                        @if($article->status !== 'published')
                                            <button onclick="changeStatus({{ $article->id_article }}, 'published')" 
                                                class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                                title="Publikasikan">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif

                                        <!-- Tombol Jadikan Draft (hanya untuk published/scheduled) -->
                                        @if($article->status !== 'draft')
                                        <button onclick="changeStatus({{ $article->id_article }}, 'draft')" 
                                            class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors"
                                            title="Jadikan Draft">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @endif

                                        <!-- Tombol Terjadwalkan (hanya untuk draft/published) -->
                                        @if($article->status !== 'scheduled')
                                        <button onclick="changeStatus({{ $article->id_article }}, 'scheduled')" 
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="Jadwalkan">
                                            <i class="fas fa-clock"></i>
                                        </button>
                                        @endif

                                        <!-- Tombol Hapus dengan AJAX -->
                                        <button onclick="deleteArticle({{ $article->id_article }}, this)" 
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
                                        <i class="fas fa-newspaper text-4xl text-gray-300 mb-4"></i>
                                        <p class="text-lg font-medium text-gray-900">Belum ada artikel</p>
                                        <p class="text-gray-600 mt-1">Artikel yang dibuat akan muncul di sini</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if(method_exists($articles, 'links'))
                <div class="mt-6 flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan {{ $articles->firstItem() }} - {{ $articles->lastItem() }} dari {{ $articles->total() }} artikel
                    </div>
                    <div class="flex gap-2">
                        {{ $articles->links() }}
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
        const rows = document.querySelectorAll('#articlesTable tr');
        
        rows.forEach(row => {
            const title = row.getAttribute('data-title');
            if (title && title.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Change status function
    async function changeStatus(articleId, status) {
        const statusText = {
            'published': 'publikasikan',
            'draft': 'jadikan draft', 
            'scheduled': 'jadwalkan'
        };

        if (confirm(`Yakin ingin ${statusText[status]} artikel ini?`)) {
            try {
                const response = await fetch(`/admin/articles/${articleId}/status`, {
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

    // Delete article function dengan AJAX
    async function deleteArticle(articleId, button) {
        if (confirm('Yakin ingin menghapus artikel ini? Tindakan ini tidak dapat dibatalkan.')) {
            try {
                // Show loading state
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                button.disabled = true;

                const response = await fetch(`/admin/articles/${articleId}`, {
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
                        // Update stats if needed
                        updateStats();
                    }, 500);
                } else {
                    showMessage('Gagal menghapus artikel: ' + data.message, 'error');
                    // Reset button
                    button.innerHTML = originalHTML;
                    button.disabled = false;
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Terjadi kesalahan saat menghapus artikel', 'error');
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

    // Function to update stats (optional - bisa diisi jika mau update realtime)
    function updateStats() {
        // You can implement real-time stats update here if needed
        // For now, we'll just reload the page after delete to refresh stats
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
    </style>
@endsection