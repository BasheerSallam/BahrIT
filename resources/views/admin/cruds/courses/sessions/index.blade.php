@extends('admin.layouts.app')

@section('title', __('messages.dashboard_sessions'))
@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_sessions')</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $course->title }}</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.courses.edit', $course) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.edit')</a>
        <a href="{{ route('admin.courses.sessions.create', $course) }}" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.create')</a>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-right">@lang('messages.session_title')</th>
                <th class="px-4 py-3 text-right">@lang('messages.session_date')</th>
                <th class="px-4 py-3 text-right">@lang('messages.session_time')</th>
                <th class="px-4 py-3 text-right">@lang('messages.session_meeting_url')</th>
                <th class="px-4 py-3 text-right">@lang('messages.actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sessions as $session)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $session->title }}</td>
                    <td class="px-4 py-3">{{ $session->date?->format('Y-m-d') }}</td>
                    <td class="px-4 py-3">{{ $session->start_time }} - {{ $session->end_time }}</td>
                    <td class="px-4 py-3">
                        @if($session->meeting_url)
                            <a href="{{ $session->meeting_url }}" target="_blank" rel="noopener" class="text-primary-500 hover:text-primary-700 text-xs">@lang('messages.view')</a>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                            <a href="{{ route('admin.courses.sessions.edit', [$course, $session]) }}" class="text-secondary-500 hover:text-secondary-700 text-sm">@lang('messages.edit')</a>
                            <form action="{{ route('admin.courses.sessions.destroy', [$course, $session]) }}" method="POST" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">@lang('messages.delete')</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">@lang('messages.no_data')</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $sessions->links() }}</div>
<div class="mt-4">
    <a href="{{ route('admin.courses.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; @lang('messages.dashboard_courses')</a>
</div>
@endsection
