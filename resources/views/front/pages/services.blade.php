@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.services_title'))
@section('meta_description', __('messages.services_subtitle'))
@section('og_title', __('messages.services_title'))
@section('og_description', __('messages.services_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.services_title'),
        'subtitle' => __('messages.services_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.nav_services') => ''],
    ])

    {{-- ===== SERVICES GRID ===== --}}
    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <p class="text-gray-500 text-lg">{{ __('messages.services_subtitle') }}</p>
                <div class="w-24 h-1.5 bg-gradient-to-r from-secondary-500 via-accent-500 to-primary-600 rounded-full mx-auto mt-6"></div>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @forelse($services ?? [] as $service)
                    <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden reveal flex flex-col" data-reveal-delay="{{ $loop->index * 80 }}">
                        @if(!empty($service->featured_image))
                            <div class="aspect-video overflow-hidden">
                                <img loading="lazy" src="{{ Storage::url($service->featured_image) }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            </div>
                        @endif
                        <div class="p-6 lg:p-8 flex flex-col flex-1">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-400 to-cyan-500 text-white flex items-center justify-center mb-5 group-hover:scale-105 transition-all duration-300 shadow-md shadow-cyan-500/20 @if(!empty($service->featured_image)) -mt-12 relative z-10 ring-4 ring-white @endif">
                                @if(!empty($service->icon))
                                    {!! sanitize_svg_icon($service->icon) !!}
                                @else
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                @endif
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-3 leading-snug group-hover:text-primary-600 transition-colors">{{ $service->name }}</h3>
                            <p class="text-gray-500 leading-relaxed mb-6 text-sm line-clamp-3 flex-1">{{ \Illuminate\Support\Str::limit($service->description, 120) }}</p>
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
@endsection{{-- TAILWIND_TEST_CLASS: md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 --}}