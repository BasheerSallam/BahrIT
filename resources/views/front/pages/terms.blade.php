@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.terms_title'))
@section('meta_description', __('messages.terms_subtitle'))
@section('og_title', __('messages.terms_title'))
@section('og_description', __('messages.terms_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.terms_title'),
        'subtitle' => __('messages.terms_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.footer_legal') => '', __('messages.terms_title') => ''],
    ])

    <section class="py-24 lg:py-32">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-lg max-w-none text-gray-600 leading-relaxed space-y-8">
                <p class="text-lg">{{ __('messages.terms_intro') }}</p>

                <div class="card-primary card-border-glow p-8 sm:p-10">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700 flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-primary-500 mb-4">{{ __('messages.terms_use_title') }}</h2>
                    <p>{{ __('messages.terms_use_text') }}</p>
                </div>

                <div class="card-secondary card-border-glow p-8 sm:p-10">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700 flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-primary-500 mb-4">{{ __('messages.terms_disclaimer_title') }}</h2>
                    <p>{{ __('messages.terms_disclaimer_text') }}</p>
                </div>

                <div class="card-primary card-border-glow p-8 sm:p-10">
                    <p>{{ __('messages.terms_limitations') }}</p>
                </div>

                <div class="card-secondary card-border-glow p-8 sm:p-10">
                    <p>{{ __('messages.terms_revisions') }}</p>
                </div>

                <div class="card-primary card-border-glow p-8 sm:p-10">
                    <p>{{ __('messages.terms_governing') }}</p>
                </div>

                <div class="text-center pt-8">
                    <a href="{{ route('contact', ['lang' => $locale]) }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-secondary-500 to-primary-600 text-white font-semibold rounded-xl hover:from-secondary-600 hover:to-primary-700 transition-all duration-300 shadow-lg shadow-secondary-500/25">{{ __('messages.nav_contact') }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection
