@extends('layouts.app')

@section('title', 'MeHeal - Your Mental Wellness Companion')

@section('content')
<div class="relative overflow-hidden">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white/70 backdrop-blur-lg p-8 rounded-2xl shadow-xl border border-white/40 max-w-xl mx-auto">
            <h2 class="text-3xl text-center font-bold text-gray-800 mb-4">Join Our Newsletter</h2>
            <p class="text-gray-600 text-center  mb-8">
                Stay updated with mental wellness tips, new articles, and mindful practices.  
                You can unsubscribe anytime.
            </p>

            <form action="{{ route('newsletter.subscribe.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-left text-gray-700 font-semibold mb-1">Name</label>
                    <input 
                        type="text" 
                        name="name"
                        required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-mint-500 focus:border-mint-500 outline-none"
                        placeholder="Your name"
                    >
                </div>

                <div>
                    <label class="block text-left text-gray-700 font-semibold mb-1">Email</label>
                    <input 
                        type="email" 
                        name="email"
                        required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-mint-500 focus:border-mint-500 outline-none"
                        placeholder="you@example.com"
                    >
                </div>

                <div class="mt-8">
                    <button 
                    type="submit" 
                    class="w-full py-3 inline-flex items-center justify-center px-8 bg-gradient-to-r from-mint-500 to-mint-600 text-white font-semibold rounded-xl hover:from-mint-600 hover:to-mint-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl"
                >
                    Subscribe
                </button>
                </div>

                <p class="text-sm text-center  text-gray-500">
                    Newsletters will be sent to your email. You may unsubscribe anytime with one click.
                </p>
            </form>
        </div>

        </div>

        <div class="absolute top-0 left-0 w-96 h-96 bg-mint-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-lavender-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
    </div>
</div>

<style>
</style>
@endsection
