@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.cookies_title'))
@section('meta_description', __('messages.cookies_subtitle'))
@section('og_title', __('messages.cookies_title'))
@section('og_description', __('messages.cookies_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.cookies_title'),
        'subtitle' => __('messages.cookies_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.footer_legal') => '', __('messages.cookies_title') => ''],
    ])

    <section class="py-24 lg:py-32">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-lg max-w-none text-gray-600 leading-relaxed space-y-8">
                <div class="card-primary card-border-glow p-8 sm:p-10">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700 flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-lg">{{ __('messages.cookies_intro') }}</p>
                </div>

                <div class="card-secondary card-border-glow p-8 sm:p-10">
                    <h2 class="text-2xl font-bold text-primary-500 mb-4">{{ __('messages.cookies_what_title') }}</h2>
                    <p>{{ __('messages.cookies_what_text') }}</p>
                </div>

                <div class="card-primary card-border-glow p-8 sm:p-10">
                    <h2 class="text-2xl font-bold text-primary-500 mb-6">{{ __('messages.cookies_use_title') }}</h2>
                    <ul class="space-y-3">
                        @foreach(['cookies_use_1', 'cookies_use_2', 'cookies_use_3'] as $key)
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-secondary-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                <span>{{ __("messages.$key") }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card-secondary card-border-glow p-8 sm:p-10">
                    <h2 class="text-2xl font-bold text-primary-500 mb-4">{{ __('messages.cookies_control_title') }}</h2>
                    <p>{{ __('messages.cookies_control_text') }}</p>
                </div>

                <div class="text-center pt-8">
                    <a href="{{ route('contact', ['lang' => $locale]) }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-secondary-500 to-primary-600 text-white font-semibold rounded-xl hover:from-secondary-600 hover:to-primary-700 transition-all duration-300 shadow-lg shadow-secondary-500/25">{{ __('messages.nav_contact') }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection
