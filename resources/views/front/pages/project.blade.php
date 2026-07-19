@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', $project->title)
@section('og_title', $project->title)
@section('og_description', strip_tags($project->short_description))
@section('meta_description', strip_tags($project->short_description))
@if($project->cover_image)
    @section('og_image', Storage::url($project->cover_image))
@endif

@section('content')
    @include('front.components.page-header', [
        'title' => $project->title,
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.nav_projects') => route('projects', ['lang' => $locale]), $project->title => ''],
    ])

    {{-- ===== PROJECT DETAILS ===== --}}
    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-12">
                {{-- Main Content --}}
                <div class="md:col-span-2">
                    @if(!empty($project->cover_image))
                        <div class="rounded-2xl overflow-hidden shadow-xl mb-10">
                            <img loading="lazy" src="{{ Storage::url($project->cover_image) }}" alt="{{ $project->title }}" class="w-full h-auto object-cover">
                        </div>
                    @endif

                    @if($project->full_description)
                        <div class="prose prose-lg max-w-none text-gray-600 leading-relaxed">
                            {!! nl2br(e($project->full_description)) !!}
                        </div>
                    @endif

                    {{-- Video --}}
                    @if($project->video_url)
                        <div class="mt-10">
                            <h2 class="text-2xl font-bold text-primary-500 mb-6">{{ __('messages.project_video') }}</h2>
                            <div class="rounded-2xl overflow-hidden shadow-xl aspect-video">
                                @php
                                    $video = $project->video_url;
                                    $embedUrl = null;
                                    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]+)/', $video, $m)) {
                                        $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
                                    } elseif (preg_match('/(?:vimeo\.com\/)(\d+)/', $video, $m)) {
                                        $embedUrl = 'https://player.vimeo.com/video/' . $m[1];
                                    }
                                @endphp
                                @if($embedUrl)
                                    <iframe src="{{ $embedUrl }}" frameborder="0" allowfullscreen class="w-full h-full"></iframe>
                                @else
                                    <a href="{{ $video }}" target="_blank" class="flex items-center justify-center w-full h-full bg-gray-100 text-primary-500 hover:text-secondary-500 transition-colors">
                                        <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Documents --}}
                    @if($project->documents && count($project->documents) > 0)
                        <div class="mt-10">
                            <h2 class="text-2xl font-bold text-primary-500 mb-6">{{ __('messages.project_documents') }}</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($project->documents as $doc)
                                    <a href="{{ Storage::url($doc['path']) }}" target="_blank"
                                       class="flex items-center gap-3 p-4 rounded-xl bg-white border border-primary-100 hover:border-secondary-300 hover:shadow-md transition-all duration-300 group">
                                        <div class="w-10 h-10 rounded-lg bg-secondary-50 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-700 group-hover:text-secondary-600 transition-colors truncate">{{ $doc['name'] }}</p>
                                            @if(isset($doc['size']))
                                                <p class="text-xs text-gray-400">{{ number_format($doc['size'] / 1024, 1) }} KB</p>
                                            @endif
                                        </div>
                                        <svg class="w-5 h-5 text-gray-400 group-hover:text-secondary-500 transition-colors flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Gallery --}}
                    @if($project->gallery && count($project->gallery) > 0)
                        <h2 class="text-2xl font-bold text-primary-500 mt-12 mb-6">{{ __('messages.gallery') }}</h2>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($project->gallery as $image)
                                <a href="{{ Storage::url($image) }}" target="_blank" class="block rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                                    <img loading="lazy" src="{{ Storage::url($image) }}" alt="" class="w-full h-40 object-cover">
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <aside class="md:col-span-1">
                    <div class="bg-gradient-to-br from-white via-primary-50/40 to-primary-100/50 rounded-2xl shadow-xl border border-primary-100 p-8 sticky top-24">
                        <h3 class="text-xl font-semibold text-primary-500 mb-6">{{ __('messages.project_info') }}</h3>
                        <div class="space-y-5">
                            <div>
                                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('messages.client') }}</span>
                                <p class="text-gray-900 font-medium mt-1">{{ $project->client_name }}</p>
                            </div>
                            @if($project->project_date)
                                <div>
                                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('messages.date') }}</span>
                                    <p class="text-gray-900 font-medium mt-1">{{ $project->project_date->format('Y') }}</p>
                                </div>
                            @endif
                        </div>

                        {{-- Company Info --}}
                        @if($project->company_name || $project->company_logo || $project->company_website)
                            <div class="mt-8 pt-6 border-t border-primary-100">
                                <h4 class="text-sm font-semibold text-gray-700 mb-4">{{ __('messages.company_info') }}</h4>
                                <div class="space-y-3">
                                    @if($project->company_logo)
                                        <div class="flex justify-center mb-3">
                                            <img src="{{ Storage::url($project->company_logo) }}" alt="{{ $project->company_name }}" class="h-16 w-auto object-contain">
                                        </div>
                                    @endif
                                    @if($project->company_name)
                                        <p class="text-sm text-gray-900 font-medium text-center">{{ $project->company_name }}</p>
                                    @endif
                                    @if($project->company_website)
                                        <a href="{{ $project->company_website }}" target="_blank" rel="noopener noreferrer"
                                           class="flex items-center justify-center gap-2 text-sm text-secondary-500 hover:text-secondary-700 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            <span>{{ $project->company_website }}</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        {{-- PDF Downloads --}}
                        @if($project->pdfs && count($project->pdfs) > 0)
                            <div class="mt-8 pt-6 border-t border-primary-100">
                                <h4 class="text-sm font-semibold text-gray-700 mb-4">{{ __('messages.project_pdfs') }}</h4>
                                <div class="space-y-2">
                                    @foreach($project->pdfs as $pdf)
                                        <a href="{{ Storage::url($pdf['path']) }}" target="_blank"
                                           class="flex items-center gap-3 p-3 rounded-xl bg-white border border-primary-100 hover:border-secondary-300 hover:shadow-md transition-all duration-300 group">
                                            <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-700 group-hover:text-secondary-600 transition-colors truncate">{{ $pdf['name'] }}</p>
                                                @if(isset($pdf['size']))
                                                    <p class="text-xs text-gray-400">{{ number_format($pdf['size'] / 1024, 1) }} KB</p>
                                                @endif
                                            </div>
                                            <svg class="w-5 h-5 text-gray-400 group-hover:text-secondary-500 transition-colors flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
