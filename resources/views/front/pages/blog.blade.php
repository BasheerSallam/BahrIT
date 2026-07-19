@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.blog_title'))
@section('meta_description', __('messages.blog_subtitle'))
@section('og_title', __('messages.blog_title'))
@section('og_description', __('messages.blog_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.blog_title'),
        'subtitle' => __('messages.blog_subtitle'),
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.nav_blog') => ''],
    ])

    {{-- Blog Content --}}
    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                {{-- Main Posts --}}
                <div class="md:col-span-2">
                    @forelse($posts ?? [] as $post)
                        <article class="card-primary mb-8 card-border-glow reveal" data-reveal-delay="{{ $loop->index * 80 }}">
                            <div class="aspect-video bg-gradient-to-br from-secondary-100 to-secondary-50 flex items-center justify-center text-secondary-300">
                                @if(!empty($post->featured_image))
                                    <img loading="lazy" src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                @endif
                            </div>
                            <div class="p-6 sm:p-8">
                                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-4">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 ml-1 rtl:ml-0 rtl:mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $post->created_at->format('M d, Y') }}
                                    </span>
                                    @if(!empty($post->category))
                                        <span class="px-3 py-1 bg-primary-50 text-primary-600 rounded-full font-medium text-xs">{{ $post->category->name }}</span>
                                    @endif
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900 mb-3">
                                    <a href="{{ route('blog.show', ['slug' => $post->slug, 'lang' => $locale]) }}" class="hover:text-primary-500 transition-colors">{{ $post->title }}</a>
                                </h2>
                                <p class="text-gray-600 leading-relaxed mb-6">{{ \Illuminate\Support\Str::limit(strip_tags($post->content ?? $post->excerpt ?? ''), 200) }}</p>
                                <a href="{{ route('blog.show', ['slug' => $post->slug, 'lang' => $locale]) }}" class="inline-flex items-center text-secondary-500 hover:text-secondary-600 font-medium transition-colors">
                                    {{ __('messages.read_more') }}
                                    <svg class="w-4 h-4 rtl:rotate-180 ml-1 rtl:ml-0 rtl:mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="text-center py-20">
                            <svg class="w-20 h-20 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            <p class="text-gray-400 text-lg">{{ __('messages.no_data') }}</p>
                        </div>
                    @endforelse

                    {{-- Pagination --}}
                    @if(method_exists($posts ?? '', 'links'))
                        <div class="mt-8">
                            {{ $posts->links() }}
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <aside class="md:col-span-1">
                    <div class="card-primary p-6 sticky top-24">
                        <h3 class="text-lg font-semibold text-primary-500 mb-4">{{ __('messages.dashboard_categories') }}</h3>
                        <ul class="space-y-2">
                            @forelse($categories ?? [] as $category)
                                <li>
                                    <a href="{{ route('blog', ['lang' => $locale, 'category' => $category->slug]) }}" class="flex items-center justify-between px-4 py-2 rounded-lg text-gray-600 hover:bg-primary-50 hover:text-primary-500 transition-colors text-sm">
                                        <span>{{ $category->name }}</span>
                                        <span class="bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full text-xs">{{ $category->posts_count ?? 0 }}</span>
                                    </a>
                                </li>
                            @empty
                                <li class="px-4 py-2 text-gray-400 text-sm">{{ __('messages.no_data') }}</li>
                            @endforelse
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
