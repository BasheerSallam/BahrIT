@extends('admin.layouts.app')

@section('title', __('messages.edit'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_certificates') - @lang('messages.edit')</h1>
</div>

<form action="{{ route('admin.certificates.update', $certificate) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="participant_id" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.participant_name') <span class="text-red-500">*</span></label>
            <select name="participant_id" id="participant_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                @foreach($participants as $p)
                    <option value="{{ $p->id }}" {{ old('participant_id', $certificate->participant_id) == $p->id ? 'selected' : '' }}>{{ $p->name }} - {{ $p->phone }}</option>
                @endforeach
            </select>
            @error('participant_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="course_id" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.dashboard_courses') <span class="text-red-500">*</span></label>
            <select name="course_id" id="course_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                @foreach($courses as $c)
                    <option value="{{ $c->id }}" {{ old('course_id', $certificate->course_id) == $c->id ? 'selected' : '' }}>{{ $c->title }}</option>
                @endforeach
            </select>
            @error('course_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="issued_date" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.certificate_issued_date') <span class="text-red-500">*</span></label>
            <input type="date" name="issued_date" id="issued_date" value="{{ old('issued_date', $certificate->issued_date?->format('Y-m-d')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('issued_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="pdf_path" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.certificate_download') PDF</label>
            @if($certificate->pdf_path)
                <div class="mb-2">
                    <a href="{{ asset('storage/' . $certificate->pdf_path) }}" target="_blank" rel="noopener" class="text-primary-500 text-sm">@lang('messages.certificate_download')</a>
                </div>
            @endif
            <input type="file" name="pdf_path" id="pdf_path" accept=".pdf" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            @error('pdf_path')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="mt-6 flex items-center space-x-4 rtl:space-x-reverse">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
        <a href="{{ route('admin.certificates.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.cancel')</a>
    </div>
</form>
@endsection
