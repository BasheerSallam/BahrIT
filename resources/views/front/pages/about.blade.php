@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.about_title'))
@section('meta_description', strip_tags(__('messages.about_short')))
@section('og_title', __('messages.about_title'))
@section('og_description', strip_tags(__('messages.about_short')))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.about_title'),
        'subtitle' => __('messages.about_banner_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.nav_about') => ''],
    ])

    {{-- ===== COMPANY DESCRIPTION ===== --}}
    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-14 lg:gap-20 items-center">
                <div class="relative reveal-left">
                    <div class="aspect-[4/3] rounded-3xl bg-gradient-to-br from-primary-100 via-primary-50 to-secondary-50 overflow-hidden shadow-xl">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-36 h-36 text-primary-200/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                    </div>
                    <div class="absolute -bottom-5 -right-5 w-28 h-28 rounded-2xl bg-gradient-to-br from-accent-500 to-accent-600 shadow-lg shadow-accent-500/30 flex items-center justify-center text-white">
                        <div class="text-center"><div class="text-2xl font-bold">2021</div><div class="text-[10px] text-white/80 font-medium">{{ __('messages.about_title') }}</div></div>
                    </div>
                </div>
                <div class="reveal-right">
                    <p class="text-gray-600 leading-relaxed text-lg">{{ __('messages.about_short') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== VISION & MISSION ===== --}}
    <section class="py-24 lg:py-32 section-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-8 lg:gap-10">
                <div class="group relative card-primary p-10 lg:p-12 rounded-3xl overflow-hidden card-border-glow reveal" data-reveal-delay="0">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-primary-50/50 rounded-full -mr-10 -mt-10 blur-2xl"></div>
                    <div class="relative">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700 flex items-center justify-center mb-7 group-hover:scale-110 transition-transform duration-300 shadow-md">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-primary-500 mb-5">{{ __('messages.about_vision') }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ __('messages.about_vision_text') }}</p>
                    </div>
                </div>
                <div class="group relative card-secondary p-10 lg:p-12 rounded-3xl overflow-hidden card-border-glow reveal" data-reveal-delay="100">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-secondary-50/50 rounded-full -mr-10 -mt-10 blur-2xl"></div>
                    <div class="relative">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700 flex items-center justify-center mb-7 group-hover:scale-110 transition-transform duration-300 shadow-md">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-primary-500 mb-5">{{ __('messages.about_mission') }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ __('messages.about_mission_text') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== GOALS ===== --}}
    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-500 leading-tight">{{ __('messages.about_goals') }}</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-secondary-500 via-accent-500 to-primary-600 rounded-full mx-auto mt-6"></div>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
                @php
                    $goals = [
                        ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'key' => 'about_goal_1'],
                        ['icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', 'key' => 'about_goal_2'],
                        ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'key' => 'about_goal_3'],
                        ['icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'key' => 'about_goal_4'],
                        ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'key' => 'about_goal_5'],
                        ['icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'key' => 'about_goal_6'],
                    ];
                @endphp
                @foreach($goals as $goal)
                    <div class="group flex items-start gap-4 card-primary p-6 lg:p-7 card-border-glow reveal" data-reveal-delay="{{ $loop->index * 80 }}">
                        <div class="w-11 h-11 mt-0.5 rounded-xl bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700 flex items-center justify-center flex-shrink-0 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $goal['icon'] }}"/></svg>
                        </div>
                        <p class="text-gray-700 leading-relaxed text-sm">{{ __("messages.{$goal['key']}") }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== VALUES ===== --}}
    <section class="py-24 lg:py-32 section-subtle-alt">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-500 leading-tight">{{ __('messages.about_values') }}</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-secondary-500 via-accent-500 to-primary-600 rounded-full mx-auto mt-6"></div>
            </div>
            <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-5 lg:gap-6">
                @php
                    $values = [
                        ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => __('messages.about_value_innovation'), 'color' => 'secondary'],
                        ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'title' => __('messages.about_value_quality'), 'color' => 'primary'],
                        ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => __('messages.about_value_transparency'), 'color' => 'secondary'],
                        ['icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', 'title' => __('messages.about_value_security'), 'color' => 'primary'],
                        ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'title' => __('messages.about_value_professionalism'), 'color' => 'secondary'],
                    ];
                @endphp
                @foreach($values as $value)
                    <div class="group relative card-secondary rounded-2xl p-8 text-center card-border-glow reveal" data-reveal-delay="{{ $loop->index * 80 }}">
                        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-secondary-50/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative">
                            <div class="w-16 h-16 mx-auto mb-5 rounded-2xl flex items-center justify-center transition-all duration-500 shadow-md group-hover:scale-110 group-hover:rotate-3 bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $value['icon'] }}"/></svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 group-hover:text-primary-500 transition-colors">{{ $value['title'] }}</h4>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== CTA ===== --}}
    <section class="py-28 lg:py-36 section-dark">
        <div class="dark-cta-glow absolute inset-0"></div>
        <div class="floating-orb top-0 left-1/4 w-[400px] h-[400px] bg-secondary-400/10 animate-orb-drift"></div>
        <div class="floating-orb bottom-0 right-1/4 w-[350px] h-[350px] bg-accent-400/8 animate-orb-drift-reverse"></div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight mb-6">{{ __('messages.home_cta_title') }}</h2>
            <p class="text-lg text-white/70 max-w-2xl mx-auto mb-10">{{ __('messages.home_cta_desc') }}</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('contact', ['lang' => $locale]) }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-accent-500 to-primary-600 text-white font-bold rounded-xl hover:from-accent-600 hover:to-primary-700 transition-all duration-300 shadow-xl shadow-accent-500/25 hover:scale-[1.03] text-lg">
                    <svg class="w-5 h-5 mr-2 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    {{ __('messages.nav_contact') }}
                </a>
                <a href="{{ route('services', ['lang' => $locale]) }}" class="inline-flex items-center px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-xl hover:bg-white/20 transition-all duration-300 border border-white/20">
                    {{ __('messages.nav_services') }}
                    <svg class="w-5 h-5 ml-2 rtl:ml-0 rtl:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 7-5-7 5 5z"/></svg>
                </a>
            </div>
        </div>
    </section>
@endsection