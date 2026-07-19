@php
    $locale = app()->getLocale();
    $otherLocale = $locale === 'ar' ? 'en' : 'ar';
    $navItems = [
        ['route' => 'home', 'pattern' => 'home*', 'label' => __('messages.nav_home')],
        ['route' => 'about', 'pattern' => 'about*', 'label' => __('messages.nav_about')],
        ['route' => 'services', 'pattern' => 'services*', 'label' => __('messages.nav_services')],
        ['route' => 'solutions', 'pattern' => 'solutions*', 'label' => __('messages.nav_solutions')],
        ['route' => 'projects', 'pattern' => 'projects*', 'label' => __('messages.nav_projects')],
        ['route' => 'blog', 'pattern' => 'blog*', 'label' => __('messages.nav_blog')],
        ['route' => 'courses', 'pattern' => 'courses*', 'label' => __('messages.nav_courses')],
        ['route' => 'contact', 'pattern' => 'contact*', 'label' => __('messages.nav_contact')],
    ];
    if (!function_exists('isActive')) {
        function isActive($pattern) {
            return request()->routeIs($pattern);
        }
    }
@endphp
<nav class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm transition-all duration-300" role="navigation" aria-label="{{ __('messages.main_nav') }}"
     x-data="{ open: false, scrolled: false }"
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 })"
     :class="{ 'shadow-md border-b border-gray-100': scrolled }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-18 items-center">
            <a href="{{ route('home', ['lang' => $locale]) }}" class="flex items-center gap-3 group">
                <img src="{{ $headerLogo ?? asset('images/logo-header.png') }}" alt="{{ __('messages.site_name') }}" class="h-16 w-auto object-contain">
                <span class="hidden sm:block text-xs text-gray-400 font-medium px-2.5 py-0.5 rounded-full bg-gray-100/80">{{ __('messages.site_tagline') }}</span>
            </a>
            <div class="hidden lg:flex items-center gap-0.5">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route'], ['lang' => $locale]) }}"
                       {{ isActive($item['pattern']) ? 'aria-current="page"' : '' }}
                       class="px-3.5 py-2 text-sm font-medium rounded-lg transition-all duration-200
                        {{ isActive($item['pattern'])
                            ? 'text-white bg-gradient-to-r from-secondary-500 to-primary-600 shadow-sm'
                            : 'text-gray-600 hover:text-primary-600 hover:bg-primary-50/60' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="w-px h-6 bg-gray-200 mx-2"></div>
                <a href="{{ route('home', ['lang' => $otherLocale]) }}"
                    class="px-4 py-2 text-sm font-semibold rounded-lg border border-gray-200 text-gray-600 hover:border-primary-300 hover:text-primary-600 hover:bg-primary-50/40 transition-all duration-200">
                    {{ __('messages.language_switch') }}
                </a>
            </div>
            <button @click="open = !open" class="lg:hidden p-2.5 rounded-xl text-gray-600 hover:bg-gray-100/80 transition-all" :aria-expanded="open" aria-label="{{ __('messages.menu') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': !open}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path :class="{'hidden': !open, 'inline-flex': open}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    <div :class="{'block': open, 'hidden': !open}" class="lg:hidden border-t border-gray-100 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 space-y-1">
            @foreach($navItems as $item)
                <a href="{{ route($item['route'], ['lang' => $locale]) }}"
                   {{ isActive($item['pattern']) ? 'aria-current="page"' : '' }}
                   class="block px-4 py-2.5 text-sm font-medium rounded-lg transition-all duration-200
                   {{ isActive($item['pattern'])
                        ? 'text-white bg-gradient-to-r from-secondary-500 to-primary-600'
                        : 'text-gray-600 hover:text-primary-600 hover:bg-primary-50/50' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-2 mt-2 border-t border-gray-100">
                <a href="{{ route('home', ['lang' => $otherLocale]) }}"
                   class="block px-4 py-2.5 text-sm font-semibold rounded-lg border border-gray-200 text-gray-600 text-center hover:border-primary-300 hover:text-primary-600">
                    {{ __('messages.language_switch') }}
                </a>
            </div>
        </div>
    </div>
</nav>
