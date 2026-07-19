@extends('admin.layouts.app')

@section('title', __('messages.edit'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_services') - @lang('messages.edit')</h1>
</div>

<form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="name_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.name') (AR)</label>
            <input type="text" name="name_ar" id="name_ar" value="{{ old('name_ar', $service->getTranslation('name', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('name_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="name_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.name') (EN)</label>
            <input type="text" name="name_en" id="name_en" value="{{ old('name_en', $service->getTranslation('name', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('name_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="slug_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.slug') (AR)</label>
            <input type="text" name="slug_ar" id="slug_ar" value="{{ old('slug_ar', $service->getTranslation('slug', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('slug_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="slug_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.slug') (EN)</label>
            <input type="text" name="slug_en" id="slug_en" value="{{ old('slug_en', $service->getTranslation('slug', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('slug_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="description_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.description') (AR)</label>
            <textarea name="description_ar" id="description_ar" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('description_ar', $service->getTranslation('description', 'ar')) }}</textarea>
            @error('description_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="description_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.description') (EN)</label>
            <textarea name="description_en" id="description_en" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('description_en', $service->getTranslation('description', 'en')) }}</textarea>
            @error('description_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.featured_image')</label>
            @if($service->featured_image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $service->featured_image) }}" alt="{{ $service->name }}" class="w-32 h-20 object-cover rounded">
                </div>
            @endif
            <input type="file" name="featured_image" id="featured_image" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('featured_image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.icon') (SVG/Class)</label>
            <input type="text" name="icon" id="icon" value="{{ old('icon', $service->icon) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('icon')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.order')</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $service->sort_order) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('sort_order')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center space-x-4 rtl:space-x-reverse">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                <span class="mr-2 text-sm text-gray-700">@lang('messages.active')</span>
            </label>
            <label class="flex items-center">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $service->is_featured) ? 'checked' : '' }} class="rounded border-gray-300 text-secondary-600 shadow-sm focus:border-secondary-300 focus:ring focus:ring-secondary-200 focus:ring-opacity-50">
                <span class="mr-2 text-sm text-gray-700">@lang('messages.featured')</span>
            </label>
        </div>
    </div>

    <div class="mt-6 flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.services.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>
@endsection
