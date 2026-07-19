@extends('admin.layouts.app')

@section('title', __('messages.edit'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_roles') - @lang('messages.edit')</h1>
</div>

<form action="{{ route('admin.roles.update', $role) }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    @csrf
    @method('PUT')

    <div class="mb-6">
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.role')</label>
        <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500" dir="ltr">
        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-3">@lang('messages.permissions')</label>
        <div class="space-y-4">
            @foreach($permissions as $group => $groupPermissions)
                <div>
                    <h4 class="text-sm font-medium text-gray-600 mb-2 capitalize">{{ $group }}</h4>
                    <div class="flex flex-wrap gap-3">
                        @foreach($groupPermissions as $permission)
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                    class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50"
                                    {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                <span class="mr-2 text-sm text-gray-700">{{ $permission->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.roles.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>
@endsection
