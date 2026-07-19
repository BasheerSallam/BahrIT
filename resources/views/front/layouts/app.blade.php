<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ direction() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.site_name'))</title>
    <meta name="description" content="@yield('meta_description', __('messages.about_short'))">
    <meta name="keywords" content="@yield('meta_keywords', 'حلول تقنية, تحول رقمي, السعودية, بحر التكنولوجيا')">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- hreflang --}}
    @php
        $current = url('/');
        $path = request()->path();
        $arUrl = url('/' . $path . '?lang=ar');
        $enUrl = url('/' . $path . '?lang=en');
    @endphp
    <link rel="alternate" hreflang="ar" href="{{ $arUrl }}">
    <link rel="alternate" hreflang="en" href="{{ $enUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $enUrl }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('og_title', __('messages.site_name'))">
    <meta property="og:description" content="@yield('og_description', __('messages.about_short'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ __('messages.site_name') }}">
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_SA' : 'en_US' }}">
    <meta property="og:image" content="@yield('og_image', asset('images/logo.png'))">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', __('messages.site_name'))">
    <meta name="twitter:description" content="@yield('og_description', __('messages.about_short'))">
    <meta name="twitter:image" content="@yield('og_image', asset('images/logo.png'))">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    @stack('head')

    @if(\App\Models\Setting::get('head_code'))
        {!! \App\Models\Setting::get('head_code') !!}
    @endif

    {{-- Schema.org JSON-LD --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "{{ __('messages.site_name') }}",
        "url": "{{ url('/') }}",
        "logo": "{{ $siteLogo ?? asset('images/logo.png') }}",
        "contactPoint": {
            "@@type": "ContactPoint",
            "telephone": "{{ \App\Models\Setting::get('phone', '') }}",
            "contactType": "customer service",
            "availableLanguage": ["Arabic", "English"]
        },
        "sameAs": [
            @if(\App\Models\Setting::get('twitter'))"{{ \App\Models\Setting::get('twitter') }}",@endif
            @if(\App\Models\Setting::get('linkedin'))"{{ \App\Models\Setting::get('linkedin') }}",@endif
            @if(\App\Models\Setting::get('facebook'))"{{ \App\Models\Setting::get('facebook') }}",@endif
            @if(\App\Models\Setting::get('instagram'))"{{ \App\Models\Setting::get('instagram') }}",@endif
            @if(\App\Models\Setting::get('youtube'))"{{ \App\Models\Setting::get('youtube') }}",@endif
            @if(\App\Models\Setting::get('tiktok'))"{{ \App\Models\Setting::get('tiktok') }}"@endif
        ]
    }
    </script>

    @yield('schema')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .reveal, .reveal-left, .reveal-right, .reveal-scale {
            opacity: 0;
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal { transform: translateY(30px); }
        .reveal.reveal-visible { opacity: 1; transform: translateY(0); }
        .reveal-left { transform: translateX(-40px); }
        .reveal-left.reveal-visible { opacity: 1; transform: translateX(0); }
        .reveal-right { transform: translateX(40px); }
        .reveal-right.reveal-visible { opacity: 1; transform: translateX(0); }
        .reveal-scale { transform: scale(0.92); }
        .reveal-scale.reveal-visible { opacity: 1; transform: scale(1); }

        #scroll-progress {
            position: fixed; top: 0; left: 0; height: 3px;
            background: linear-gradient(90deg, #06b6d4, #f59e0b, #084c7f);
            z-index: 60; width: 0%;
            transition: width 0.1s linear;
            box-shadow: 0 0 8px rgba(6, 182, 212, 0.4);
        }

        .whatsapp-float {
            position: fixed; bottom: 24px; left: 24px; z-index: 50;
            display: flex; align-items: center; justify-content: center;
            width: 56px; height: 56px; border-radius: 50%;
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .whatsapp-float:hover {
            transform: scale(1.12);
            box-shadow: 0 8px 32px rgba(37, 211, 102, 0.5);
        }
        [dir="rtl"] .whatsapp-float { left: auto; right: 24px; }

        .gradient-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, theme('colors.primary.200'), transparent);
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal, .reveal-left, .reveal-right, .reveal-scale,
            .reveal.reveal-visible, .reveal-left.reveal-visible, .reveal-right.reveal-visible, .reveal-scale.reveal-visible {
                opacity: 1; transform: none; transition: none;
            }

        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="{{ font_class() }} antialiased bg-white text-gray-900" data-direction="{{ direction() }}">
    <a href="#main-content" class="skip-link sr-only focus:not-sr-only focus:absolute focus:top-4 focus:start-4 focus:z-[100] focus:px-6 focus:py-3 focus:bg-secondary-500 focus:text-white focus:rounded-xl focus:shadow-lg focus:text-sm focus:font-semibold">{{ __('messages.skip_to_content') }}</a>
    <div id="scroll-progress" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>

    @include('front.components.navigation')

    <main id="main-content" class="min-h-screen pt-20">
        @yield('content')
    </main>

    @include('front.components.footer')

    @if(\App\Models\Setting::get('chatbot_enabled', '0') === '1')
        @include('front.components.chat-widget')
    @endif

    <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp', '967782788810') }}?text={{ urlencode(__('messages.whatsapp_message')) }}"
       target="_blank" rel="noopener noreferrer"
       class="whatsapp-float"
       aria-label="{{ __('messages.contact_via_whatsapp') }}">
        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>

    @stack('scripts')

    @if(\App\Models\Setting::get('body_code'))
        {!! \App\Models\Setting::get('body_code') !!}
    @endif
</body>
</html>
