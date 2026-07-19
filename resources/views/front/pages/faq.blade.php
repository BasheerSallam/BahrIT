@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.faq_title'))
@section('meta_description', __('messages.faq_subtitle'))
@section('og_title', __('messages.faq_title'))
@section('og_description', __('messages.faq_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.faq_title'),
        'subtitle' => __('messages.faq_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.faq_title') => ''],
    ])

    <section class="py-24 lg:py-32">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-4" x-data="{ open: null }">
                @for($i = 1; $i <= 8; $i++)
                    <div class="card-primary card-border-glow shadow-md hover:shadow-lg" x-data="{ expanded: false }">
                        <button @click="expanded = !expanded"
                                class="w-full flex items-center justify-between p-6 sm:p-8 text-left"
                                :class="expanded ? 'border-b border-primary-100' : ''">
                            <span class="text-lg font-semibold text-gray-900 pr-4">{{ __("messages.faq_{$i}_q") }}</span>
                            <svg class="w-5 h-5 text-primary-500 flex-shrink-0 transition-transform duration-300"
                                 :class="expanded ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="expanded"
                             x-transition:enter="transition-all duration-300 ease-out"
                             x-transition:enter-start="opacity-0 max-h-0"
                             x-transition:enter-end="opacity-100 max-h-96"
                             x-transition:leave="transition-all duration-200 ease-in"
                             x-transition:leave-start="opacity-100 max-h-96"
                             x-transition:leave-end="opacity-0 max-h-0"
                             class="overflow-hidden">
                            <div class="p-6 sm:p-8 pt-0 sm:pt-0">
                                <p class="text-gray-600 leading-relaxed">{{ __("messages.faq_{$i}_a") }}</p>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            <div class="text-center mt-16 card-secondary card-border-glow p-10">
                <p class="text-lg text-gray-600 mb-6">{{ __('messages.privacy_contact') }}</p>
                <a href="{{ route('contact', ['lang' => $locale]) }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-secondary-500 to-primary-600 text-white font-semibold rounded-xl hover:from-secondary-600 hover:to-primary-700 transition-all duration-300 shadow-lg shadow-secondary-500/25">{{ __('messages.nav_contact') }}</a>
            </div>
        </div>
    </section>
@endsection
