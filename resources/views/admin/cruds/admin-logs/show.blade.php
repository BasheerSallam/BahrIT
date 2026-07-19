@extends('admin.layouts.app')

@section('title', __('messages.dashboard_logs'))
@section('content')
<div class="mb-6">
    <a href="{{ route('admin.logs.index') }}" class="text-secondary-500 hover:text-secondary-700 text-sm">&larr; @lang('messages.back')</a>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <h3 class="text-xs font-medium text-gray-500 uppercase">@lang('messages.date')</h3>
                <p class="mt-1">{{ $log->created_at->format('Y-m-d H:i:s') }}</p>
            </div>
            <div>
                <h3 class="text-xs font-medium text-gray-500 uppercase">@lang('messages.user')</h3>
                <p class="mt-1">{{ $log->user?->name ?? __('messages.deleted_user') }}</p>
            </div>
            <div>
                <h3 class="text-xs font-medium text-gray-500 uppercase">@lang('messages.action')</h3>
                <p class="mt-1">
                    <span class="px-2 py-1 text-xs rounded-full
                        {{ $log->action === 'create' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $log->action === 'update' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $log->action === 'delete' ? 'bg-red-100 text-red-700' : '' }}
                        {{ !in_array($log->action, ['create', 'update', 'delete']) ? 'bg-gray-100 text-gray-700' : '' }}">
                        @lang('messages.log_action_' . $log->action)
                    </span>
                </p>
            </div>
            <div>
                <h3 class="text-xs font-medium text-gray-500 uppercase">@lang('messages.ip_address')</h3>
                <p class="mt-1 text-sm">{{ $log->ip_address }}</p>
            </div>
        </div>

        <div>
            <h3 class="text-xs font-medium text-gray-500 uppercase">@lang('messages.description')</h3>
            <p class="mt-1">{{ $log->description }}</p>
        </div>

        @if($log->model_type)
        <div>
            <h3 class="text-xs font-medium text-gray-500 uppercase">@lang('messages.model')</h3>
            <p class="mt-1 text-sm">{{ class_basename($log->model_type) }} #{{ $log->model_id }}</p>
        </div>
        @endif

        @if($log->old_values)
        <div>
            <h3 class="text-xs font-medium text-gray-500 uppercase">@lang('messages.old_values')</h3>
            <pre class="mt-1 p-3 bg-gray-50 rounded-md text-xs overflow-x-auto">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
        @endif

        @if($log->new_values)
        <div>
            <h3 class="text-xs font-medium text-gray-500 uppercase">@lang('messages.new_values')</h3>
            <pre class="mt-1 p-3 bg-gray-50 rounded-md text-xs overflow-x-auto">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
        @endif
    </div>
</div>
@endsection
