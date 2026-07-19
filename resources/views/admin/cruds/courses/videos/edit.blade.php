@extends('admin.layouts.app')

@section('title', __('messages.edit'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_videos') - @lang('messages.edit')</h1>
    <p class="text-sm text-gray-500 mt-1">{{ $course->title }}</p>
</div>

<form action="{{ route('admin.courses.videos.update', [$course, $video]) }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="title_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.video_title') (AR) <span class="text-red-500">*</span></label>
            <input type="text" name="title_ar" id="title_ar" value="{{ old('title_ar', $video->getTranslation('title', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('title_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.video_title') (EN) <span class="text-red-500">*</span></label>
            <input type="text" name="title_en" id="title_en" value="{{ old('title_en', $video->getTranslation('title', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('title_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="url" class="block text-sm font-medium text-gray-700 mb-1">URL <span class="text-red-500">*</span></label>
            <input type="text" name="url" id="url" value="{{ old('url', $video->url) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('url')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="type" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.type') <span class="text-red-500">*</span></label>
            <select name="type" id="type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                <option value="youtube" {{ old('type', $video->type) === 'youtube' ? 'selected' : '' }}>YouTube</option>
                <option value="vimeo" {{ old('type', $video->type) === 'vimeo' ? 'selected' : '' }}>Vimeo</option>
                <option value="upload" {{ old('type', $video->type) === 'upload' ? 'selected' : '' }}>Upload</option>
            </select>
            @error('type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="duration" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.video_duration')</label>
            <input type="text" name="duration" id="duration" value="{{ old('duration', $video->duration) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('duration')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="recorded_date" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.video_recorded_date')</label>
            <input type="date" name="recorded_date" id="recorded_date" value="{{ old('recorded_date', $video->recorded_date?->format('Y-m-d')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('recorded_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.order')</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $video->sort_order) }}" min="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('sort_order')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="mt-6 flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.courses.videos.index', $course) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>
@endsection
