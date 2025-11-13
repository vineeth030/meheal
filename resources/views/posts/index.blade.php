@extends('layouts.app')

@section('title', 'Blog - MeHeal')

@section('content')
<div class="bg-gradient-to-r from-mint-100 via-mint-50 to-lavender-100 py-16 border-b border-mint-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl font-bold text-gray-900 mb-4">Mental Wellness Blog</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
            Explore articles, tips, and resources to support your mental health journey
        </p>
    </div>
</div>

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
    @if($posts->count() > 0)
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
        @foreach($posts as $post)
            <x-post-card :post="$post" />
        @endforeach
    </div>

    <div class="flex justify-center">
        {{ $posts->links() }}
    </div>
    @else
    <div class="text-center py-20">
        <svg class="w-32 h-32 mx-auto text-mint-200 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <h2 class="text-2xl font-bold text-gray-700 mb-2">No articles yet</h2>
        <p class="text-gray-500 text-lg">Check back soon for new content!</p>
    </div>
    @endif
</div>

<style>
.pagination {
    @apply flex items-center space-x-2;
}
.pagination a,
.pagination span {
    @apply px-4 py-2 rounded-lg border border-mint-200 text-gray-700 hover:bg-mint-50 hover:border-mint-300 transition-all duration-200;
}
.pagination .active span {
    @apply bg-gradient-to-r from-mint-500 to-mint-600 text-white border-mint-500;
}
.pagination .disabled span {
    @apply text-gray-400 cursor-not-allowed hover:bg-transparent;
}
</style>
@endsection
