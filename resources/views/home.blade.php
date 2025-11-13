@extends('layouts.app')

@section('title', 'MeHeal - Your Mental Wellness Companion')

@section('content')
<div class="relative overflow-hidden">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28">
        <div class="text-center max-w-4xl mx-auto">
            <div class="inline-flex items-center space-x-2 bg-mint-100 rounded-full px-4 py-2 mb-6 animate-pulse">
                <svg class="w-5 h-5 text-mint-600" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <span class="text-mint-700 font-medium text-sm">Your journey to inner peace starts here</span>
            </div>

            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                Nurture Your Mind,<br>
                <span class="bg-gradient-to-r from-mint-600 to-lavender-600 bg-clip-text text-transparent">Embrace Your Journey</span>
            </h1>

            <p class="text-xl text-gray-600 mb-10 leading-relaxed max-w-2xl mx-auto">
                Discover mindful insights, practical wellness tips, and inspiring stories to support your mental health journey. You're not alone.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('posts.index') }}" class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-mint-500 to-mint-600 text-white font-semibold rounded-xl hover:from-mint-600 hover:to-mint-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                    Explore Articles
                </a>
                <a href="{{ route('newsletter.subscribe.view') }}" class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-mint-500 to-mint-600 text-white font-semibold rounded-xl hover:from-mint-600 hover:to-mint-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                    Subscribe
                </a>
            </div>
        </div>

        <div class="absolute top-0 left-0 w-96 h-96 bg-mint-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-lavender-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        <!--<div class="absolute bottom-0 left-1/2 w-96 h-96 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>-->
    </div>
</div>

<div id="latest" class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Latest Articles</h2>
        <p class="text-gray-600 text-lg">Fresh perspectives on mental wellness and self-care</p>
    </div>

    @if($latestPosts->count() > 0)
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
        @foreach($latestPosts as $post)
            <x-post-card :post="$post" />
        @endforeach
    </div>

    <div class="text-center">
        <a href="{{ route('posts.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-mint-500 to-lavender-500 text-white font-semibold rounded-xl hover:from-mint-600 hover:to-lavender-600 transform hover:scale-105 transition-all duration-300 shadow-lg">
            View All Articles
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
        </a>
    </div>
    @else
    <div class="text-center py-16">
        <svg class="w-24 h-24 mx-auto text-mint-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <p class="text-gray-500 text-lg">No articles yet. Check back soon!</p>
    </div>
    @endif
</div>

<style>
@keyframes blob {
    0% { transform: translate(0px, 0px) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
    100% { transform: translate(0px, 0px) scale(1); }
}
.animate-blob {
    animation: blob 7s infinite;
}
.animation-delay-2000 {
    animation-delay: 2s;
}
.animation-delay-4000 {
    animation-delay: 4s;
}
</style>
@endsection
