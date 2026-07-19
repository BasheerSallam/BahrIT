@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.projects_title'))
@section('meta_description', __('messages.projects_subtitle'))
@section('og_title', __('messages.projects_title'))
@section('og_description', __('messages.projects_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.projects_title'),
        'subtitle' => __('messages.projects_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.nav_projects') => ''],
    ])

    {{-- ===== PROJECTS GRID ===== --}}
    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @forelse($projects as $project)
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
                            <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $project->client_name }}
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-primary-500 transition-colors leading-snug">
                                <a href="{{ route('projects.show', ['id' => $project->id, 'lang' => $locale]) }}">{{ $project->title }}</a>
                            </h3>
                            <p class="text-sm text-gray-500 leading-relaxed mb-5 line-clamp-3">{{ \Illuminate\Support\Str::limit($project->short_description, 120) }}</p>
                            <a href="{{ route('projects.show', ['id' => $project->id, 'lang' => $locale]) }}" class="inline-flex items-center text-sm font-semibold text-secondary-500 hover:text-secondary-600 transition-colors group/link">
                                {{ __('messages.read_more') }}
                                <svg class="w-4 h-4 mr-1.5 rtl:rotate-180 group-hover/link:translate-x-1 rtl:group-hover/link:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full empty-state">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <p>{{ __('messages.no_data') }}</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $projects->links() }}
            </div>
        </div>
    </section>
@endsection
