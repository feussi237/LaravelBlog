@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Post Header -->
        <article class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
            <div class="p-8">
                <h1 class="text-4xl font-bold mb-4">{{ $post->title }}</h1>
                
                <div class="flex items-center justify-between border-b pb-4 mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr($post->user->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-bold text-lg">{{ $post->user->name }}</p>
                            <p class="text-gray-600 text-sm">{{ $post->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>

                    @auth
                        @if (auth()->id() === $post->user_id)
                            <div class="flex gap-2">
                                <a href="{{ route('posts.edit', $post) }}" class="bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded">
                                    Edit
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white py-2 px-4 rounded" onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>

                <div class="prose prose-lg max-w-none mb-8">
                    {!! nl2br(e($post->Content)) !!}
                </div>

                <!-- Post Actions -->
                <div class="flex justify-between items-center border-t pt-6 mb-8">
                    <div class="flex gap-8 text-gray-600">
                        <!-- Like Button -->
                        <button class="flex items-center gap-2 hover:text-red-500 transition like-toggle-btn" data-post-id="{{ $post->id }}">
                            <i class="far fa-heart text-2xl"></i>
                            <span class="like-count font-bold">{{ $post->getLikesCount() }}</span>
                        </button>

                        <!-- Comment Count -->
                        <div class="flex items-center gap-2">
                            <i class="far fa-comment text-2xl"></i>
                            <span class="comment-count font-bold">{{ $post->getCommentsCount() }}</span>
                        </div>

                        <!-- Share Button -->
                        <button class="flex items-center gap-2 hover:text-blue-500 transition share-btn" data-post-id="{{ $post->id }}">
                            <i class="far fa-share-square text-2xl"></i>
                            <span>Share</span>
                        </button>
                    </div>
                </div>

                <!-- Share Modal -->
                <div id="shareModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
                        <h2 class="text-2xl font-bold mb-4">Share this post</h2>
                        <div class="flex gap-4 mb-4">
                            <a id="twitterShare" target="_blank" class="flex-1 bg-blue-400 hover:bg-blue-500 text-white py-2 px-4 rounded text-center">
                                <i class="fab fa-twitter mr-2"></i>Twitter
                            </a>
                            <a id="facebookShare" target="_blank" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded text-center">
                                <i class="fab fa-facebook mr-2"></i>Facebook
                            </a>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Copy link:</label>
                            <div class="flex gap-2">
                                <input type="text" id="shareLink" readonly class="flex-1 px-3 py-2 border border-gray-300 rounded" value="{{ route('posts.show', $post) }}">
                                <button onclick="copyToClipboard()" class="bg-gray-500 hover:bg-gray-700 text-white py-2 px-4 rounded">
                                    Copy
                                </button>
                            </div>
                        </div>
                        <button onclick="document.getElementById('shareModal').classList.add('hidden')" class="w-full bg-gray-300 hover:bg-gray-400 py-2 rounded">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </article>

        <!-- Comments Section -->
        <section class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold mb-6">Comments ({{ $post->getCommentsCount() }})</h2>

            @auth
                <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-8">
                    @csrf
                    <div class="mb-4">
                        <textarea name="comment" rows="4" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Write a comment..." required></textarea>
                    </div>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Post Comment
                    </button>
                </form>
            @endauth

            @if ($post->comments->isEmpty())
                <p class="text-gray-600 text-center py-8">No comments yet. Be the first to comment!</p>
            @else
                <div class="space-y-6">
                    @foreach ($post->comments as $comment)
                        <div class="border-l-4 border-blue-500 pl-4 py-2">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center text-white font-bold">
                                        {{ substr($comment->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold">{{ $comment->user->name }}</p>
                                        <p class="text-gray-600 text-sm">{{ $comment->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>

                                @auth
                                    @if (auth()->id() === $comment->user_id)
                                        <div class="flex gap-2">
                                            <button class="edit-comment text-blue-500 hover:text-blue-700" data-comment-id="{{ $comment->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Delete comment?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                            <p class="text-gray-800 mt-2">{{ $comment->comment }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Like button functionality
        const likeBtn = document.querySelector('.like-toggle-btn');
        if (likeBtn) {
            likeBtn.addEventListener('click', function() {
                @auth
                    const postId = this.dataset.postId;
                    const likeCount = this.querySelector('.like-count');
                    
                    fetch(`/posts/${postId}/likes/toggle`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        likeCount.textContent = data.likes_count;
                        const icon = this.querySelector('i');
                        if (data.liked) {
                            icon.classList.remove('far');
                            icon.classList.add('fas', 'text-red-500');
                        } else {
                            icon.classList.add('far');
                            icon.classList.remove('fas', 'text-red-500');
                        }
                    });
                @else
                    window.location.href = '{{ route("login") }}';
                @endauth
            });
        }

        // Share button functionality
        const shareBtn = document.querySelector('.share-btn');
        if (shareBtn) {
            shareBtn.addEventListener('click', function() {
                const modal = document.getElementById('shareModal');
                const postId = this.dataset.postId;
                const shareUrl = `{{ route('posts.show', ['post' => ':postId']) }}`.replace(':postId', postId);
                const shareText = encodeURIComponent('{{ $post->title }}');
                
                document.getElementById('twitterShare').href = `https://twitter.com/intent/tweet?url=${encodeURIComponent(shareUrl)}&text=${shareText}`;
                document.getElementById('facebookShare').href = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(shareUrl)}`;
                document.getElementById('shareLink').value = shareUrl;
                
                modal.classList.remove('hidden');
            });
        }
    });

    function copyToClipboard() {
        const shareLink = document.getElementById('shareLink');
        shareLink.select();
        document.execCommand('copy');
        alert('Link copied to clipboard!');
    }
</script>
@endpush

@endsection
