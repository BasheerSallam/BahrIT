@extends('admin.layouts.app')

@section('title', __('messages.edit'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_partners') - @lang('messages.edit')</h1>
</div>

<form action="{{ route('admin.partners.update', $partner) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.title')</label>
            <input type="text" name="name" id="name" value="{{ old('name', $partner->name) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.image')</label>
            @if($partner->logo)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="w-20 h-20 object-contain">
                </div>
            @endif
            <input type="file" name="logo" id="logo" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('logo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="website" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.website')</label>
            <input type="url" name="website" id="website" value="{{ old('website', $partner->website) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('website')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.order')</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $partner->sort_order) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('sort_order')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $partner->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                <span class="mr-2 text-sm text-gray-700">@lang('messages.active')</span>
            </label>
        </div>
    </div>

    <div class="mt-6 flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.partners.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>
@endsection
