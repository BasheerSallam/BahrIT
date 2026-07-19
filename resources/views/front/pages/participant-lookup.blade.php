@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.participants_title'))
@section('meta_description', __('messages.participants_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.participants_title'),
        'subtitle' => __('messages.participants_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.participants_title') => ''],
    ])

    <section class="py-24 lg:py-32">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card-primary p-8 reveal">
                <form action="{{ route('participants.search', ['lang' => $locale]) }}" method="POST" class="flex gap-4">
                    @csrf
                    <div class="flex-1">
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="{{ __('messages.participant_search_phone') }}" class="w-full px-5 py-3 text-base rounded-xl border border-gray-300 focus:ring-primary-500 focus:border-primary-500" required>
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="px-8 py-3 bg-primary-500 text-white font-semibold rounded-xl hover:bg-primary-600 transition-colors shadow-md shrink-0">
                        @lang('messages.participant_search_btn')
                    </button>
                </form>
            </div>

            @if(session('error'))
                <div class="mt-8 p-6 bg-red-50 border border-red-200 rounded-2xl text-center">
                    <p class="text-red-600">{{ session('error') }}</p>
                </div>
            @endif

            @if(isset($participant))
                <div class="mt-12 space-y-8">
                    <div class="card-primary p-8 reveal">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">@lang('messages.participant_name')</h2>
                        <div class="grid sm:grid-cols-3 gap-6">
                            <div>
                                <span class="text-sm text-gray-500 block">@lang('messages.participant_name')</span>
                                <span class="font-semibold text-gray-800">{{ $participant->name }}</span>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500 block">@lang('messages.participant_phone')</span>
                                <span class="font-semibold text-gray-800">{{ $participant->phone }}</span>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500 block">@lang('messages.participant_email')</span>
                                <span class="font-semibold text-gray-800">{{ $participant->email ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    @if($participant->courses->count())
                        <div class="card-primary p-8 reveal">
                            <h2 class="text-xl font-bold text-gray-800 mb-6">@lang('messages.participant_courses')</h2>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="bg-gray-50 border-b border-gray-200">
                                            <th class="px-4 py-3 text-right">@lang('messages.dashboard_courses')</th>
                                            <th class="px-4 py-3 text-right">@lang('messages.participant_registered_at')</th>
                                            <th class="px-4 py-3 text-right">@lang('messages.participant_attendance')</th>
                                            <th class="px-4 py-3 text-right">@lang('messages.participant_completion')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($participant->courses as $course)
                                            <tr class="border-b border-gray-100">
                                                <td class="px-4 py-3 font-medium">{{ $course->title }}</td>
                                                <td class="px-4 py-3 text-gray-500">{{ $course->pivot->registered_at?->format('Y-m-d') }}</td>
                                                <td class="px-4 py-3">{{ $course->pivot->attendance_percentage ?? '-' }}%</td>
                                                <td class="px-4 py-3">
                                                    @php
                                                        $completionColors = ['pending' => 'bg-yellow-100 text-yellow-700', 'completed' => 'bg-green-100 text-green-700', 'failed' => 'bg-red-100 text-red-700'];
                                                    @endphp
                                                    <span class="px-2 py-1 text-xs rounded-full {{ $completionColors[$course->pivot->completion_status] ?? 'bg-gray-100' }}">
                                                        {{ $course->pivot->completion_status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    @if($participant->certificates->count())
                        <div class="card-primary p-8 reveal">
                            <h2 class="text-xl font-bold text-gray-800 mb-6">@lang('messages.participant_certificates')</h2>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="bg-gray-50 border-b border-gray-200">
                                            <th class="px-4 py-3 text-right">@lang('messages.dashboard_courses')</th>
                                            <th class="px-4 py-3 text-right">@lang('messages.certificate_number')</th>
                                            <th class="px-4 py-3 text-right">@lang('messages.certificate_issued_date')</th>
                                            <th class="px-4 py-3 text-right">@lang('messages.certificate_download')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($participant->certificates as $cert)
                                            <tr class="border-b border-gray-100">
                                                <td class="px-4 py-3 font-medium">{{ $cert->course?->title }}</td>
                                                <td class="px-4 py-3 font-mono text-xs">{{ $cert->certificate_number }}</td>
                                                <td class="px-4 py-3 text-gray-500">{{ $cert->issued_date?->format('Y-m-d') }}</td>
                                                <td class="px-4 py-3">
                                                    <a href="{{ route('certificates.verify', $cert->certificate_number) }}" class="text-primary-500 hover:text-primary-700 text-sm">@lang('messages.certificate_verify')</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
