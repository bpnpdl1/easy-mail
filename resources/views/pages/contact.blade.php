@extends('layouts.app')

@section('title', __('pages.contact') . ' - ' . __('message.site_title'))

@section('content')
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-4">{{ __('pages.contact') }}</h1>
        <p class="text-gray-700 mb-4">{{ __('pages.contact_body') }}</p>
        <div class="bg-white rounded-xl shadow p-6">
            <form>
                <div class="grid md:grid-cols-2 gap-4">
                    <input class="border rounded p-2" placeholder="{{ __('pages.your_name') }}" />
                    <input class="border rounded p-2" placeholder="{{ __('pages.your_email') }}" />
                </div>
                <textarea class="border rounded p-2 w-full mt-4" rows="4" placeholder="{{ __('pages.your_message') }}"></textarea>
                <button type="button" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">{{ __('pages.send') }}</button>
            </form>
        </div>
    </div>
@endsection
