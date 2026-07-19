@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.privacy_title'))
@section('meta_description', __('messages.privacy_subtitle'))
@section('og_title', __('messages.privacy_title'))
@section('og_description', __('messages.privacy_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.privacy_title'),
        'subtitle' => __('messages.privacy_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.footer_legal') => '', __('messages.privacy_title') => ''],
    ])

    <section class="py-24 lg:py-32">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-lg max-w-none text-gray-600 leading-relaxed space-y-8">
                <p class="text-lg">{{ __('messages.privacy_intro') }}</p>

                <div class="card-primary card-border-glow p-8 sm:p-10">
                    <h2 class="text-2xl font-bold text-primary-500 mb-6">{{ __('messages.privacy_data_title') }}</h2>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-secondary-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ __('messages.privacy_data_1') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-secondary-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ __('messages.privacy_data_2') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-secondary-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ __('messages.privacy_data_3') }}</span>
                        </li>
                    </ul>
                </div>

                <div class="card-secondary card-border-glow p-8 sm:p-10">
                    <h2 class="text-2xl font-bold text-primary-500 mb-6">{{ __('messages.privacy_use_title') }}</h2>
                    <ul class="space-y-3">
                        @foreach(['privacy_use_1', 'privacy_use_2', 'privacy_use_3', 'privacy_use_4', 'privacy_use_5'] as $key)
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-secondary-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                <span>{{ __("messages.$key") }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card-primary card-border-glow p-8 sm:p-10">
                    <p class="text-lg">{{ __('messages.privacy_cookies') }}</p>
                </div>

                <div class="card-secondary card-border-glow p-8 sm:p-10">
                    <p class="text-lg">{{ __('messages.privacy_rights') }}</p>
                </div>

                <div class="card-primary card-border-glow p-8 sm:p-10 text-center">
                    <p class="text-lg font-medium text-primary-500">{{ __('messages.privacy_contact') }}</p>
                    <a href="{{ route('contact', ['lang' => $locale]) }}" class="inline-flex items-center mt-4 px-6 py-3 bg-gradient-to-r from-secondary-500 to-primary-600 text-white font-semibold rounded-xl hover:from-secondary-600 hover:to-primary-700 transition-all duration-300 shadow-lg shadow-secondary-500/25">{{ __('messages.nav_contact') }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection
