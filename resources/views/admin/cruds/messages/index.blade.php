@extends('admin.layouts.app')

@section('title', __('messages.dashboard_messages'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_messages')</h1>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-right">@lang('messages.contact_name')</th>
                <th class="px-4 py-3 text-right">@lang('messages.contact_email')</th>
                <th class="px-4 py-3 text-right">@lang('messages.contact_subject')</th>
                <th class="px-4 py-3 text-right">@lang('messages.send_at')</th>
                <th class="px-4 py-3 text-right">@lang('messages.status')</th>
                <th class="px-4 py-3 text-right">@lang('messages.actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $message)
                <tr class="border-b border-gray-100 hover:bg-gray-50 {{ !$message->is_read ? 'bg-primary-50' : '' }}">
                    <td class="px-4 py-3 font-medium">{{ $message->name }}</td>
                    <td class="px-4 py-3">{{ $message->email }}</td>
                    <td class="px-4 py-3">{{ $message->subject }}</td>
                    <td class="px-4 py-3">{{ $message->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3">
                        @if($message->is_read)
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">@lang('messages.read')</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">@lang('messages.unread')</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-secondary-500 hover:text-secondary-700 text-sm">@lang('messages.read')</a>
                            @if(!$message->is_read)
                                <form action="{{ route('admin.messages.read', $message) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-green-500 hover:text-green-700 text-sm">@lang('messages.mark_read')</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">@lang('messages.delete')</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">@lang('messages.no_data')</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $messages->links() }}
</div>
@endsection
