@extends('admin.layouts.app')

@section('title', __('messages.dashboard_projects'))
@push('head')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
@endpush
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_projects')</h1>
    <a href="{{ route('admin.projects.create') }}" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.create')</a>
</div>

<form method="GET" class="mb-6 flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="@lang('messages.search')..." class="rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
    <select name="status" class="rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
        <option value="">@lang('messages.status')</option>
        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>@lang('messages.active')</option>
        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>@lang('messages.inactive')</option>
    </select>
    <button type="submit" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.search')</button>
</form>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden" x-data="sortableTable('{{ route('admin.projects.reorder') }}')">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-right w-8"></th>
                <th class="px-4 py-3 text-right">@lang('messages.title')</th>
                <th class="px-4 py-3 text-right">@lang('messages.client')</th>
                <th class="px-4 py-3 text-right">@lang('messages.date')</th>
                <th class="px-4 py-3 text-right">@lang('messages.order')</th>
                <th class="px-4 py-3 text-right">@lang('messages.status')</th>
                <th class="px-4 py-3 text-right">@lang('messages.actions')</th>
            </tr>
        </thead>
        <tbody id="sortable-table" class="cursor-default">
            @forelse($projects as $project)
                <tr class="border-b border-gray-100 hover:bg-gray-50" data-id="{{ $project->id }}">
                    <td class="px-4 py-3 cursor-grab active:cursor-grabbing text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M7 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM7 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM7 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg>
                    </td>
                    <td class="px-4 py-3">{{ $project->title }}</td>
                    <td class="px-4 py-3">{{ $project->client_name }}</td>
                    <td class="px-4 py-3">{{ $project->project_date ? $project->project_date->format('Y-m-d') : '-' }}</td>
                    <td class="px-4 py-3">{{ $project->sort_order }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded-full {{ $project->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $project->is_active ? __('messages.active') : __('messages.inactive') }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-secondary-500 hover:text-secondary-700 text-sm">@lang('messages.edit')</a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">@lang('messages.delete')</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">@lang('messages.no_data')</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $projects->links() }}
</div>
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
