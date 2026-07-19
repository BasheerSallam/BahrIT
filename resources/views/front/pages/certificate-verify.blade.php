@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.certificate_verify'))
@section('meta_description', __('messages.certificate_verify'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.certificate_verify'),
        'subtitle' => __('messages.certificate_number') . ': ' . $certificateNumber,
    ])

    <section class="py-24 lg:py-32">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($certificate)
                <div class="card-primary p-8 lg:p-12 reveal text-center">
                    <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-green-600 mb-2">@lang('messages.certificate_valid')</h2>
                    <p class="text-gray-500 mb-8">@lang('messages.certificate_number'): <span class="font-mono font-bold text-gray-800">{{ $certificate->certificate_number }}</span></p>

                    <div class="max-w-md mx-auto space-y-4 text-right">
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-800">{{ $certificate->participant->name }}</span>
                            <span class="text-gray-500">@lang('messages.certificate_holder')</span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-800">{{ $certificate->course->title }}</span>
                            <span class="text-gray-500">@lang('messages.dashboard_courses')</span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-800">{{ $certificate->issued_date?->format('Y-m-d') }}</span>
                            <span class="text-gray-500">@lang('messages.certificate_issued_date')</span>
                        </div>
                    </div>

                    @if($certificate->pdf_path)
                        <div class="mt-8">
                            <a href="{{ asset('storage/' . $certificate->pdf_path) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-500 text-white font-semibold rounded-xl hover:bg-primary-600 transition-colors shadow-md">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                @lang('messages.certificate_download')
                            </a>
                        </div>
                    @endif
                </div>
            @else
                <div class="card-primary p-8 lg:p-12 reveal text-center">
                    <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-red-600 mb-2">@lang('messages.certificate_invalid')</h2>
                    <p class="text-gray-500">@lang('messages.certificate_not_found')</p>
                </div>
            @endif

            <div class="text-center mt-8">
                <a href="{{ route('participants.lookup', ['lang' => $locale]) }}" class="text-primary-500 hover:text-primary-700 text-sm">&larr; @lang('messages.participants_title')</a>
            </div>
        </div>
    </section>
@endsection
