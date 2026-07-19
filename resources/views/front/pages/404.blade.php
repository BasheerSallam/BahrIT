@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.page_not_found'))

@section('content')
    <section class="relative min-h-[70vh] flex items-center justify-center overflow-hidden bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-0 -left-32 w-96 h-96 bg-secondary-400/20 rounded-full blur-[130px]"></div>
            <div class="absolute bottom-0 -right-32 w-[500px] h-[500px] bg-secondary-300/15 rounded-full blur-[150px]"></div>
            <svg class="absolute inset-0 w-full h-full opacity-[0.04]" viewBox="0 0 1000 1000" preserveAspectRatio="none">
                <defs><pattern id="g" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"/></pattern></defs>
                <rect width="100%" height="100%" fill="url(#g)"/>
            </svg>
        </div>
        <div class="relative text-center px-4 sm:px-6 lg:px-8 max-w-lg mx-auto">
            <div class="text-9xl font-bold text-white/10 mb-6">404</div>
            <div class="w-24 h-24 mx-auto mb-8 bg-white/10 backdrop-blur-sm text-white rounded-2xl flex items-center justify-center ring-1 ring-white/20">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4">{{ __('messages.page_not_found') }}</h1>
            <p class="text-white/70 text-lg mb-10">{{ __('messages.page_not_found_desc') }}</p>
            <a href="{{ route('home', ['lang' => $locale]) }}" class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-secondary-500 to-primary-600 text-white font-semibold rounded-xl hover:from-secondary-600 hover:to-primary-700 transition-all duration-300 shadow-lg shadow-secondary-500/30 hover:scale-[1.02]">
                <svg class="w-5 h-5 rtl:rotate-180 mr-2 rtl:mr-0 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                {{ __('messages.go_home') }}
            </a>
        </div>
    </section>
@endsection
