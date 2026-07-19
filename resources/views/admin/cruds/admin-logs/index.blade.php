@extends('admin.layouts.app')

@section('title', __('messages.dashboard_logs'))
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_logs')</h1>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-right">@lang('messages.date')</th>
                <th class="px-4 py-3 text-right">@lang('messages.user')</th>
                <th class="px-4 py-3 text-right">@lang('messages.action')</th>
                <th class="px-4 py-3 text-right">@lang('messages.description')</th>
                <th class="px-4 py-3 text-right">@lang('messages.ip_address')</th>
                <th class="px-4 py-3 text-right">@lang('messages.actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3">{{ $log->user?->name ?? __('messages.deleted_user') }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $log->action === 'create' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $log->action === 'update' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $log->action === 'delete' ? 'bg-red-100 text-red-700' : '' }}
                            {{ !in_array($log->action, ['create', 'update', 'delete']) ? 'bg-gray-100 text-gray-700' : '' }}">
                            @lang('messages.log_action_' . $log->action)
                        </span>
                    </td>
                    <td class="px-4 py-3 max-w-xs truncate">{{ $log->description }}</td>
                    <td class="px-4 py-3 text-xs text-gray-500">{{ $log->ip_address }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.logs.show', $log) }}" class="text-secondary-500 hover:text-secondary-700 text-sm">@lang('messages.view')</a>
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
    {{ $logs->links() }}
</div>
@endsection
