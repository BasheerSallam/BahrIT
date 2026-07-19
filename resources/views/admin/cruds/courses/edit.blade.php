@extends('admin.layouts.app')

@section('title', __('messages.course_edit'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_courses') - @lang('messages.course_edit')</h1>
</div>

<form action="{{ route('admin.courses.update', $course) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="title_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.title') (AR) <span class="text-red-500">*</span></label>
            <input type="text" name="title_ar" id="title_ar" value="{{ old('title_ar', $course->getTranslation('title', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('title_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.title') (EN) <span class="text-red-500">*</span></label>
            <input type="text" name="title_en" id="title_en" value="{{ old('title_en', $course->getTranslation('title', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('title_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="short_description_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.description') (AR) <span class="text-red-500">*</span></label>
            <textarea name="short_description_ar" id="short_description_ar" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('short_description_ar', $course->getTranslation('short_description', 'ar')) }}</textarea>
            @error('short_description_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="short_description_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.description') (EN) <span class="text-red-500">*</span></label>
            <textarea name="short_description_en" id="short_description_en" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('short_description_en', $course->getTranslation('short_description', 'en')) }}</textarea>
            @error('short_description_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
            <label for="full_description_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.description') الكامل (AR) <span class="text-red-500">*</span></label>
            <textarea name="full_description_ar" id="full_description_ar" rows="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('full_description_ar', $course->getTranslation('full_description', 'ar')) }}</textarea>
            @error('full_description_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
            <label for="full_description_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.description') Full (EN) <span class="text-red-500">*</span></label>
            <textarea name="full_description_en" id="full_description_en" rows="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('full_description_en', $course->getTranslation('full_description', 'en')) }}</textarea>
            @error('full_description_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
        <div>
            <label for="trainer_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.course_trainer') (AR) <span class="text-red-500">*</span></label>
            <input type="text" name="trainer_ar" id="trainer_ar" value="{{ old('trainer_ar', $course->getTranslation('trainer', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('trainer_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="trainer_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.course_trainer') (EN) <span class="text-red-500">*</span></label>
            <input type="text" name="trainer_en" id="trainer_en" value="{{ old('trainer_en', $course->getTranslation('trainer', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('trainer_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="hours" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.course_hours') <span class="text-red-500">*</span></label>
            <input type="number" name="hours" id="hours" value="{{ old('hours', $course->hours) }}" min="1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('hours')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.course_start_date') <span class="text-red-500">*</span></label>
            <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $course->start_date?->format('Y-m-d')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('start_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.course_end_date') <span class="text-red-500">*</span></label>
            <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $course->end_date?->format('Y-m-d')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('end_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.course_status') <span class="text-red-500">*</span></label>
            <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                <option value="upcoming" {{ old('status', $course->status) === 'upcoming' ? 'selected' : '' }}>@lang('messages.course_upcoming')</option>
                <option value="in_progress" {{ old('status', $course->status) === 'in_progress' ? 'selected' : '' }}>@lang('messages.course_in_progress')</option>
                <option value="completed" {{ old('status', $course->status) === 'completed' ? 'selected' : '' }}>@lang('messages.course_completed')</option>
            </select>
            @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="image" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.course_image')</label>
            @if($course->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}" class="w-32 h-20 object-cover rounded">
                </div>
            @endif
            <input type="file" name="image" id="image" accept="image/*" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="registration_url" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.course_registration_url')</label>
            <input type="url" name="registration_url" id="registration_url" value="{{ old('registration_url', $course->registration_url) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('registration_url')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="workshop_url" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.course_workshop_url')</label>
            <input type="url" name="workshop_url" id="workshop_url" value="{{ old('workshop_url', $course->workshop_url) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('workshop_url')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.order')</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $course->sort_order) }}" min="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('sort_order')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="target_audience_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.course_target_audience') (AR)</label>
            <input type="text" name="target_audience_ar" id="target_audience_ar" value="{{ old('target_audience_ar', $course->getTranslation('target_audience', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('target_audience_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="target_audience_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.course_target_audience') (EN)</label>
            <input type="text" name="target_audience_en" id="target_audience_en" value="{{ old('target_audience_en', $course->getTranslation('target_audience', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('target_audience_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center gap-6 pt-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                <span class="mr-2 text-sm text-gray-700">@lang('messages.course_is_active')</span>
            </label>
            <label class="flex items-center">
                <input type="checkbox" name="is_archived" value="1" {{ old('is_archived', $course->is_archived) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                <span class="mr-2 text-sm text-gray-700">@lang('messages.course_is_archived')</span>
            </label>
        </div>
    </div>

    <div class="mt-6 flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.courses.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>
@endsection
