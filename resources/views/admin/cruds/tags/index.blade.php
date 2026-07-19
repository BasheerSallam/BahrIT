@extends('admin.layouts.app')

@section('title', __('messages.dashboard_tags'))
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_tags')</h1>
    <a href="{{ route('admin.tags.create') }}" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.create')</a>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-right">@lang('messages.title')</th>
                <th class="px-4 py-3 text-right">@lang('messages.slug')</th>
                <th class="px-4 py-3 text-right">@lang('messages.actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tags as $tag)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $tag->name }}</td>
                    <td class="px-4 py-3">{{ $tag->slug }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                            <a href="{{ route('admin.tags.edit', $tag) }}" class="text-secondary-500 hover:text-secondary-700 text-sm">@lang('messages.edit')</a>
                            <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">@lang('messages.delete')</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-4 py-6 text-center text-gray-500">@lang('messages.no_data')</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $tags->links() }}
</div>
@endsection
