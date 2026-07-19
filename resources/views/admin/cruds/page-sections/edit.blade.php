@extends('admin.layouts.app')

@section('title', __('messages.dashboard_page_sections'))
@section('content')
<div class="mb-6">
    <a href="{{ route('admin.page-sections.index') }}" class="text-secondary-500 hover:text-secondary-700 text-sm">&larr; @lang('messages.back')</a>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <form action="{{ route('admin.page-sections.update', $pageSection) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="page" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.page')</label>
                <select name="page" id="page" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                    @foreach($pages as $p)
                        <option value="{{ $p }}" {{ old('page', $pageSection->page) === $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="key" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.key')</label>
                <input type="text" name="key" id="key" required maxlength="100" value="{{ old('key', $pageSection->key) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.order')</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $pageSection->sort_order) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="title_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.title') (AR)</label>
                <input type="text" name="title_ar" id="title_ar" maxlength="500" value="{{ old('title_ar', $pageSection->getTranslation('title', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
            <div>
                <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.title') (EN)</label>
                <input type="text" name="title_en" id="title_en" maxlength="500" value="{{ old('title_en', $pageSection->getTranslation('title', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="subtitle_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.subtitle') (AR)</label>
                <textarea name="subtitle_ar" id="subtitle_ar" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">{{ old('subtitle_ar', $pageSection->getTranslation('subtitle', 'ar')) }}</textarea>
            </div>
            <div>
                <label for="subtitle_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.subtitle') (EN)</label>
                <textarea name="subtitle_en" id="subtitle_en" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">{{ old('subtitle_en', $pageSection->getTranslation('subtitle', 'en')) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="content_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.content') (AR)</label>
                <textarea name="content_ar" id="content_ar" rows="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">{{ old('content_ar', $pageSection->getTranslation('content', 'ar')) }}</textarea>
            </div>
            <div>
                <label for="content_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.content') (EN)</label>
                <textarea name="content_en" id="content_en" rows="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">{{ old('content_en', $pageSection->getTranslation('content', 'en')) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="button_text_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.button_text') (AR)</label>
                <input type="text" name="button_text_ar" id="button_text_ar" maxlength="255" value="{{ old('button_text_ar', $pageSection->getTranslation('button_text', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
            <div>
                <label for="button_text_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.button_text') (EN)</label>
                <input type="text" name="button_text_en" id="button_text_en" maxlength="255" value="{{ old('button_text_en', $pageSection->getTranslation('button_text', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="button_url" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.button_url')</label>
                <input type="text" name="button_url" id="button_url" maxlength="500" value="{{ old('button_url', $pageSection->button_url) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
            <div>
                <label for="badge" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.badge')</label>
                <input type="text" name="badge" id="badge" maxlength="255" value="{{ old('badge', $pageSection->badge) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.image')</label>
                @if($pageSection->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $pageSection->image) }}" class="w-20 h-20 object-cover rounded">
                    </div>
                @endif
                <input type="file" name="image" id="image" accept="image/*" class="w-full text-sm">
            </div>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $pageSection->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-500 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            <label for="is_active" class="text-sm text-gray-700">@lang('messages.active')</label>
        </div>

        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
    </form>
</div>
@endsection
