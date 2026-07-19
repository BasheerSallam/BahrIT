@extends('admin.layouts.app')

@section('title', __('messages.dashboard_messages'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_messages')</h1>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <p class="text-sm text-gray-500">@lang('messages.contact_name')</p>
            <p class="font-medium">{{ $message->name }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">@lang('messages.contact_email')</p>
            <p class="font-medium">
                <a href="mailto:{{ $message->email }}" class="text-secondary-500 hover:text-secondary-700">{{ $message->email }}</a>
            </p>
        </div>
        <div>
            <p class="text-sm text-gray-500">@lang('messages.contact_phone')</p>
            <p class="font-medium">{{ $message->phone ?? '-' }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">@lang('messages.contact_subject')</p>
            <p class="font-medium">{{ $message->subject }}</p>
        </div>
    </div>

    <div class="mb-6">
        <p class="text-sm text-gray-500 mb-2">@lang('messages.contact_message')</p>
        <div class="p-4 bg-gray-50 rounded-md">
            <p>{{ $message->message }}</p>
        </div>
    </div>

    <div class="text-sm text-gray-400 mb-6">
        @lang('messages.send_at'): {{ $message->created_at->format('Y-m-d H:i:s') }}
    </div>

    <div class="flex items-center space-x-4 rtl:space-x-reverse">
        <a href="mailto:{{ $message->email }}" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.reply_to')</a>
        @if(!$message->is_read)
            <form action="{{ route('admin.messages.read', $message) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 text-sm">@lang('messages.mark_read')</button>
            </form>
        @endif
        <a href="{{ route('admin.messages.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</div>
@endsection
