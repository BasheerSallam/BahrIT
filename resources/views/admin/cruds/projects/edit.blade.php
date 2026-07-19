@extends('admin.layouts.app')

@section('title', __('messages.edit'))
@push('head')
<style>
    .gallery-item { position: relative; display: inline-block; }
    .gallery-item .delete-btn { position: absolute; top: 4px; right: 4px; }
    .pdf-item { display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; background: #f9fafb; border-radius: 6px; margin-bottom: 6px; }
</style>
@endpush

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_projects') - @lang('messages.edit')</h1>
</div>

<form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="title_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.title') (AR)</label>
            <input type="text" name="title_ar" id="title_ar" value="{{ old('title_ar', $project->getTranslation('title', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('title_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.title') (EN)</label>
            <input type="text" name="title_en" id="title_en" value="{{ old('title_en', $project->getTranslation('title', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('title_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="short_description_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.short_description') (AR)</label>
            <textarea name="short_description_ar" id="short_description_ar" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('short_description_ar', $project->getTranslation('short_description', 'ar')) }}</textarea>
            @error('short_description_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="short_description_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.short_description') (EN)</label>
            <textarea name="short_description_en" id="short_description_en" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('short_description_en', $project->getTranslation('short_description', 'en')) }}</textarea>
            @error('short_description_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="full_description_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.full_description') (AR)</label>
            <textarea name="full_description_ar" id="full_description_ar" rows="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('full_description_ar', $project->getTranslation('full_description', 'ar')) }}</textarea>
            @error('full_description_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="full_description_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.full_description') (EN)</label>
            <textarea name="full_description_en" id="full_description_en" rows="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('full_description_en', $project->getTranslation('full_description', 'en')) }}</textarea>
            @error('full_description_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="client_name_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.client') (AR)</label>
            <input type="text" name="client_name_ar" id="client_name_ar" value="{{ old('client_name_ar', $project->getTranslation('client_name', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('client_name_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="client_name_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.client') (EN)</label>
            <input type="text" name="client_name_en" id="client_name_en" value="{{ old('client_name_en', $project->getTranslation('client_name', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('client_name_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="project_date" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.date')</label>
            <input type="date" name="project_date" id="project_date" value="{{ old('project_date', $project->project_date?->format('Y-m-d')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('project_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.order')</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $project->sort_order) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('sort_order')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.cover_image')</label>
            @if($project->cover_image)
                <div class="mb-2">
                    <img src="{{ Storage::url($project->cover_image) }}" alt="" class="h-24 w-auto rounded border">
                </div>
            @endif
            <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            @error('cover_image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="video_url" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.video_url')</label>
            <input type="url" name="video_url" id="video_url" value="{{ old('video_url', $project->video_url) }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            @error('video_url')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $project->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                <span class="mr-2 text-sm text-gray-700">@lang('messages.active')</span>
            </label>
        </div>
    </div>

    <div class="mt-6 flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>

{{-- Company Info --}}
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">@lang('messages.company_info')</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="company_name_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.company_name') (AR)</label>
            <input type="text" name="company_name_ar" id="company_name_ar" value="{{ old('company_name_ar', $project->getTranslation('company_name', 'ar')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('company_name_ar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="company_name_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.company_name') (EN)</label>
            <input type="text" name="company_name_en" id="company_name_en" value="{{ old('company_name_en', $project->getTranslation('company_name', 'en')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('company_name_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="company_logo" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.company_logo')</label>
            @if($project->company_logo)
                <div class="mb-2">
                    <img src="{{ Storage::url($project->company_logo) }}" alt="" class="h-16 w-auto rounded border">
                </div>
            @endif
            <input type="file" name="company_logo" id="company_logo" accept="image/*" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            @error('company_logo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="company_website" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.company_website')</label>
            <input type="url" name="company_website" id="company_website" value="{{ old('company_website', $project->company_website) }}" placeholder="https://example.com" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('company_website')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>
</div>

{{-- PDF Upload --}}
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">@lang('messages.project_pdfs')</h2>
    <form action="{{ route('admin.projects.upload-pdf', $project) }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        <div class="flex items-end gap-3">
            <div class="flex-1">
                <input type="file" name="pdf" accept="application/pdf" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
            <button type="submit" class="px-4 py-2 bg-secondary-500 text-white rounded-md hover:bg-secondary-600 text-sm">@lang('messages.upload')</button>
        </div>
    </form>
    @if($project->pdfs && count($project->pdfs) > 0)
        <div class="space-y-1">
            @foreach($project->pdfs as $index => $pdf)
                <div class="pdf-item">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        <a href="{{ Storage::url($pdf['path']) }}" target="_blank" class="text-sm text-secondary-500 hover:text-secondary-700">{{ $pdf['name'] }}</a>
                        <span class="text-xs text-gray-400">({{ number_format($pdf['size'] / 1024, 1) }} KB)</span>
                    </div>
                    <form action="{{ route('admin.projects.delete-pdf', [$project, $index]) }}" method="POST" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm">@lang('messages.delete')</button>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-sm text-gray-500">@lang('messages.no_pdfs')</p>
    @endif
</div>

{{-- Gallery Upload --}}
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">@lang('messages.gallery')</h2>
    <form action="{{ route('admin.projects.upload-gallery', $project) }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        <div class="flex items-end gap-3">
            <div class="flex-1">
                <input type="file" name="gallery_image" accept="image/jpeg,image/png,image/jpg,image/webp" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
            <button type="submit" class="px-4 py-2 bg-secondary-500 text-white rounded-md hover:bg-secondary-600 text-sm">@lang('messages.upload')</button>
        </div>
    </form>
    @if($project->gallery && count($project->gallery) > 0)
        <div class="grid grid-cols-3 md:grid-cols-4 gap-3">
            @foreach($project->gallery as $index => $image)
                <div class="gallery-item">
                    <img src="{{ Storage::url($image) }}" alt="" class="w-full h-24 object-cover rounded border" loading="lazy">
                    <form action="{{ route('admin.projects.delete-gallery', [$project, $index]) }}" method="POST" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600">&times;</button>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-sm text-gray-500">@lang('messages.no_images')</p>
    @endif
</div>

{{-- Documents Upload --}}
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">@lang('messages.project_documents')</h2>
    <form action="{{ route('admin.projects.upload-document', $project) }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        <div class="flex items-end gap-3">
            <div class="flex-1">
                <input type="file" name="document" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
            <button type="submit" class="px-4 py-2 bg-secondary-500 text-white rounded-md hover:bg-secondary-600 text-sm">@lang('messages.upload')</button>
        </div>
    </form>
    @if($project->documents && count($project->documents) > 0)
        <div class="space-y-1">
            @foreach($project->documents as $index => $doc)
                <div class="pdf-item">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        <a href="{{ Storage::url($doc['path']) }}" target="_blank" class="text-sm text-secondary-500 hover:text-secondary-700">{{ $doc['name'] }}</a>
                        <span class="text-xs text-gray-400">({{ number_format($doc['size'] / 1024, 1) }} KB)</span>
                    </div>
                    <form action="{{ route('admin.projects.delete-document', [$project, $index]) }}" method="POST" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm">@lang('messages.delete')</button>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-sm text-gray-500">@lang('messages.no_documents')</p>
    @endif
</div>
@endsection
