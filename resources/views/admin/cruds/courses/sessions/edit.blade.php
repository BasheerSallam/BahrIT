@extends('admin.layouts.app')

@section('title', __('messages.edit'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_sessions') - @lang('messages.edit')</h1>
    <p class="text-sm text-gray-500 mt-1">{{ $course->title }}</p>
</div>

<form action="{{ route('admin.courses.sessions.update', [$course, $session]) }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="title_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.session_title') (AR) <span class="text-red-500">*</span></label>
            <input type="text" name="title_ar" id="title_ar" value="{{ old('title_ar', $session->getTranslation('title', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('title_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.session_title') (EN) <span class="text-red-500">*</span></label>
            <input type="text" name="title_en" id="title_en" value="{{ old('title_en', $session->getTranslation('title', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('title_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="date" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.session_date') <span class="text-red-500">*</span></label>
            <input type="date" name="date" id="date" value="{{ old('date', $session->date?->format('Y-m-d')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div></div>
        <div>
            <label for="start_time" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.session_time') البداية <span class="text-red-500">*</span></label>
            <input type="time" name="start_time" id="start_time" value="{{ old('start_time', $session->start_time) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('start_time')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="end_time" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.session_time') النهاية <span class="text-red-500">*</span></label>
            <input type="time" name="end_time" id="end_time" value="{{ old('end_time', $session->end_time) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('end_time')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="meeting_url" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.session_meeting_url')</label>
            <input type="url" name="meeting_url" id="meeting_url" value="{{ old('meeting_url', $session->meeting_url) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('meeting_url')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="recording_url" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.session_recording_url')</label>
            <input type="url" name="recording_url" id="recording_url" value="{{ old('recording_url', $session->recording_url) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('recording_url')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.order')</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $session->sort_order) }}" min="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('sort_order')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="mt-6 flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.courses.sessions.index', $course) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>
@endsection
