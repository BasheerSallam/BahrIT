@extends('admin.layouts.app')

@section('title', __('messages.create'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_posts') - @lang('messages.create')</h1>
</div>

<form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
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
            <label for="slug_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.slug') (AR)</label>
            <input type="text" name="slug_ar" id="slug_ar" value="{{ old('slug_ar') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('slug_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="slug_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.slug') (EN)</label>
            <input type="text" name="slug_en" id="slug_en" value="{{ old('slug_en') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('slug_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="excerpt_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.excerpt') (AR)</label>
            <textarea name="excerpt_ar" id="excerpt_ar" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('excerpt_ar') }}</textarea>
            @error('excerpt_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="excerpt_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.excerpt') (EN)</label>
            <textarea name="excerpt_en" id="excerpt_en" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('excerpt_en') }}</textarea>
            @error('excerpt_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.category')</label>
            <select name="category_id" id="category_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                <option value="">@lang('messages.no_data')</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.status')</label>
            <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>@lang('messages.draft')</option>
                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>@lang('messages.published')</option>
            </select>
            @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.featured_image')</label>
            <input type="file" name="featured_image" id="featured_image" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('featured_image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="published_at" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.published_at')</label>
            <input type="date" name="published_at" id="published_at" value="{{ old('published_at', date('Y-m-d')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('published_at')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">@lang('messages.dashboard_tags')</label>
            <div class="flex flex-wrap gap-3">
                @foreach($tags as $tag)
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-500 shadow-sm focus:ring-primary-500">
                        <span class="ml-2 text-sm text-gray-600">{{ $tag->name }}</span>
                    </label>
                @endforeach
            </div>
            @error('tags')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
            <label for="content_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.description') (AR)</label>
            <textarea name="content_ar" id="content_ar" rows="6" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('content_ar') }}</textarea>
            @error('content_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
            <label for="content_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.description') (EN)</label>
            <textarea name="content_en" id="content_en" rows="6" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('content_en') }}</textarea>
            @error('content_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="meta_title_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.meta_title') (AR)</label>
            <input type="text" name="meta_title_ar" id="meta_title_ar" value="{{ old('meta_title_ar') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('meta_title_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="meta_title_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.meta_title') (EN)</label>
            <input type="text" name="meta_title_en" id="meta_title_en" value="{{ old('meta_title_en') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('meta_title_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="meta_description_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.meta_description') (AR)</label>
            <textarea name="meta_description_ar" id="meta_description_ar" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('meta_description_ar') }}</textarea>
            @error('meta_description_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="meta_description_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.meta_description') (EN)</label>
            <textarea name="meta_description_en" id="meta_description_en" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('meta_description_en') }}</textarea>
            @error('meta_description_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="mt-6 flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.posts.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>
@endsection
