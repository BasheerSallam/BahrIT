@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.solutions_title'))
@section('meta_description', __('messages.solutions_subtitle'))
@section('og_title', __('messages.solutions_title'))
@section('og_description', __('messages.solutions_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.solutions_title'),
        'subtitle' => __('messages.solutions_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.nav_solutions') => ''],
    ])

    {{-- ===== SOLUTIONS GRID ===== --}}
    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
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
                            <p class="text-gray-500 leading-relaxed mb-6 text-sm line-clamp-3 flex-1">{{ \Illuminate\Support\Str::limit($solution->description, 120) }}</p>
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
        </div>
    </section>
@endsection