@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.site_name'))
@section('meta_description', strip_tags(__('messages.about_short')))
@section('og_title', __('messages.hero_title'))
@section('og_description', strip_tags(__('messages.about_short')))
@section('og_type', 'website')

@section('content')
    {{-- ===== HERO ===== --}}
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden hero-mesh">
        <div class="absolute inset-0 pointer-events-none">
            <div class="floating-orb top-10 -left-32 w-[600px] h-[600px] bg-secondary-400/15 animate-orb-drift"></div>
            <div class="floating-orb -bottom-32 -right-32 w-[700px] h-[700px] bg-secondary-300/10 animate-orb-drift-slow" style="animation-delay: -4s"></div>
            <svg class="absolute inset-0 w-full h-full opacity-[0.03]" viewBox="0 0 1000 1000" preserveAspectRatio="none">
                <defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"/></pattern></defs>
                <rect width="100%" height="100%" fill="url(#grid)"/>
            </svg>
            <div class="absolute inset-0 bg-gradient-to-b from-primary-700/30 via-primary-800/10 to-primary-900/60"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center py-32 lg:py-40">
            <div class="reveal" data-reveal-delay="0">
                <div class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-sm font-medium bg-white/10 backdrop-blur-md text-white/90 border border-white/20 mb-8 hover:bg-white/15 transition-all">
                    <span class="w-2 h-2 rounded-full bg-accent-400 animate-pulse"></span>
                    {{ __('messages.hero_subtitle') }}
                </div>
            </div>
            <div class="reveal" data-reveal-delay="150">
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold leading-[1.1] tracking-tight mb-6 gradient-text-rich">
                    {{ __('messages.hero_title') }}
                </h1>
            </div>
            <div class="reveal" data-reveal-delay="300">
                    <p class="text-lg sm:text-xl text-white/70 max-w-3xl mx-auto leading-relaxed mb-12">
                        {{ __('messages.hero_description') }}
                    </p>
            </div>
            <div class="reveal" data-reveal-delay="450">
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('services', ['lang' => $locale]) }}" class="btn-primary group inline-flex items-center">
                        {{ __('messages.hero_cta') }}
                        <svg class="w-5 h-5 mr-2 rtl:rotate-180 group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('contact', ['lang' => $locale]) }}" class="btn-outline inline-flex items-center">
                        <svg class="w-5 h-5 ml-2 rtl:ml-0 rtl:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ __('messages.hero_contact') }}
                    </a>
                </div>
            </div>
            <div class="hidden md:flex items-center justify-center gap-6 mt-16 reveal" data-reveal-delay="600">
                <div class="flex items-center gap-3 px-5 py-3 rounded-xl bg-white/8 backdrop-blur-md border border-white/10 hover:bg-white/12 transition-all">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-secondary-400/40 to-primary-500/40 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                    </div>
                    <div class="text-left rtl:text-right"><div class="text-white font-bold">50+</div><div class="text-white/60 text-xs">{{ __('messages.services_count') }}</div></div>
                </div>
                <div class="flex items-center gap-3 px-5 py-3 rounded-xl bg-white/8 backdrop-blur-md border border-white/10 hover:bg-white/12 transition-all">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-secondary-400/40 to-primary-500/40 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="text-left rtl:text-right"><div class="text-white font-bold">20+</div><div class="text-white/60 text-xs">{{ __('messages.clients_count') }}</div></div>
                </div>
                <div class="flex items-center gap-3 px-5 py-3 rounded-xl bg-white/8 backdrop-blur-md border border-white/10 hover:bg-white/12 transition-all">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-secondary-400/40 to-primary-500/40 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div class="text-left rtl:text-right"><div class="text-white font-bold">4+</div><div class="text-white/60 text-xs">{{ __('messages.partners_count') }}</div></div>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 inset-x-0 overflow-hidden leading-[0] pointer-events-none select-none" style="height: 80px" aria-hidden="true">
            <svg viewBox="0 0 1440 80" preserveAspectRatio="none" class="w-full h-full">
                <path d="M0,40Q72,60 144,50T288,55T432,45T576,50T720,40T864,45T1008,55T1152,50T1296,45T1440,50L1440,80L0,80Z" fill="white"/>
                <path d="M0,56Q60,45 120,52T240,48T360,55T480,50T600,52T720,48T840,55T960,50T1080,52T1200,48T1320,55T1440,52L1440,80L0,80Z" fill="white" opacity="0.4"/>
            </svg>
        </div>
    </section>

    {{-- ===== SERVICES ===== --}}
    <section class="py-28 lg:py-36 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 lg:mb-20 reveal">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-500 leading-tight">{{ __('messages.services_title') }}</h2>
                <p class="text-gray-500 text-lg mt-4 max-w-2xl mx-auto">{{ __('messages.services_subtitle') }}</p>
                <div class="w-20 h-1 bg-gradient-to-r from-secondary-500 via-accent-500 to-primary-600 rounded-full mx-auto mt-6"></div>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                @forelse($services ?? [] as $service)
                    <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden reveal flex flex-col" data-reveal-delay="{{ $loop->index * 100 }}">
                        @if(!empty($service->featured_image))
                            <div class="aspect-[4/3] overflow-hidden">
                                <img loading="lazy" src="{{ Storage::url($service->featured_image) }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            </div>
                        @endif
                        <div class="p-6 lg:p-7 flex flex-col flex-1">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-400 to-cyan-500 text-white flex items-center justify-center mb-5 group-hover:scale-105 transition-all duration-300 shadow-md shadow-cyan-500/20 @if(!empty($service->featured_image)) -mt-12 relative z-10 ring-4 ring-white @endif">
                                @if(!empty($service->icon))
                                    {!! sanitize_svg_icon($service->icon) !!}
                                @else
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                @endif
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-3 leading-snug group-hover:text-primary-600 transition-colors">{{ $service->name }}</h3>
                            <p class="text-sm text-gray-500 leading-relaxed mb-5 line-clamp-3 flex-1">{{ \Illuminate\Support\Str::limit($service->description, 100) }}</p>
                            <a href="{{ route('services.show', ['slug' => $service->slug, 'lang' => $locale]) }}" class="inline-flex items-center text-sm font-semibold text-cyan-600 hover:text-cyan-700 transition-colors group/link mt-auto">
                                {{ __('messages.read_more') }}
                                <svg class="w-4 h-4 mr-1.5 rtl:rotate-180 group-hover/link:translate-x-1 rtl:group-hover/link:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full empty-state">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <p>{{ __('messages.no_data') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===== SOLUTIONS ===== --}}
    <section class="py-28 lg:py-36 relative overflow-hidden section-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-500 leading-tight">{{ __('messages.solutions_title') }}</h2>
                <p class="text-gray-500 text-lg mt-4 max-w-2xl mx-auto">{{ __('messages.solutions_subtitle') }}</p>
                <div class="w-20 h-1 bg-gradient-to-r from-secondary-500 via-accent-500 to-primary-600 rounded-full mx-auto mt-6"></div>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @forelse($solutions ?? [] as $solution)
                    <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden reveal flex flex-col" data-reveal-delay="{{ $loop->index * 80 }}">
                        <div class="p-6 lg:p-8 flex flex-col flex-1">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-400 to-cyan-500 text-white flex items-center justify-center mb-5 group-hover:scale-105 transition-all duration-300 shadow-md shadow-cyan-500/20">
                                @if(!empty($solution->icon))
                                    {!! sanitize_svg_icon($solution->icon) !!}
                                @else
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                                @endif
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-3 leading-snug group-hover:text-primary-600 transition-colors">{{ $solution->name }}</h3>
                            <p class="text-sm text-gray-500 leading-relaxed mb-6 line-clamp-3 flex-1">{{ \Illuminate\Support\Str::limit($solution->description, 120) }}</p>
                            <a href="{{ route('solutions.show', ['slug' => $solution->slug, 'lang' => $locale]) }}" class="inline-flex items-center text-sm font-semibold text-cyan-600 hover:text-cyan-700 transition-colors group/link mt-auto">
                                {{ __('messages.read_more') }}
                                <svg class="w-4 h-4 mr-1.5 rtl:rotate-180 group-hover/link:translate-x-1 rtl:group-hover/link:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full empty-state">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        <p>{{ __('messages.no_data') }}</p>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-12 reveal">
                <a href="{{ route('solutions', ['lang' => $locale]) }}" class="btn-primary inline-flex items-center">
                    {{ __('messages.all_solutions') }}
                    <svg class="w-5 h-5 mr-2 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- ===== ABOUT STATS COMBO ===== --}}
    <section class="py-28 lg:py-36 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 lg:gap-20 items-center mb-24">
                <div class="relative reveal-left">
                    <div class="aspect-[4/3] rounded-3xl bg-gradient-to-br from-primary-100 via-primary-50 to-secondary-50 overflow-hidden shadow-2xl">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-40 h-40 text-primary-200/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-36 h-36 rounded-2xl bg-gradient-to-br from-accent-500 to-accent-600 shadow-xl shadow-accent-500/30 flex items-center justify-center text-white">
                        <div class="text-center"><div class="text-3xl font-bold">2021</div><div class="text-xs text-white/80 font-medium">{{ __('messages.about_title') }}</div></div>
                    </div>
                </div>
                <div class="reveal-right">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-500 leading-tight mb-6">{{ __('messages.about_title') }}</h2>
                    <p class="text-gray-600 leading-relaxed text-lg">{{ __('messages.about_short') }}</p>
                    <a href="{{ route('about', ['lang' => $locale]) }}" class="mt-8 btn-primary inline-flex items-center">
                        {{ __('messages.read_more') }}
                        <svg class="w-4 h-4 mr-2 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-3xl section-dark p-10 sm:p-14 lg:p-16 shadow-2xl reveal" data-reveal-delay="100">
                <div class="dark-cta-glow absolute inset-0"></div>
                <div class="relative grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 text-center">
                    <div class="group">
                        <div class="text-4xl lg:text-5xl font-bold text-white mb-2 group-hover:scale-110 transition-transform inline-block">50+</div>
                        <div class="flex items-center justify-center gap-2 text-primary-200 text-sm font-medium">
                            <svg class="w-4 h-4 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            {{ __('messages.services_count') }}
                        </div>
                    </div>
                    <div class="group">
                        <div class="text-4xl lg:text-5xl font-bold text-white mb-2 group-hover:scale-110 transition-transform inline-block">20+</div>
                        <div class="flex items-center justify-center gap-2 text-primary-200 text-sm font-medium">
                            <svg class="w-4 h-4 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ __('messages.clients_count') }}
                        </div>
                    </div>
                    <div class="group">
                        <div class="text-4xl lg:text-5xl font-bold text-white mb-2 group-hover:scale-110 transition-transform inline-block">4+</div>
                        <div class="flex items-center justify-center gap-2 text-primary-200 text-sm font-medium">
                            <svg class="w-4 h-4 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                            {{ __('messages.partners_count') }}
                        </div>
                    </div>
                    <div class="group">
                        <div class="text-4xl lg:text-5xl font-bold text-white mb-2 group-hover:scale-110 transition-transform inline-block">3+</div>
                        <div class="flex items-center justify-center gap-2 text-primary-200 text-sm font-medium">
                            <svg class="w-4 h-4 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            {{ __('messages.total') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CLIENTS — Carousel with Arrows ===== --}}
    <section class="py-28 lg:py-36 overflow-hidden section-subtle-alt">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-500 leading-tight">{{ __('messages.clients_title') }}</h2>
                <p class="text-gray-500 text-lg mt-4 max-w-2xl mx-auto">{{ __('messages.clients_subtitle') }}</p>
                <div class="w-20 h-1 bg-gradient-to-r from-secondary-500 via-accent-500 to-primary-600 rounded-full mx-auto mt-6"></div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @php $hasClients = isset($clients) && count($clients) > 0; @endphp
            @if($hasClients)
            <div x-data="{
                canScrollLeft: false,
                canScrollRight: true,
                checkScroll() {
                    const el = this.$refs.container;
                    if (!el) return;
                    this.canScrollLeft = el.scrollLeft > 5;
                    this.canScrollRight = el.scrollLeft < el.scrollWidth - el.clientWidth - 5;
                },
                scroll(dir) {
                    const el = this.$refs.container;
                    const cardW = el.querySelector('.client-card')?.offsetWidth || 260;
                    const gap = 32;
                    el.scrollBy({ left: dir * (cardW + gap), behavior: 'smooth' });
                    setTimeout(() => this.checkScroll(), 400);
                }
            }"
            x-init="$nextTick(() => checkScroll())"
            class="relative">
                <button x-show="canScrollLeft" x-cloak
                    @click="scroll(-1)"
                    class="absolute -left-2 sm:-left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white shadow-lg flex items-center justify-center hover:scale-110 hover:shadow-xl transition-all duration-200 rtl:scale-x-[-1]"
                    aria-label="{{ __('messages.previous') }}">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <div x-ref="container"
                    @scroll.debounce.50ms="checkScroll()"
                    class="flex gap-8 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-4 scrollbar-hide">
                    @foreach($clients as $client)
                        <div class="client-card snap-start shrink-0 w-[260px]">
                            <div class="card-primary p-6 h-36 flex items-center justify-center group hover:-translate-y-1 transition-all duration-300">
                                @if(!empty($client->logo))
                                    <img loading="lazy" src="{{ Storage::url($client->logo) }}" alt="{{ $client->name }}" class="max-h-16 max-w-full object-contain opacity-60 hover:opacity-100 transition-all duration-300 group-hover:scale-105">
                                @else
                                    <span class="text-gray-400 font-bold text-base text-center group-hover:text-primary-500 transition-colors">{{ $client->name }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <button x-show="canScrollRight" x-cloak
                    @click="scroll(1)"
                    class="absolute -right-2 sm:-right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white shadow-lg flex items-center justify-center hover:scale-110 hover:shadow-xl transition-all duration-200 rtl:scale-x-[-1]"
                    aria-label="{{ __('messages.next') }}">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
            @else
                <div class="text-center py-16 empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-16 h-16 mx-auto mb-4 text-gray-300"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <p class="text-gray-500">{{ __('messages.no_data') }}</p>
                </div>
            @endif
        </div>
    </section>

    {{-- ===== PARTNERS — Carousel with Arrows ===== --}}
    <section class="py-28 lg:py-36 overflow-hidden bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-500 leading-tight">{{ __('messages.partners_title') }}</h2>
                <p class="text-gray-500 text-lg mt-4 max-w-2xl mx-auto">{{ __('messages.partners_subtitle') }}</p>
                <div class="w-20 h-1 bg-gradient-to-r from-secondary-500 via-accent-500 to-primary-600 rounded-full mx-auto mt-6"></div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @php $hasPartners = isset($partners) && count($partners) > 0; @endphp
            @if($hasPartners)
            <div x-data="{
                canScrollLeft: false,
                canScrollRight: true,
                checkScroll() {
                    const el = this.$refs.container;
                    if (!el) return;
                    this.canScrollLeft = el.scrollLeft > 5;
                    this.canScrollRight = el.scrollLeft < el.scrollWidth - el.clientWidth - 5;
                },
                scroll(dir) {
                    const el = this.$refs.container;
                    const cardW = el.querySelector('.partner-card')?.offsetWidth || 260;
                    const gap = 32;
                    el.scrollBy({ left: dir * (cardW + gap), behavior: 'smooth' });
                    setTimeout(() => this.checkScroll(), 400);
                }
            }"
            x-init="$nextTick(() => checkScroll())"
            class="relative">
                <button x-show="canScrollLeft" x-cloak
                    @click="scroll(-1)"
                    class="absolute -left-2 sm:-left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white shadow-lg flex items-center justify-center hover:scale-110 hover:shadow-xl transition-all duration-200 rtl:scale-x-[-1]"
                    aria-label="{{ __('messages.previous') }}">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <div x-ref="container"
                    @scroll.debounce.50ms="checkScroll()"
                    class="flex gap-8 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-4 scrollbar-hide">
                    @foreach($partners as $partner)
                        <div class="partner-card snap-start shrink-0 w-[260px]">
                            <div class="card-secondary p-6 h-36 flex items-center justify-center group hover:-translate-y-1 transition-all duration-300">
                                @if(!empty($partner->logo))
                                    <img loading="lazy" src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}" class="max-h-16 max-w-full object-contain opacity-60 hover:opacity-100 transition-all duration-300 group-hover:scale-105">
                                @elseif(!empty($partner->website))
                                    <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="w-full h-full flex items-center justify-center">
                                        <span class="text-gray-400 font-bold text-base text-center group-hover:text-secondary-500 transition-colors">{{ $partner->name }}</span>
                                    </a>
                                @else
                                    <span class="text-gray-400 font-bold text-base text-center group-hover:text-secondary-500 transition-colors">{{ $partner->name }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <button x-show="canScrollRight" x-cloak
                    @click="scroll(1)"
                    class="absolute -right-2 sm:-right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white shadow-lg flex items-center justify-center hover:scale-110 hover:shadow-xl transition-all duration-200 rtl:scale-x-[-1]"
                    aria-label="{{ __('messages.next') }}">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
            @else
                <div class="text-center py-16 empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-16 h-16 mx-auto mb-4 text-gray-300"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <p class="text-gray-500">{{ __('messages.no_data') }}</p>
                </div>
            @endif
        </div>
    </section>

    {{-- ===== FEATURED PROJECTS ===== --}}
    @if(isset($projects) && count($projects) > 0)
    <section class="py-28 lg:py-36 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-500 leading-tight">{{ __('messages.featured_projects_title') }}</h2>
                <p class="text-gray-500 text-lg mt-4 max-w-2xl mx-auto">{{ __('messages.featured_projects_subtitle') }}</p>
                <div class="w-20 h-1 bg-gradient-to-r from-secondary-500 via-accent-500 to-primary-600 rounded-full mx-auto mt-6"></div>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @foreach($projects as $project)
                    <article class="group card-primary reveal card-border-glow" data-reveal-delay="{{ $loop->index * 80 }}">
                        <div class="relative aspect-video overflow-hidden">
                            @if(!empty($project->cover_image))
                                <img loading="lazy" src="{{ Storage::url($project->cover_image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary-100 to-primary-50 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                            @endif
                            @if($project->project_date)
                                <span class="absolute top-3 left-3 px-3 py-1.5 bg-white/90 backdrop-blur-sm text-primary-600 text-xs font-semibold rounded-lg shadow-sm">
                                    {{ $project->project_date->format('Y') }}
                                </span>
                            @endif
                        </div>
                        <div class="p-6 lg:p-7">
                            @if(!empty($project->client_name))
                                <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $project->client_name }}
                                </div>
                            @endif
                            <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-primary-500 transition-colors leading-snug">
                                <a href="{{ route('projects.show', ['id' => $project->id, 'lang' => $locale]) }}">{{ $project->title }}</a>
                            </h3>
                            <p class="text-sm text-gray-500 leading-relaxed mb-5 line-clamp-3">{{ \Illuminate\Support\Str::limit($project->short_description, 120) }}</p>
                            <a href="{{ route('projects.show', ['id' => $project->id, 'lang' => $locale]) }}" class="inline-flex items-center text-sm font-semibold text-secondary-500 hover:text-secondary-600 transition-colors group/link">
                                {{ __('messages.view_project') }}
                                <svg class="w-4 h-4 mr-1.5 rtl:rotate-180 group-hover/link:translate-x-1 rtl:group-hover/link:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="text-center mt-12 reveal">
                <a href="{{ route('projects', ['lang' => $locale]) }}" class="btn-primary inline-flex items-center">
                    {{ __('messages.all_projects') }}
                    <svg class="w-5 h-5 mr-2 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- ===== BLOG ===== --}}
    <section class="py-28 lg:py-36 section-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-500 leading-tight">{{ __('messages.latest_posts') }}</h2>
                <p class="text-gray-500 text-lg mt-4 max-w-2xl mx-auto">{{ __('messages.blog_subtitle') }}</p>
                <div class="w-20 h-1 bg-gradient-to-r from-secondary-500 via-accent-500 to-primary-600 rounded-full mx-auto mt-6"></div>
            </div>
            <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                @forelse($posts ?? [] as $post)
                    <article class="group card-primary card-glow overflow-hidden reveal" data-reveal-delay="{{ $loop->index * 100 }}">
                        <div class="relative aspect-video overflow-hidden">
                            @if(!empty($post->featured_image))
                                <img loading="lazy" src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-secondary-100 to-secondary-50 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-secondary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                            @if(!empty($post->category))
                                <span class="absolute top-4 right-4 px-3 py-1.5 bg-white/90 backdrop-blur-sm text-primary-600 text-xs font-semibold rounded-lg shadow-sm">{{ $post->category->name }}</span>
                            @endif
                        </div>
                        <div class="p-6 lg:p-8">
                            <div class="flex items-center gap-3 text-xs text-gray-400 mb-3">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $post->created_at->format('M d, Y') }}
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-primary-500 transition-colors leading-snug">
                                <a href="{{ route('blog.show', ['slug' => $post->slug, 'lang' => $locale]) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="text-sm text-gray-500 leading-relaxed mb-5 line-clamp-3">{{ \Illuminate\Support\Str::limit(strip_tags($post->content ?? $post->excerpt ?? ''), 120) }}</p>
                            <a href="{{ route('blog.show', ['slug' => $post->slug, 'lang' => $locale]) }}" class="inline-flex items-center text-sm font-semibold text-secondary-500 hover:text-secondary-600 transition-colors group/link">
                                {{ __('messages.read_more') }}
                                <svg class="w-4 h-4 mr-1.5 rtl:rotate-180 group-hover/link:translate-x-1 rtl:group-hover/link:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full empty-state">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <p>{{ __('messages.no_data') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===== TESTIMONIALS ===== --}}
    <section class="py-28 lg:py-36 section-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-500 leading-tight">{{ __('messages.testimonials_title') }}</h2>
                <p class="text-gray-500 text-lg mt-4 max-w-2xl mx-auto">{{ __('messages.testimonials_subtitle') }}</p>
                <div class="w-20 h-1 bg-gradient-to-r from-secondary-500 via-accent-500 to-primary-600 rounded-full mx-auto mt-6"></div>
            </div>
            <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                @foreach([1, 2, 3] as $i)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 flex flex-col reveal" data-reveal-delay="{{ $loop->index * 100 }}">
                        <div class="flex items-center gap-1 text-accent-400 mb-4" aria-label="5 نجوم">
                            @for($s = 1; $s <= 5; $s++)
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-gray-600 leading-relaxed mb-6 flex-1">{{ __('messages.testimonial_' . $i . '_text') }}</p>
                        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700 flex items-center justify-center font-bold text-lg">
                                {{ __('messages.testimonial_' . $i . '_initial') }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">{{ __('messages.testimonial_' . $i . '_name') }}</p>
                                <p class="text-sm text-gray-500">{{ __('messages.testimonial_' . $i . '_role') }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== CTA Card ===== --}}
    <section class="py-16 lg:py-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900 p-10 sm:p-14 lg:p-16 text-center">
                <div class="absolute inset-0 pointer-events-none opacity-[0.04]">
                    <svg class="w-full h-full" viewBox="0 0 1000 1000" preserveAspectRatio="none">
                        <defs><pattern id="cta-grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"/></pattern></defs>
                        <rect width="100%" height="100%" fill="url(#cta-grid)"/>
                    </svg>
                </div>
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-secondary-400/20 rounded-full blur-[100px] pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-accent-400/15 rounded-full blur-[100px] pointer-events-none"></div>
                <div class="relative z-10">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight mb-6">{{ __('messages.home_cta_title') }}</h2>
                    <p class="text-lg text-white/70 max-w-2xl mx-auto mb-10">{{ __('messages.home_cta_desc') }}</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="{{ route('contact', ['lang' => $locale]) }}" class="inline-flex items-center px-8 py-4 bg-accent-500 text-white font-bold rounded-xl hover:bg-accent-600 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-[1.02] text-lg">
                            <svg class="w-5 h-5 mr-2 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ __('messages.nav_contact') }}
                        </a>
                        <a href="{{ route('services', ['lang' => $locale]) }}" class="inline-flex items-center px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-xl hover:bg-white/20 transition-all duration-300 border border-white/20">
                            {{ __('messages.nav_services') }}
                            <svg class="w-5 h-5 ml-2 rtl:ml-0 rtl:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 7-5-7 5 5z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
