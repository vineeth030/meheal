@props(['post'])

<article class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group border border-mint-100/50">
    @if($post->cover_image)
    <div class="h-48 overflow-hidden">
        <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
    </div>
    @else
    <div class="h-48 bg-gradient-to-br from-mint-100 via-mint-50 to-lavender-100 flex items-center justify-center">
        <svg class="w-16 h-16 text-mint-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
        </svg>
    </div>
    @endif

    <div class="p-6">
        <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
            <span class="flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                {{ $post->author }}
            </span>
            <span class="flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                {{ $post->published_at->format('M d, Y') }}
            </span>
        </div>

        <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-mint-600 transition-colors duration-200 line-clamp-2">
            {{ $post->title }}
        </h3>

        <p class="text-gray-600 mb-4 line-clamp-3 leading-relaxed">
            {{ $post->excerpt }}
        </p>

        <a href="{{ route('posts.show', $post->slug) }}" class="inline-flex items-center text-mint-600 font-semibold hover:text-mint-700 transition-colors duration-200 group">
            Read more
            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>
</article>
