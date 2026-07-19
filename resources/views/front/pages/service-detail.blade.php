@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', $service->name)
@section('meta_description', strip_tags($service->description))
@section('og_title', $service->name)
@section('og_description', strip_tags($service->description))
@if(!empty($service->featured_image))
    @section('og_image', asset('storage/' . $service->featured_image))
@endif

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "{{ $service->name }}",
    "description": "{{ strip_tags($service->description) }}",
    "provider": {
        "@type": "Organization",
        "name": "{{ __('messages.site_name') }}",
        "url": "{{ url('/') }}"
    },
    @if(!empty($service->featured_image))
    "image": "{{ asset('storage/' . $service->featured_image) }}",
    @endif
    "url": "{{ url()->current() }}"
}
</script>
@endsection

@section('content')
    @include('front.components.page-header', [
        'title' => $service->name,
        'badge' => __('messages.services_title'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.nav_services') => route('services', ['lang' => $locale]), $service->name => ''],
    ])

    {{-- ===== SERVICE CONTENT ===== --}}
    <section class="py-24 lg:py-32">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card-primary card-border-glow rounded-3xl reveal">
                @if(!empty($service->featured_image))
                    <div class="aspect-video overflow-hidden">
                        <img loading="lazy" src="{{ Storage::url($service->featured_image) }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <div class="p-8 sm:p-12 lg:p-14">
                    @if(!empty($service->icon))
                        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-secondary-200 to-primary-300 text-primary-700 flex items-center justify-center mb-8 shadow-lg @if(!empty($service->featured_image)) -mt-16 relative z-10 ring-4 ring-white shadow-lg @endif">
                            {!! sanitize_svg_icon($service->icon) !!}
                        </div>
                    @endif
                    <div class="prose prose-lg max-w-none text-gray-600 leading-relaxed">
                        {!! nl2br(e($service->description)) !!}
                    </div>
                    <div class="mt-12 pt-8 border-t border-gray-100">
                        <a href="{{ route('services', ['lang' => $locale]) }}" class="inline-flex items-center px-7 py-3.5 bg-gradient-to-r from-secondary-500 to-primary-600 text-white font-semibold rounded-xl hover:from-secondary-600 hover:to-primary-700 transition-all duration-300 hover:scale-[1.02] shadow-lg shadow-secondary-500/25">
                            <svg class="w-5 h-5 mr-2 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7l-7-7 7-7"/></svg>
                            {{ __('messages.services_title') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection