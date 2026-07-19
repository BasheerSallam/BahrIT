@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.courses_title'))
@section('meta_description', __('messages.courses_subtitle'))
@section('og_title', __('messages.courses_title'))
@section('og_description', __('messages.courses_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.courses_title'),
        'subtitle' => __('messages.courses_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.nav_courses') => ''],
    ])

    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row gap-4 mb-12 items-start sm:items-center justify-between">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('courses', ['lang' => $locale]) }}"
                       class="px-5 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ !request('status') ? 'text-white bg-gradient-to-r from-secondary-500 to-primary-600 shadow-md' : 'text-gray-600 bg-gray-100 hover:bg-gray-200' }}">
                        @lang('messages.courses_all')
                    </a>
                    @foreach(['upcoming', 'in_progress', 'completed'] as $s)
                        <a href="{{ route('courses', array_merge(['lang' => $locale, 'status' => $s], request()->except('status', 'lang'))) }}"
                           class="px-5 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ request('status') === $s ? 'text-white bg-gradient-to-r from-secondary-500 to-primary-600 shadow-md' : 'text-gray-600 bg-gray-100 hover:bg-gray-200' }}">
                            {{ __("messages.course_{$s}") }}
                        </a>
                    @endforeach
                </div>
                <div class="flex gap-3">
                    <form method="GET" action="{{ route('courses', ['lang' => $locale]) }}" class="flex gap-3 items-center">
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('messages.course_search') }}" class="px-4 py-2 text-sm rounded-xl border border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                        <select name="sort" onchange="this.form.submit()" class="px-4 py-2 text-sm rounded-xl border border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                            <option value="start_date" {{ request('sort') === 'start_date' ? 'selected' : '' }}>@lang('messages.course_start_date')</option>
                            <option value="end_date" {{ request('sort') === 'end_date' ? 'selected' : '' }}>@lang('messages.course_end_date')</option>
                        </select>
                        <select name="order" onchange="this.form.submit()" class="px-4 py-2 text-sm rounded-xl border border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                            <option value="asc" {{ request('order') === 'asc' ? 'selected' : '' }}>↑ @lang('messages.ascending')</option>
                            <option value="desc" {{ request('order') === 'desc' ? 'selected' : '' }}>↓ @lang('messages.descending')</option>
                        </select>
                    </form>
                </div>
            </div>

            @if($courses->count())
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    @foreach($courses as $course)
                        <div class="group card-primary card-border-glow reveal flex flex-col overflow-hidden" data-reveal-delay="{{ $loop->index * 80 }}">
                            @if(!empty($course->image))
                                <div class="aspect-video overflow-hidden">
                                    <img loading="lazy" src="{{ Storage::url($course->image) }}" alt="{{ $course->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                            @else
                                <div class="aspect-video bg-gradient-to-br from-primary-100 to-secondary-100 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                </div>
                            @endif
                            <div class="p-6 lg:p-8 flex flex-col flex-1">
                                @php
                                    $statusColors = ['upcoming' => 'bg-blue-100 text-blue-700', 'in_progress' => 'bg-green-100 text-green-700', 'completed' => 'bg-gray-100 text-gray-700'];
                                @endphp
                                <span class="self-start px-3 py-1 text-xs font-medium rounded-full {{ $statusColors[$course->status] ?? 'bg-gray-100' }} mb-3">
                                    {{ __("messages.course_{$course->status}") }}
                                </span>
                                <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $course->title }}</h3>
                                <p class="text-gray-500 text-sm flex-1">{{ \Illuminate\Support\Str::limit($course->short_description, 100) }}</p>
                                <div class="mt-4 flex items-center gap-4 text-xs text-gray-400">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        {{ $course->trainer }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $course->hours }} @lang('messages.course_hours')
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $course->sessions_count ?? $course->sessions?->count() ?? 0 }} @lang('messages.course_session_count')
                                    </span>
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                                    <span class="text-xs text-gray-400">{{ $course->start_date?->format('Y-m-d') }} - {{ $course->end_date?->format('Y-m-d') }}</span>
                                    <a href="{{ route('courses.show', ['id' => $course->id, 'lang' => $locale]) }}" class="px-4 py-2 text-xs font-medium rounded-xl bg-primary-500 text-white hover:bg-primary-600 transition-colors">
                                        @lang('messages.course_view_details')
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-12">
                    {{ $courses->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-24 empty-state">
                    <svg class="w-20 h-20 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <p class="text-gray-500 text-lg">@lang('messages.no_data')</p>
                </div>
            @endif
        </div>
    </section>
@endsection
