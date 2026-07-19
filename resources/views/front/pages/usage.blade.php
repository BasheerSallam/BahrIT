@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.usage_title'))
@section('meta_description', __('messages.usage_subtitle'))
@section('og_title', __('messages.usage_title'))
@section('og_description', __('messages.usage_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.usage_title'),
        'subtitle' => __('messages.usage_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.footer_legal') => '', __('messages.usage_title') => ''],
    ])

    <section class="py-24 lg:py-32">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-lg max-w-none text-gray-600 leading-relaxed space-y-8">
                <p class="text-lg">{{ __('messages.usage_intro') }}</p>

                <div class="card-primary card-border-glow p-8 sm:p-10">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700 flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-primary-500 mb-4">{{ __('messages.usage_account_title') }}</h2>
                    <p>{{ __('messages.usage_account_text') }}</p>
                </div>

                <div class="card-secondary card-border-glow p-8 sm:p-10">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700 flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-primary-500 mb-4">{{ __('messages.usage_conduct_title') }}</h2>
                    <ul class="space-y-3">
                        @foreach(['usage_conduct_1', 'usage_conduct_2', 'usage_conduct_3', 'usage_conduct_4', 'usage_conduct_5'] as $key)
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-secondary-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                <span>{{ __("messages.$key") }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card-primary card-border-glow p-8 sm:p-10">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700 flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-primary-500 mb-4">{{ __('messages.usage_ip_title') }}</h2>
                    <p>{{ __('messages.usage_ip_text') }}</p>
                </div>

                <div class="text-center pt-8">
                    <a href="{{ route('contact', ['lang' => $locale]) }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-secondary-500 to-primary-600 text-white font-semibold rounded-xl hover:from-secondary-600 hover:to-primary-700 transition-all duration-300 shadow-lg shadow-secondary-500/25">{{ __('messages.nav_contact') }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection
