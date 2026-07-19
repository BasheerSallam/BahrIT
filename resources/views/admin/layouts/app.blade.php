<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ direction() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.dashboard_title')) | {{ __('messages.site_name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="{{ font_class() }} antialiased bg-gray-100" x-data="{ sidebarOpen: true }">
    <aside class="fixed top-0 bottom-0 {{ direction() === 'rtl' ? 'right-0' : 'left-0' }} z-40 w-64 bg-primary-700 text-white transform transition-transform duration-200"
           :class="sidebarOpen ? 'translate-x-0' : '{{ direction() === 'rtl' ? 'translate-x-full' : '-translate-x-full' }}'">
        <div class="p-4 border-b border-primary-600">
            <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold">{{ __('messages.site_name') }}</a>
        </div>
        <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100%-4rem)]">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.dashboard*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_home')
            </a>
            <a href="{{ route('admin.services.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.services.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_services')
            </a>
            <a href="{{ route('admin.solutions.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.solutions.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_solutions')
            </a>
            <a href="{{ route('admin.clients.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.clients.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_clients')
            </a>
            <a href="{{ route('admin.partners.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.partners.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_partners')
            </a>
            <a href="{{ route('admin.courses.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.courses.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_courses')
            </a>
            <a href="{{ route('admin.projects.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.projects.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_projects')
            </a>
            <a href="{{ route('admin.posts.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.posts.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_posts')
            </a>
            <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.categories.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_categories')
            </a>
            <a href="{{ route('admin.tags.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.tags.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_tags')
            </a>
            <a href="{{ route('admin.messages.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.messages.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_messages')
            </a>
            <a href="{{ route('admin.comments.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.comments.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_comments')
            </a>
            <a href="{{ route('admin.media.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.media.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_media')
            </a>
            <a href="{{ route('admin.page-sections.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.page-sections.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_page_sections')
            </a>
            <a href="{{ route('admin.settings.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.settings.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_settings')
            </a>
            <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.users.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_users')
            </a>
            <a href="{{ route('admin.roles.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.roles.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_roles')
            </a>
            <a href="{{ route('admin.logs.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.logs.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_logs')
            </a>
            <a href="{{ route('admin.visits.index') }}" class="block px-4 py-2 rounded-md text-sm {{ request()->routeIs('admin.visits.*') ? 'bg-primary-500 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                @lang('messages.dashboard_visits')
            </a>
            <hr class="border-primary-600 my-4">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="block px-4 py-2 rounded-md text-sm text-primary-100 hover:bg-primary-600">
                @lang('messages.nav_home')
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-right px-4 py-2 rounded-md text-sm text-primary-100 hover:bg-primary-600">
                    @lang('messages.dashboard_logout')
                </button>
            </form>
        </nav>
    </aside>

    <div :class="sidebarOpen ? '{{ direction() === 'rtl' ? 'mr-64' : 'ml-64' }}' : 'ml-0 mr-0'" class="transition-all duration-200">
        <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div class="flex items-center space-x-4 rtl:space-x-reverse">
                <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                <a href="{{ route('home', ['lang' => app()->getLocale() === 'ar' ? 'en' : 'ar']) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="text-sm text-secondary-500 hover:text-secondary-600">
                    @lang('messages.language_switch')
                </a>
            </div>
        </header>

        <main class="p-6">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded-md text-sm">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
