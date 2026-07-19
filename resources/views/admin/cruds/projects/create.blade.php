@extends('admin.layouts.app')

@section('title', __('messages.create'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_projects') - @lang('messages.create')</h1>
</div>

<form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="title_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.title') (AR)</label>
            <input type="text" name="title_ar" id="title_ar" value="{{ old('title_ar') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('title_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.title') (EN)</label>
            <input type="text" name="title_en" id="title_en" value="{{ old('title_en') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('title_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="short_description_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.short_description') (AR)</label>
            <textarea name="short_description_ar" id="short_description_ar" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('short_description_ar') }}</textarea>
            @error('short_description_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="short_description_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.short_description') (EN)</label>
            <textarea name="short_description_en" id="short_description_en" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('short_description_en') }}</textarea>
            @error('short_description_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="full_description_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.full_description') (AR)</label>
            <textarea name="full_description_ar" id="full_description_ar" rows="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('full_description_ar') }}</textarea>
            @error('full_description_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="full_description_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.full_description') (EN)</label>
            <textarea name="full_description_en" id="full_description_en" rows="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('full_description_en') }}</textarea>
            @error('full_description_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="client_name_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.client') (AR)</label>
            <input type="text" name="client_name_ar" id="client_name_ar" value="{{ old('client_name_ar') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('client_name_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="client_name_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.client') (EN)</label>
            <input type="text" name="client_name_en" id="client_name_en" value="{{ old('client_name_en') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('client_name_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="project_date" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.date')</label>
            <input type="date" name="project_date" id="project_date" value="{{ old('project_date') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('project_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.order')</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('sort_order')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.cover_image')</label>
            <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            @error('cover_image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                <span class="mr-2 text-sm text-gray-700">@lang('messages.active')</span>
            </label>
        </div>
    </div>

    <div class="mt-6 flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>
@endsection
