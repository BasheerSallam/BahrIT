@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.contact_title'))
@section('meta_description', __('messages.contact_subtitle'))
@section('og_title', __('messages.contact_title'))
@section('og_description', __('messages.contact_subtitle'))

@if(!empty($settings['recaptcha_site_key']))
    @push('head')
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endpush
@endif

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.contact_title'),
        'subtitle' => __('messages.contact_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.nav_contact') => ''],
    ])

    {{-- Contact Content --}}
    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                {{-- Form --}}
                <div class="md:col-span-2">
                    <div class="card-primary card-border-glow p-8 sm:p-12">
                        @if(session('success'))
                            <div class="mb-8 bg-secondary-50 border border-secondary-200 text-secondary-700 rounded-xl p-4 flex items-center">
                                <svg class="w-5 h-5 ml-2 rtl:ml-0 rtl:mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ session('success') }}
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="mb-8 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 flex items-center">
                                <svg class="w-5 h-5 ml-2 rtl:ml-0 rtl:mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ session('error') }}
                            </div>
                        @endif
                        <form action="{{ route('contact.store', ['lang' => $locale]) }}" method="POST">
                            @csrf
                            {{-- Honeypot: hidden field to trap bots --}}
                            <div style="position: absolute; left: -9999px;" aria-hidden="true">
                                <label for="website">Website</label>
                                <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.contact_name') }}</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors text-sm @error('name') border-red-500 @enderror">
                                    @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.contact_email') }}</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors text-sm @error('email') border-red-500 @enderror">
                                    @error('email') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.contact_phone') }}</label>
                                    <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors text-sm @error('phone') border-red-500 @enderror">
                                    @error('phone') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.contact_subject') }}</label>
                                    <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors text-sm @error('subject') border-red-500 @enderror">
                                    @error('subject') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="service" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.contact_service') }}</label>
                                    <select name="service" id="service"
                                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors text-sm">
                                        <option value="">@lang('messages.select_service')</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->getTranslation('name', $locale) }}" {{ old('service') == $service->getTranslation('name', $locale) ? 'selected' : '' }}>{{ $service->getTranslation('name', $locale) }}</option>
                                        @endforeach
                                    </select>
                                    @error('service') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div class="mt-6">
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.contact_message') }}</label>
                                <textarea name="message" id="message" rows="5" required
                                          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors text-sm @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                                @error('message') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div class="mt-6">
                                @if(!empty($settings['recaptcha_site_key']))
                                    <div class="g-recaptcha mb-4" data-sitekey="{{ $settings['recaptcha_site_key'] }}" data-theme="light"></div>
                                    @error('g-recaptcha-response') <p class="text-sm text-red-500 mb-4">{{ $message }}</p> @enderror
                                @endif
                            </div>
                            <div class="mt-8">
                                <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-secondary-500 to-primary-600 text-white font-semibold rounded-xl hover:from-secondary-600 hover:to-primary-700 transition-all duration-300 shadow-lg shadow-secondary-500/30 hover:scale-[1.02] active:scale-[0.98]">
                                    <span class="flex items-center gap-2">
                                        {{ __('messages.contact_send') }}
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Contact Info --}}
                <aside class="md:col-span-1">
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8 sticky top-24">
                        <h3 class="text-xl font-bold text-primary-600 text-center mb-8">{{ __('messages.contact_info') }}</h3>
                        <div class="space-y-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-cyan-100 to-cyan-200 text-cyan-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-gray-900">{{ __('messages.contact_address') }}</h4>
                                    <p class="text-gray-500 text-sm mt-1">{{ $settings['address'] ?? __('messages.contact_address') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-cyan-100 to-cyan-200 text-cyan-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-gray-900">{{ __('messages.contact_email') }}</h4>
                                    <a href="mailto:{{ $settings['email'] ?? 'info@bahrit.com' }}" class="text-secondary-500 hover:text-secondary-600 text-sm transition-colors break-all">{{ $settings['email'] ?? 'info@bahrit.com' }}</a>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-cyan-100 to-cyan-200 text-cyan-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-gray-900">{{ __('messages.contact_phone') }}</h4>
                                    <a href="tel:{{ $settings['phone'] ?? '00967782788810' }}" class="text-secondary-500 hover:text-secondary-600 text-sm transition-colors" dir="ltr">{{ $settings['phone'] ?? '00967782788810' }}</a>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-cyan-100 to-cyan-200 text-cyan-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-gray-900">{{ __('messages.working_hours') }}</h4>
                                    <p class="text-gray-500 text-sm mt-1">{{ $settings['working_hours'] ?? __('messages.working_hours_text') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- ===== MAP ===== --}}
    <section class="pb-24 lg:pb-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card-primary overflow-hidden p-0">
                <div class="relative w-full" style="min-height: 400px;">
                    <iframe
                        src="https://www.google.com/maps?q={{ (float) ($settings['map_lat'] ?? '24.7136') }},{{ (float) ($settings['map_lng'] ?? '46.6753') }}&z=15&output=embed"
                        width="100%"
                        height="450"
                        style="border:0; display: block;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="{{ __('messages.contact_address') }}"
                    ></iframe>
                </div>
            </div>
        </div>
    </section>
@endsection
