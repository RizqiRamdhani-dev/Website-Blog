<div class="comment-card bg-gray-50 rounded-2xl p-6" id="comment-{{ $comment->id_comment }}">
    <div class="flex items-start gap-4">
        <div
            class="w-12 h-12 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-full flex items-center justify-center text-white font-bold">
            {{ substr($comment->user->name, 0, 2) }}
        </div>
        <div class="flex-1">
            <div class="flex items-center justify-between mb-2">
                <div>
                    <h4 class="font-semibold text-gray-900">{{ $comment->user->name }}</h4>
                    <p class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                </div>
                @auth
                    <button
                        class="comment-like-btn flex items-center gap-1 text-gray-500 {{ $comment->likes->contains('user_id', Auth::id()) ? 'liked' : '' }}"
                        data-comment-id="{{ $comment->id_comment }}">
                        <i class="far fa-thumbs-up"></i>
                        <span class="comment-like-count">{{ $comment->likes->count() }}</span>
                    </button>
                @endauth
            </div>
            <p class="text-gray-700 mb-3">{{ $comment->content }}</p>
            <div class="flex items-center gap-4 text-sm">
                @auth
                    <button class="reply-btn flex items-center gap-1 text-gray-500 hover:text-purple-600"
                        data-comment-id="{{ $comment->id_comment }}">
                        <i class="far fa-comment"></i>
                        <span>Balas</span>
                    </button>
                @endauth
            </div>

            <!-- Reply Form -->
            @auth
                <div class="reply-form" id="reply-form-{{ $comment->id_comment }}">
                    <div class="mt-4 p-4 bg-white rounded-lg border border-gray-200">
                        <textarea id="reply-text-{{ $comment->id_comment }}" placeholder="Tulis balasan..."
                            class="w-full h-20 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors resize-none"></textarea>
                        <div class="flex justify-end gap-2 mt-2">
                            <button type="button"
                                class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                                onclick="document.getElementById('reply-form-{{ $comment->id_comment }}').classList.remove('active')">
                                Batal
                            </button>
                            <button type="button"
                                class="submit-reply px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors"
                                data-comment-id="{{ $comment->id_comment }}">
                                Kirim Balasan
                            </button>
                        </div>
                    </div>
                </div>
            @endauth

            <!-- Replies -->
            @if($comment->replies->count() > 0)
                <div class="mt-4 space-y-4 ml-4 border-l-2 border-purple-200 pl-4">
                    @foreach($comment->replies as $reply)
                        @include('partials.comment', ['comment' => $reply])
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>