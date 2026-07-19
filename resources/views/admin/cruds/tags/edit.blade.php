@extends('admin.layouts.app')

@section('title', __('messages.edit'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_tags') - @lang('messages.edit')</h1>
</div>

<form action="{{ route('admin.tags.update', $tag) }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.title')</label>
            <input type="text" name="name" id="name" value="{{ old('name', $tag->name) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.slug')</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $tag->slug) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('slug')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="mt-6 flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.tags.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>
@endsection
