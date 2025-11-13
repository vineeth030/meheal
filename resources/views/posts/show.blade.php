@extends('layouts.app')

@section('title', $post->title . ' - MeHeal')

@section('content')
<article class="py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <a href="{{ route('posts.index') }}" class="inline-flex items-center text-mint-600 hover:text-mint-700 font-medium mb-8 group">
                <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Blog
            </a>

            <div class="mb-8">
                <div class="flex items-center space-x-4 text-sm text-gray-500 mb-4">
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
                        {{ $post->published_at->format('F d, Y') }}
                    </span>
                </div>

                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                    {{ $post->title }}
                </h1>

                <p class="text-xl text-gray-600 leading-relaxed italic border-l-4 border-mint-400 pl-6 py-2 bg-mint-50/50 rounded-r-lg">
                    {{ $post->excerpt }}
                </p>
            </div>

            @if($post->cover_image)
            <div class="mb-12 rounded-2xl overflow-hidden shadow-2xl">
                <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}" class="w-full h-auto">
            </div>
            @endif

            <div class="prose prose-lg max-w-none mb-16">
                <div class="text-gray-700 leading-relaxed space-y-6">
                    {!! nl2br(e($post->body)) !!}
                </div>
            </div>

            <div class="border-t border-mint-100 pt-8 mb-16">
                <div class="bg-gradient-to-r from-mint-50 to-lavender-50 rounded-2xl p-8 border border-mint-100">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-16 h-16 bg-gradient-to-br from-mint-400 to-lavender-400 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Written by {{ $post->author }}</h3>
                            <p class="text-gray-600">
                                Passionate about mental wellness and helping others find their path to inner peace.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            @if($relatedPosts->count() > 0)
            <div class="border-t border-mint-100 pt-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">Related Articles</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    @foreach($relatedPosts as $relatedPost)
                        <x-post-card :post="$relatedPost" />
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</article>

<style>
.prose {
    @apply text-gray-700;
}
.prose p {
    @apply mb-6 leading-relaxed;
}
.prose h2 {
    @apply text-2xl font-bold text-gray-900 mt-12 mb-4;
}
.prose h3 {
    @apply text-xl font-bold text-gray-900 mt-8 mb-3;
}
.prose ul, .prose ol {
    @apply ml-6 mb-6 space-y-2;
}
.prose li {
    @apply leading-relaxed;
}
.prose strong {
    @apply font-semibold text-gray-900;
}
.prose blockquote {
    @apply border-l-4 border-mint-400 pl-6 italic text-gray-600 my-6;
}
</style>
@endsection
