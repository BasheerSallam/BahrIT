@extends('admin.layouts.app')

@section('title', __('messages.dashboard_participants'))
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_participants')</h1>
    <a href="{{ route('admin.participants.create') }}" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.create')</a>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-right">@lang('messages.participant_name')</th>
                <th class="px-4 py-3 text-right">@lang('messages.participant_phone')</th>
                <th class="px-4 py-3 text-right">@lang('messages.participant_email')</th>
                <th class="px-4 py-3 text-right">@lang('messages.dashboard_courses')</th>
                <th class="px-4 py-3 text-right">@lang('messages.actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($participants as $p)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ $p->name }}</td>
                    <td class="px-4 py-3">{{ $p->phone }}</td>
                    <td class="px-4 py-3">{{ $p->email ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $p->courses_count }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                            <a href="{{ route('admin.participants.edit', $p) }}" class="text-secondary-500 hover:text-secondary-700 text-sm">@lang('messages.edit')</a>
                            <form action="{{ route('admin.participants.destroy', $p) }}" method="POST" onsubmit="return confirm('@lang('messages.confirm_delete')')">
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
<div class="mt-4">{{ $participants->links() }}</div>
@endsection
