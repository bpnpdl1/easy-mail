@extends('layouts.app')

@section('title', __('news.title') . ' - ' . __('message.site_title'))

@section('content')
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-900">{{ __('news.title') }}</h1>
            <a href="{{ url(app()->getLocale() === config('easy-locale.default', 'ne') ? '/' : '/' . app()->getLocale()) }}"
                class="text-blue-600 hover:underline">{{ __('pages.home') }}</a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                <article class="bg-white rounded-xl shadow p-4">
                    <img class="rounded-md mb-3 h-40 w-full object-cover" src="{{ $post['image'] }}" alt="">
                    <h2 class="text-xl font-semibold mb-2">{{ $post['title'] }}</h2>
                    <p class="text-gray-600 mb-4">{{ $post['excerpt'] }}</p>
                    <a class="text-blue-600 hover:underline font-medium"
                        href="{{ route('news.show', $post['slug']) }}">{{ __('news.read_more') }}</a>
                </article>
            @endforeach
        </div>
    </div>
@endsection
