@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">My Posts</h1>
        <a href="{{ route('posts.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Create Post
        </a>
    </div>

    @if ($posts->isEmpty())
        <div class="bg-gray-100 rounded-lg p-8 text-center">
            <p class="text-gray-700 text-lg">You haven't created any posts yet.</p>
            <a href="{{ route('posts.create') }}" class="text-blue-600 hover:text-blue-800 font-semibold mt-2 inline-block">
                Create your first post
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($posts as $post)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h2 class="text-2xl font-bold">
                                <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:text-blue-800">
                                    {{ $post->title }}
                                </a>
                            </h2>
                            <span class="inline-block px-3 py-1 text-sm rounded-full {{ $post->is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $post->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>

                        <p class="text-gray-600 text-sm mb-4">{{ $post->created_at->format('M d, Y H:i') }}</p>

                        <p class="text-gray-700 mb-4 line-clamp-3">
                            {{ Str::limit($post->Content, 150) }}
                        </p>

                        <div class="flex justify-between items-center border-t pt-4">
                            <div class="flex gap-6 text-gray-600">
                                <span class="flex items-center gap-2">
                                    <i class="far fa-heart"></i>
                                    <span>{{ $post->getLikesCount() }}</span>
                                </span>
                                <span class="flex items-center gap-2">
                                    <i class="far fa-comment"></i>
                                    <span>{{ $post->getCommentsCount() }}</span>
                                </span>
                            </div>
                        </div>

                        <div class="flex gap-2 mt-4">
                            <a href="{{ route('posts.edit', $post) }}" class="flex-1 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">
                                Edit
                            </a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure?')">
                                    Delete
                                </button>
                            </form>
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
@endsection
