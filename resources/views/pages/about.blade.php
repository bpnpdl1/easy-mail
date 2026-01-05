@extends('layouts.app')

@section('title', __('pages.about') . ' - ' . __('message.site_title'))

@section('content')
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-4">{{ __('pages.about') }}</h1>
        <p class="text-gray-700">{{ __('pages.about_body') }}</p>
    </div>
@endsection
