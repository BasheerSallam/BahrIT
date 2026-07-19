@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', $course->title)
@section('meta_description', strip_tags($course->short_description))
@section('og_title', $course->title)
@section('og_description', strip_tags($course->short_description))
@if($course->image)
    @section('og_image', Storage::url($course->image))
@endif

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Course",
    "name": "{{ $course->title }}",
    "description": "{{ strip_tags($course->short_description) }}",
    "provider": {
        "@type": "Organization",
        "name": "{{ __('messages.site_name') }}",
        "url": "{{ url('/') }}"
    },
    @if($course->image)
    "image": "{{ asset('storage/' . $course->image) }}",
    @endif
    "url": "{{ url()->current() }}"
}
</script>
@endsection

@section('content')
    @php
        $statusColors = ['upcoming' => 'bg-blue-100 text-blue-700', 'in_progress' => 'bg-green-100 text-green-700', 'completed' => 'bg-gray-100 text-gray-700'];
    @endphp

    <section class="relative py-28 lg:py-36 overflow-hidden bg-gradient-to-br from-primary-600 via-primary-700 to-secondary-700">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-10 left-10 w-72 h-72 bg-white rounded-full blur-3xl animate-orb-drift"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-secondary-400 rounded-full blur-3xl animate-orb-drift-slow"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-12 items-center">
                <div class="flex-1 text-white">
                    <span class="inline-block px-4 py-1.5 text-sm font-medium rounded-full {{ $statusColors[$course->status] ?? 'bg-white/20' }} mb-4">
                        {{ __("messages.course_{$course->status}") }}
                    </span>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight">{{ $course->title }}</h1>
                    <p class="text-lg text-white/80 mt-4 max-w-2xl">{{ $course->short_description }}</p>
                    <div class="flex flex-wrap gap-6 mt-8 text-sm text-white/70">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="text-white">{{ $course->trainer }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $course->hours }} @lang('messages.course_hours')</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>{{ $course->start_date?->format('Y-m-d') }} - {{ $course->end_date?->format('Y-m-d') }}</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-4 mt-8">
                        @if($course->registration_url)
                            <a href="{{ $course->registration_url }}" target="_blank" rel="noopener" class="px-6 py-3 bg-white text-primary-700 font-semibold rounded-xl hover:bg-gray-100 transition-all shadow-lg">
                                @lang('messages.course_register') &larr;
                            </a>
                        @endif
                        @if($course->workshop_url)
                            <a href="{{ $course->workshop_url }}" target="_blank" rel="noopener" class="px-6 py-3 bg-secondary-500 text-white font-semibold rounded-xl hover:bg-secondary-600 transition-all shadow-lg">
                                @lang('messages.course_workshop') &larr;
                            </a>
                        @endif
                    </div>
                </div>
                @if($course->image)
                    <div class="w-full lg:w-96 shrink-0">
                        <img src="{{ Storage::url($course->image) }}" alt="{{ $course->title }}" class="w-full rounded-2xl shadow-2xl">
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2 space-y-12">
                    <div class="reveal">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">@lang('messages.description')</h2>
                        <div class="prose prose-gray max-w-none">{!! nl2br(e($course->full_description)) !!}</div>
                    </div>

                    @if($course->sessions->count())
                        <div class="reveal">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">@lang('messages.course_sessions')</h2>
                            <div class="space-y-4">
                                @foreach($course->sessions as $session)
                                    <div class="card-primary p-6 hover:shadow-md transition-shadow">
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <h4 class="font-semibold text-gray-800">{{ $session->title }}</h4>
                                                <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-500">
                                                    <span class="flex items-center gap-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                        {{ $session->date?->format('Y-m-d') }}
                                                    </span>
                                                    <span class="flex items-center gap-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                        {{ $session->start_time }} - {{ $session->end_time }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex gap-2 shrink-0">
                                                @if($session->meeting_url)
                                                    <a href="{{ $session->meeting_url }}" target="_blank" rel="noopener" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-primary-50 text-primary-600 hover:bg-primary-100 transition-colors">
                                                        @lang('messages.session_meeting_url')
                                                    </a>
                                                @endif
                                                @if($session->recording_url)
                                                    <a href="{{ $session->recording_url }}" target="_blank" rel="noopener" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-purple-50 text-purple-600 hover:bg-purple-100 transition-colors">
                                                        @lang('messages.session_recording_url')
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($course->videos->count())
                        <div class="reveal">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">@lang('messages.course_videos')</h2>
                            <div class="grid sm:grid-cols-2 gap-4">
                                @foreach($course->videos as $video)
                                    <a href="{{ $video->url }}" target="_blank" rel="noopener" class="card-primary p-5 flex items-center gap-4 group hover:shadow-md transition-shadow">
                                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="font-semibold text-gray-800 text-sm truncate">{{ $video->title }}</h4>
                                            <p class="text-xs text-gray-500 mt-1">
                                                @if($video->duration)
                                                    {{ $video->duration }} • 
                                                @endif
                                                @if($video->recorded_date)
                                                    {{ $video->recorded_date?->format('Y-m-d') }}
                                                @endif
                                            </p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    <div class="card-primary p-6 sticky top-24">
                        <h3 class="font-bold text-gray-800 mb-4">@lang('messages.course_details')</h3>
                        <div class="space-y-4 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">@lang('messages.course_trainer')</span>
                                <span class="font-medium text-gray-800">{{ $course->trainer }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">@lang('messages.course_hours')</span>
                                <span class="font-medium text-gray-800">{{ $course->hours }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">@lang('messages.course_start_date')</span>
                                <span class="font-medium text-gray-800">{{ $course->start_date?->format('Y-m-d') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">@lang('messages.course_end_date')</span>
                                <span class="font-medium text-gray-800">{{ $course->end_date?->format('Y-m-d') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">@lang('messages.course_status')</span>
                                <span class="px-2 py-0.5 text-xs rounded-full {{ $statusColors[$course->status] ?? 'bg-gray-100' }}">
                                    {{ __("messages.course_{$course->status}") }}
                                </span>
                            </div>
                            @if(!empty($course->target_audience))
                            <div class="pt-4 border-t border-gray-100">
                                <span class="text-gray-500 block mb-2">@lang('messages.course_target_audience')</span>
                                <p class="font-medium text-gray-800">{{ $course->target_audience }}</p>
                            </div>
                            @endif
                        </div>
                        <div class="mt-6 space-y-3">
                            @if($course->registration_url)
                                <a href="{{ $course->registration_url }}" target="_blank" rel="noopener" class="block w-full text-center px-4 py-3 bg-primary-500 text-white font-semibold rounded-xl hover:bg-primary-600 transition-colors shadow-md">
                                    @lang('messages.course_register')
                                </a>
                            @endif
                            @if($course->workshop_url)
                                <a href="{{ $course->workshop_url }}" target="_blank" rel="noopener" class="block w-full text-center px-4 py-3 bg-secondary-500 text-white font-semibold rounded-xl hover:bg-secondary-600 transition-colors shadow-md">
                                    @lang('messages.course_workshop')
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
