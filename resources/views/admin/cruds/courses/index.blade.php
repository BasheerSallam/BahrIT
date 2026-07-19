@extends('admin.layouts.app')

@section('title', __('messages.dashboard_courses'))
@push('head')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
@endpush
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_courses')</h1>
    <a href="{{ route('admin.courses.create') }}" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.course_add')</a>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden" x-data="sortableTable('{{ route('admin.courses.reorder') }}')">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-right w-8"></th>
                <th class="px-4 py-3 text-right">@lang('messages.title')</th>
                <th class="px-4 py-3 text-right">@lang('messages.course_image')</th>
                <th class="px-4 py-3 text-right">@lang('messages.course_trainer')</th>
                <th class="px-4 py-3 text-right">@lang('messages.course_status')</th>
                <th class="px-4 py-3 text-right">@lang('messages.order')</th>
                <th class="px-4 py-3 text-right">@lang('messages.actions')</th>
            </tr>
        </thead>
        <tbody id="sortable-table" class="cursor-default">
            @forelse($courses as $course)
                <tr class="border-b border-gray-100 hover:bg-gray-50" data-id="{{ $course->id }}">
                    <td class="px-4 py-3 cursor-grab active:cursor-grabbing text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M7 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM7 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM7 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg>
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $course->title }}</td>
                    <td class="px-4 py-3">
                        @if($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}" class="w-16 h-10 object-cover rounded">
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ $course->trainer }}</td>
                    <td class="px-4 py-3">
                        @php
                            $statusColors = ['upcoming' => 'bg-blue-100 text-blue-700', 'in_progress' => 'bg-green-100 text-green-700', 'completed' => 'bg-gray-100 text-gray-700'];
                            $color = $statusColors[$course->status] ?? 'bg-gray-100 text-gray-500';
                        @endphp
                        <span class="px-2 py-1 text-xs rounded-full {{ $color }}">
                            {{ __("messages.course_{$course->status}") }}
                        </span>
                    </td>
                    <td class="px-4 py-3">{{ $course->sort_order }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-3 rtl:space-x-reverse">
                            <a href="{{ route('admin.courses.sessions.index', $course) }}" class="text-xs px-2 py-1 bg-blue-50 text-blue-600 rounded hover:bg-blue-100" title="@lang('messages.dashboard_sessions')">@lang('messages.dashboard_sessions')</a>
                            <a href="{{ route('admin.courses.videos.index', $course) }}" class="text-xs px-2 py-1 bg-purple-50 text-purple-600 rounded hover:bg-purple-100" title="@lang('messages.dashboard_videos')">@lang('messages.dashboard_videos')</a>
                            <a href="{{ route('admin.courses.edit', $course) }}" class="text-secondary-500 hover:text-secondary-700 text-sm">@lang('messages.edit')</a>
                            <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">@lang('messages.delete')</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">@lang('messages.no_data')</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $courses->links() }}</div>
@endsection

@push('scripts')
<script>
function sortableTable(url) {
    return {
        init() {
            const el = document.getElementById('sortable-table');
            if (!el) return;
            Sortable.create(el, {
                handle: 'td:first-child',
                animation: 150,
                ghostClass: 'bg-primary-50',
                onEnd: (evt) => {
                    const items = [];
                    el.querySelectorAll('tr').forEach((row, index) => {
                        const id = row.dataset.id;
                        if (id) items.push({ id: parseInt(id), sort_order: index + 1 });
                    });
                    if (!items.length) return;
                    fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                        body: JSON.stringify({ items }),
                    }).then(r => r.json()).then(data => {
                        el.querySelectorAll('tr').forEach((row, index) => {
                            const td = row.querySelector('td:nth-child(5)');
                            if (td) td.textContent = index + 1;
                        });
                    });
                }
            });
        }
    };
}
</script>
@endpush
