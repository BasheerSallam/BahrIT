@extends('admin.layouts.app')

@section('title', __('messages.edit'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_users') - @lang('messages.edit')</h1>
</div>

<form action="{{ route('admin.users.update', $user) }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.contact_name')</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.contact_email')</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.password') (@lang('messages.leave_blank'))</label>
            <input type="password" name="password" id="password" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.password_confirmation')</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.role')</label>
                <select name="role" id="role" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    <option value="">@lang('messages.select_role')</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
                @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

    <div class="mt-6 flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>
@endsection
