@extends('admin.layouts.app')

@section('title', __('messages.dashboard_visits'))
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_visits')</h1>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.visits.index', ['period' => 1]) }}" class="px-3 py-1.5 text-sm rounded-md {{ $period == 1 ? 'bg-primary-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">@lang('messages.today')</a>
        <a href="{{ route('admin.visits.index', ['period' => 7]) }}" class="px-3 py-1.5 text-sm rounded-md {{ $period == 7 ? 'bg-primary-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">@lang('messages.last_7_days')</a>
        <a href="{{ route('admin.visits.index', ['period' => 30]) }}" class="px-3 py-1.5 text-sm rounded-md {{ $period == 30 ? 'bg-primary-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">@lang('messages.last_30_days')</a>
        <a href="{{ route('admin.visits.index', ['period' => 365]) }}" class="px-3 py-1.5 text-sm rounded-md {{ $period == 365 ? 'bg-primary-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">@lang('messages.this_year')</a>
    </div>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <p class="text-xs text-gray-500 uppercase">@lang('messages.total_visits')</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalVisits) }}</p>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <p class="text-xs text-gray-500 uppercase">@lang('messages.unique_visitors')</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($uniqueVisitors) }}</p>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <p class="text-xs text-gray-500 uppercase">@lang('messages.today_visits')</p>
        <p class="text-2xl font-bold text-primary-500 mt-1">{{ number_format($todayVisits) }}</p>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <p class="text-xs text-gray-500 uppercase">@lang('messages.today_unique')</p>
        <p class="text-2xl font-bold text-primary-500 mt-1">{{ number_format($todayUnique) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Chart --}}
    <div class="lg:col-span-2 bg-white rounded-lg border border-gray-200 p-4">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">@lang('messages.visits_chart') (@lang('messages.last_n_days', ['days' => $days]))</h3>
        @if($chartData->isNotEmpty())
            <div class="space-y-1">
                @php $maxVal = max($chartData->max('visits'), 1); @endphp
                @foreach($chartData as $row)
                    <div class="flex items-center gap-2 text-xs">
                        <span class="w-20 text-gray-500 text-left">{{ \Carbon\Carbon::parse($row->date)->format('M d') }}</span>
                        <div class="flex-1 bg-gray-100 rounded-full h-4 overflow-hidden">
                            <div class="bg-primary-400 h-full rounded-full" style="width: {{ ($row->visits / $maxVal) * 100 }}%"></div>
                        </div>
                        <span class="w-10 text-gray-700 font-medium text-right">{{ $row->visits }}</span>
                        <span class="w-8 text-gray-400">{{ $row->uniques }}</span>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center gap-4 mt-3 text-xs text-gray-400">
                <span>— @lang('messages.visits')</span>
                <span>— @lang('messages.uniques')</span>
            </div>
        @else
            <p class="text-sm text-gray-400">@lang('messages.no_visits_data')</p>
        @endif
    </div>

    {{-- Top Pages --}}
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">@lang('messages.top_pages')</h3>
        @if($topPages->isNotEmpty())
            <div class="space-y-2">
                @foreach($topPages as $row)
                    <div class="flex items-center justify-between">
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-700 truncate" title="/{{ $row->page }}">/{{ $row->page }}</p>
                                <div class="bg-gray-100 rounded-full h-1.5 mt-1 overflow-hidden">
                                <div class="bg-secondary-400 h-full rounded-full" style="width: {{ $total > 0 ? ($row->visits / $total) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                        <div class="text-right ml-3">
                            <p class="text-sm font-semibold text-gray-700">{{ $row->visits }}</p>
                            <p class="text-xs text-gray-400">{{ $row->uniques }} @lang('messages.uniques')</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-400">@lang('messages.no_visits_data')</p>
        @endif
    </div>
</div>
@endsection
