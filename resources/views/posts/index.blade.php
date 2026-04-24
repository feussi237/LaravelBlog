@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold">Posts</h1>
        @auth
            <a href="{{ route('posts.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Create Post
            </a>
        @endauth
    </div>

    @if ($posts->isEmpty())
        <div class="bg-gray-100 rounded-lg p-8 text-center">
            <p class="text-gray-700 text-lg">No posts yet. Be the first to create one!</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($posts as $post)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="p-6">
                        <h2 class="text-2xl font-bold mb-2">
                            <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:text-blue-800">
                                {{ $post->title }}
                            </a>
                        </h2>
                        
                        <div class="flex items-center text-gray-600 mb-4">
                            <span>By <strong>{{ $post->user->name }}</strong></span>
                            <span class="mx-2">•</span>
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                        </div>

                        <p class="text-gray-700 mb-4 line-clamp-3">
                            {{ Str::limit($post->Content, 150) }}
                        </p>

                        <div class="flex justify-between items-center border-t pt-4">
                            <div class="flex gap-6 text-gray-600">
                                <span class="flex items-center gap-2 cursor-pointer like-btn" data-post-id="{{ $post->id }}">
                                    <i class="far fa-heart"></i>
                                    <span class="like-count">{{ $post->getLikesCount() }}</span>
                                </span>
                                <span class="flex items-center gap-2">
                                    <i class="far fa-comment"></i>
                                    <span>{{ $post->getCommentsCount() }}</span>
                                </span>
                            </div>
                            <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                Read More →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const likeBtns = document.querySelectorAll('.like-btn');
        
        likeBtns.forEach(btn => {
            btn.addEventListener('click', function() {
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
                        if (data.liked) {
                            this.classList.add('text-red-500');
                        } else {
                            this.classList.remove('text-red-500');
                        }
                    });
                @else
                    window.location.href = '{{ route("login") }}';
                @endauth
            });
        });
    });
</script>
@endpush

@endsection
