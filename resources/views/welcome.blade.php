@extends('layouts.app')

@section('title', __('message.site_title'))

@section('content')
    <!-- Hero Section -->
    <section class="container mx-auto px-4 py-8">
        <div class="relative h-96 rounded-xl overflow-hidden">
            <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=1200&h=600&fit=crop" alt="Featured News"
                class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end">
                <div class="p-8 text-white">
                    <span class="bg-red-600 px-3 py-1 rounded-full text-sm font-semibold"
                        x-text="translations[locale].breaking_news"></span>
                    <h2 class="text-4xl font-bold mt-4" x-text="translations[locale].hero_title"></h2>
                    <p class="mt-2 text-gray-200" x-text="translations[locale].hero_description"></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest News Section -->
    <section class="container mx-auto px-4 py-12">
        <h2 :class="darkMode ? 'text-white' : 'text-gray-900'" class="text-3xl font-bold mb-8"
            x-text="translations[locale].latest_news"></h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- News Card 1 -->
            <article :class="darkMode ? 'bg-gray-800' : 'bg-white'"
                class="rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?w=400&h=250&fit=crop"
                    alt="Technology News" class="w-full h-48 object-cover">
                <div class="p-6">
                    <span :class="darkMode ? 'text-blue-400' : 'text-blue-600'" class="text-sm font-semibold"
                        x-text="translations[locale].categories[0]"></span>
                    <h3 :class="darkMode ? 'text-white' : 'text-gray-900'" class="text-xl font-bold mt-2 mb-3"
                        x-text="translations[locale].news1_title"></h3>
                    <p :class="darkMode ? 'text-gray-400' : 'text-gray-600'" class="text-sm mb-4"
                        x-text="translations[locale].news1_excerpt"></p>
                    <div class="flex justify-between items-center">
                        <span :class="darkMode ? 'text-gray-500' : 'text-gray-500'" class="text-xs">2 <span
                                x-text="translations[locale].hours_ago"></span></span>
                        <a href="{{ route('news.show', 'ai-revolution') }}"
                            :class="darkMode ? 'text-blue-400' : 'text-blue-600'"
                            class="text-sm font-semibold hover:underline" x-text="translations[locale].read_more"></a>
                    </div>
                </div>
            </article>

            <!-- News Card 2 -->
            <article :class="darkMode ? 'bg-gray-800' : 'bg-white'"
                class="rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=400&h=250&fit=crop"
                    alt="Sports News" class="w-full h-48 object-cover">
                <div class="p-6">
                    <span :class="darkMode ? 'text-green-400' : 'text-green-600'" class="text-sm font-semibold"
                        x-text="translations[locale].categories[1]"></span>
                    <h3 :class="darkMode ? 'text-white' : 'text-gray-900'" class="text-xl font-bold mt-2 mb-3"
                        x-text="translations[locale].news2_title"></h3>
                    <p :class="darkMode ? 'text-gray-400' : 'text-gray-600'" class="text-sm mb-4"
                        x-text="translations[locale].news2_excerpt"></p>
                    <div class="flex justify-between items-center">
                        <span :class="darkMode ? 'text-gray-500' : 'text-gray-500'" class="text-xs">5 <span
                                x-text="translations[locale].hours_ago"></span></span>
                        <a href="{{ route('news.index') }}" :class="darkMode ? 'text-blue-400' : 'text-blue-600'"
                            class="text-sm font-semibold hover:underline" x-text="translations[locale].read_more"></a>
                    </div>
                </div>
            </article>

            <!-- News Card 3 -->
            <article :class="darkMode ? 'bg-gray-800' : 'bg-white'"
                class="rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?w=400&h=250&fit=crop"
                    alt="Business News" class="w-full h-48 object-cover">
                <div class="p-6">
                    <span :class="darkMode ? 'text-purple-400' : 'text-purple-600'" class="text-sm font-semibold"
                        x-text="translations[locale].categories[2]"></span>
                    <h3 :class="darkMode ? 'text-white' : 'text-gray-900'" class="text-xl font-bold mt-2 mb-3"
                        x-text="translations[locale].news3_title"></h3>
                    <p :class="darkMode ? 'text-gray-400' : 'text-gray-600'" class="text-sm mb-4"
                        x-text="translations[locale].news3_excerpt"></p>
                    <div class="flex justify-between items-center">
                        <span :class="darkMode ? 'text-gray-500' : 'text-gray-500'" class="text-xs">8 <span
                                x-text="translations[locale].hours_ago"></span></span>
                        <a href="{{ route('news.show', 'markets-growth') }}"
                            :class="darkMode ? 'text-blue-400' : 'text-blue-600'"
                            class="text-sm font-semibold hover:underline" x-text="translations[locale].read_more"></a>
                    </div>
                </div>
            </article>

            <!-- News Card 4 -->
            <article :class="darkMode ? 'bg-gray-800' : 'bg-white'"
                class="rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=400&h=250&fit=crop"
                    alt="Entertainment News" class="w-full h-48 object-cover">
                <div class="p-6">
                    <span :class="darkMode ? 'text-pink-400' : 'text-pink-600'" class="text-sm font-semibold"
                        x-text="translations[locale].categories[3]"></span>
                    <h3 :class="darkMode ? 'text-white' : 'text-gray-900'" class="text-xl font-bold mt-2 mb-3"
                        x-text="translations[locale].news4_title"></h3>
                    <p :class="darkMode ? 'text-gray-400' : 'text-gray-600'" class="text-sm mb-4"
                        x-text="translations[locale].news4_excerpt"></p>
                    <div class="flex justify-between items-center">
                        <span :class="darkMode ? 'text-gray-500' : 'text-gray-500'" class="text-xs">12 <span
                                x-text="translations[locale].hours_ago"></span></span>
                        <a href="{{ route('news.show', 'film-festival') }}"
                            :class="darkMode ? 'text-blue-400' : 'text-blue-600'"
                            class="text-sm font-semibold hover:underline" x-text="translations[locale].read_more"></a>
                    </div>
                </div>
            </article>

            <!-- News Card 5 -->
            <article :class="darkMode ? 'bg-gray-800' : 'bg-white'"
                class="rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1532619675605-1ede6c2ed2b0?w=400&h=250&fit=crop"
                    alt="Health News" class="w-full h-48 object-cover">
                <div class="p-6">
                    <span :class="darkMode ? 'text-red-400' : 'text-red-600'" class="text-sm font-semibold"
                        x-text="translations[locale].categories[4]"></span>
                    <h3 :class="darkMode ? 'text-white' : 'text-gray-900'" class="text-xl font-bold mt-2 mb-3"
                        x-text="translations[locale].news5_title"></h3>
                    <p :class="darkMode ? 'text-gray-400' : 'text-gray-600'" class="text-sm mb-4"
                        x-text="translations[locale].news5_excerpt"></p>
                    <div class="flex justify-between items-center">
                        <span :class="darkMode ? 'text-gray-500' : 'text-gray-500'" class="text-xs">1 <span
                                x-text="translations[locale].day_ago"></span></span>
                        <a href="{{ route('news.index') }}" :class="darkMode ? 'text-blue-400' : 'text-blue-600'"
                            class="text-sm font-semibold hover:underline" x-text="translations[locale].read_more"></a>
                    </div>
                </div>
            </article>

            <!-- News Card 6 -->
            <article :class="darkMode ? 'bg-gray-800' : 'bg-white'"
                class="rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=400&h=250&fit=crop"
                    alt="Science News" class="w-full h-48 object-cover">
                <div class="p-6">
                    <span :class="darkMode ? 'text-indigo-400' : 'text-indigo-600'" class="text-sm font-semibold"
                        x-text="translations[locale].categories[5]"></span>
                    <h3 :class="darkMode ? 'text-white' : 'text-gray-900'" class="text-xl font-bold mt-2 mb-3"
                        x-text="translations[locale].news6_title"></h3>
                    <p :class="darkMode ? 'text-gray-400' : 'text-gray-600'" class="text-sm mb-4"
                        x-text="translations[locale].news6_excerpt"></p>
                    <div class="flex justify-between items-center">
                        <span :class="darkMode ? 'text-gray-500' : 'text-gray-500'" class="text-xs">1 <span
                                x-text="translations[locale].day_ago"></span></span>
                        <a href="{{ route('news.index') }}" :class="darkMode ? 'text-blue-400' : 'text-blue-600'"
                            class="text-sm font-semibold hover:underline" x-text="translations[locale].read_more"></a>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section :class="darkMode ? 'bg-gray-800' : 'bg-blue-600'" class="py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-white mb-4" x-text="translations[locale].newsletter_title"></h2>
            <p class="text-blue-100 mb-8" x-text="translations[locale].newsletter_description"></p>
            <form class="max-w-md mx-auto flex gap-4">
                <input type="email" :placeholder="translations[locale].email_placeholder"
                    class="flex-1 px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit"
                    class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition"
                    x-text="translations[locale].subscribe_button"></button>
            </form>
        </div>
    </section>
@endsection
