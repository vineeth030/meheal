<footer class="bg-gradient-to-br from-mint-50 to-lavender-50 border-t border-mint-100 mt-20">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-mint-400 to-lavender-400 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-mint-600 to-lavender-600 bg-clip-text text-transparent">MeHeal</span>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Your companion for mental wellness and mindful living. Discover insights, tips, and stories to nurture your inner peace.
                </p>
            </div>

            <div>
                <h3 class="font-semibold text-gray-800 mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-mint-600 transition-colors duration-200 text-sm">Home</a></li>
                    <li><a href="{{ route('posts.index') }}" class="text-gray-600 hover:text-mint-600 transition-colors duration-200 text-sm">Blog</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-gray-800 mb-4">Support</h3>
                <p class="text-gray-600 text-sm mb-2">
                    If you or someone you know needs help, please reach out to a mental health professional.
                </p>
                <p class="text-mint-600 font-medium text-sm">
                    988 - Suicide & Crisis Lifeline
                </p>
            </div>
        </div>

        <div class="border-t border-mint-100 mt-8 pt-8 text-center">
            <p class="text-gray-500 text-sm">
                &copy; {{ date('Y') }} MeHeal. All rights reserved. Made with care for your wellbeing.
            </p>
        </div>
    </div>
</footer>
