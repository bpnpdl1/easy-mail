@extends('layouts.app')

@section('title', __('news.title') . ' - ' . __('message.site_title'))

@section('content')
    <div class="max-w-3xl mx-auto p-6">
        <a href="{{ route('news.index') }}" class="text-blue-600 hover:underline">← {{ __('news.back_to_list') }}</a>
        <div class="bg-white rounded-xl shadow p-6 mt-4">
            <img class="rounded-md mb-4 h-60 w-full object-cover" src="{{ $image }}" alt="">
            <h1 class="text-3xl font-bold mb-4">{{ $title }}</h1>
            <div class="prose max-w-none">
                <p>{{ $body }}</p>
            </div>
        </div>
    </div>
@endsection
