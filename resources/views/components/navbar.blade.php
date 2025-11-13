<nav class="bg-white/80 backdrop-blur-md border-b border-mint-100 sticky top-0 z-50 shadow-sm">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('home') }}" class="flex items-center space-x-2 group">
                <div class="w-10 h-10 bg-gradient-to-br from-mint-400 to-lavender-400 rounded-full flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-mint-600 to-lavender-600 bg-clip-text text-transparent">MeHeal</span>
            </a>

            <div class="flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-mint-600 font-medium transition-colors duration-200 {{ request()->routeIs('home') ? 'text-mint-600' : '' }}">
                    Home
                </a>
                <a href="{{ route('posts.index') }}" class="text-gray-700 hover:text-mint-600 font-medium transition-colors duration-200 {{ request()->routeIs('posts.*') ? 'text-mint-600' : '' }}">
                    Blog
                </a>
            </div>
        </div>
    </div>
</nav>
