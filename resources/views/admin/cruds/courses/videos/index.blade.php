@extends('admin.layouts.app')

@section('title', __('messages.dashboard_videos'))
@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_videos')</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $course->title }}</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.courses.edit', $course) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.edit')</a>
        <a href="{{ route('admin.courses.videos.create', $course) }}" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.create')</a>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-right">@lang('messages.video_title')</th>
                <th class="px-4 py-3 text-right">@lang('messages.video_duration')</th>
                <th class="px-4 py-3 text-right">@lang('messages.video_recorded_date')</th>
                <th class="px-4 py-3 text-right">@lang('messages.actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($videos as $video)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $video->title }}</td>
                    <td class="px-4 py-3">{{ $video->duration ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $video->recorded_date?->format('Y-m-d') ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                            <a href="{{ route('admin.courses.videos.edit', [$course, $video]) }}" class="text-secondary-500 hover:text-secondary-700 text-sm">@lang('messages.edit')</a>
                            <form action="{{ route('admin.courses.videos.destroy', [$course, $video]) }}" method="POST" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">@lang('messages.delete')</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">@lang('messages.no_data')</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $videos->links() }}</div>
<div class="mt-4">
    <a href="{{ route('admin.courses.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; @lang('messages.dashboard_courses')</a>
</div>
@endsection
