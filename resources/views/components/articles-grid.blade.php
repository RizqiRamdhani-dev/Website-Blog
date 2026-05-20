@if($articles->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="articlesGrid">
        @foreach($articles as $article)
            <article class="article-card bg-white rounded-2xl shadow-sm overflow-hidden fade-in"
                data-category="{{ Str::slug($article->category->name ?? 'uncategorized') }}"
                data-date="{{ $article->created_at->format('Y-m-d') }}">

                @if($article->thumbnail)
                    <div class="h-40 bg-cover bg-center"
                        style="background-image: url('{{ asset('storage/' . $article->thumbnail) }}')"></div>
                @else
                    <div class="h-40 bg-gradient-to-br from-purple-400 to-indigo-500 flex items-center justify-center">
                        <i class="fas fa-newspaper text-white text-4xl"></i>
                    </div>
                @endif

                <div class="p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="badge">{{ $article->category->name ?? 'No Category' }}</span>
                        <span class="text-sm text-gray-500">• {{ $article->created_at->diffForHumans() }}</span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 hover:text-purple-600 cursor-pointer">
                        <a href="{{ route('article.show', $article->id_article) }}">
                            {{ $article->title }}
                        </a>
                    </h3>

                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        {{ Str::limit(strip_tags($article->content), 100) }}
                    </p>

                    <div class="flex items-center justify-between text-sm text-gray-500">
                        <div class="flex items-center gap-2">
                            @if($article->user->profile_image && $article->user->profile_image !== 'images/default.png')
                                <div class="w-6 h-6 bg-cover bg-center rounded-full"
                                    style="background-image: url('{{ asset('storage/' . $article->user->profile_image) }}')">
                                </div>
                            @else
                                <div class="author-avatar bg-gradient-to-br from-blue-400 to-purple-500"
                                    style="width: 24px; height: 24px; font-size: 0.75rem;">
                                    {{ substr($article->user->name, 0, 2) }}
                                </div>
                            @endif
                            <span>{{ $article->user->name }}</span>
                        </div>
                        <span class="flex items-center gap-1">
                            <i class="far fa-clock"></i>
                            {{ ceil(str_word_count(strip_tags($article->content)) / 200) }} min
                        </span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    @if($articles->hasMorePages())
        <div class="text-center mt-8">
            <button class="load-more-btn" id="loadMoreBtn" data-next-page="{{ $articles->currentPage() + 1 }}">
                <i class="fas fa-sync-alt mr-2"></i>
                Muat Lebih Banyak
            </button>
        </div>
    @endif

@else
    <div class="text-center py-12">
        <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
        <p class="text-lg font-medium text-gray-900">Tidak ada artikel ditemukan</p>
        <p class="text-gray-600 mt-1">
            @if(request()->has('q') && !empty(request()->q))
                Tidak ada hasil untuk "{{ request()->q }}"
            @else
                Belum ada artikel yang dipublikasi
            @endif
        </p>
    </div>
@endif