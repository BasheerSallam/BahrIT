@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', $post->meta_title ?: $post->title)
@section('meta_description', strip_tags($post->meta_description ?: \Illuminate\Support\Str::limit($post->excerpt ?: $post->content, 160)))
@section('og_title', $post->meta_title ?: $post->title)
@section('og_description', strip_tags($post->meta_description ?: \Illuminate\Support\Str::limit($post->excerpt ?: $post->content, 160)))
@section('og_type', 'article')
@if(!empty($post->featured_image))
    @section('og_image', asset('storage/' . $post->featured_image))
@endif

@section('content')
    @include('front.components.page-header', [
        'title' => $post->title,
        'badge' => __('messages.blog_title'),
        'extraClass' => 'py-20 lg:py-28',
        'breadcrumbs' => [__('messages.nav_home') => route('home', ['lang' => $locale]), __('messages.nav_blog') => route('blog', ['lang' => $locale]), $post->title => ''],
    ])

    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10">
                <div class="md:col-span-2 reveal">
                    <article class="card-primary card-border-glow">
                        @if(!empty($post->featured_image))
                            <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" loading="lazy" class="w-full aspect-video object-cover">
                        @else
                            <div class="aspect-video bg-gradient-to-br from-secondary-100 to-secondary-50 flex items-center justify-center text-secondary-300">
                                <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                        <div class="p-6 sm:p-10 lg:p-12">
                            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-6 pb-6 border-b border-gray-100">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $post->created_at->format('F d, Y') }}
                                </span>
                                @if(!empty($post->category))
                                    <span class="px-3 py-1 bg-gradient-to-r from-primary-50 to-primary-100 text-primary-600 rounded-full font-medium text-xs">{{ $post->category->name }}</span>
                                @endif
                            </div>
                            <div class="prose prose-lg max-w-none text-gray-600 leading-relaxed">
                                {!! nl2br(e($post->content ?? '')) !!}
                            </div>
                            <div class="mt-10 pt-6 border-t border-gray-100">
                                <a href="{{ route('blog', ['lang' => $locale]) }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-secondary-500 to-primary-600 text-white font-semibold rounded-xl hover:from-secondary-600 hover:to-primary-700 transition-all duration-300 shadow-lg shadow-secondary-500/25 hover:scale-[1.02]">
                                    <svg class="w-5 h-5 rtl:rotate-180 mr-2 rtl:mr-0 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7l-7-7 7-7"/></svg>
                                    {{ __('messages.blog_title') }}
                                </a>
                            </div>
                        </div>
                    </article>

                    {{-- Comments Section --}}
                    <div class="mt-10">
                        <h3 class="text-xl font-semibold text-primary-500 mb-6">@lang('messages.comments_title') ({{ $post->approvedComments->count() }})</h3>

                        @forelse($post->approvedComments as $comment)
                            <div class="bg-white rounded-xl p-6 border border-gray-200 mb-4">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-secondary-100 to-primary-100 flex items-center justify-center text-primary-600 font-semibold text-sm">
                                        {{ strtoupper(substr($comment->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 text-sm">{{ $comment->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm leading-relaxed">{{ $comment->body }}</p>
                            </div>
                        @empty
                            <p class="text-gray-400 text-sm">@lang('messages.no_comments')</p>
                        @endforelse
                    </div>

                    {{-- Comment Form --}}
                    <div class="mt-10 bg-white rounded-xl p-6 sm:p-8 border border-gray-200">
                        <h3 class="text-lg font-semibold text-primary-500 mb-6">@lang('messages.leave_comment')</h3>

                        @if(session('success'))
                            <div class="mb-4 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded-md text-sm">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="mb-4 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded-md text-sm">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('blog.comment', ['slug' => $post->slug, 'lang' => $locale]) }}" method="POST">
                            @csrf
                            <div style="display:none">
                                <input type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.comment_name')</label>
                                    <input type="text" name="name" id="name" required maxlength="255" value="{{ old('name') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.comment_email')</label>
                                    <input type="email" name="email" id="email" required maxlength="255" value="{{ old('email') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="body" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.comment_text')</label>
                                <textarea name="body" id="body" required maxlength="2000" rows="4" placeholder="@lang('messages.comment_placeholder')" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">{{ old('body') }}</textarea>
                                @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-secondary-500 to-primary-600 text-white font-semibold rounded-xl hover:from-secondary-600 hover:to-primary-700 transition-all duration-300 text-sm">
                                @lang('messages.comment_submit')
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Sidebar --}}
                <aside class="md:col-span-1">
                    <div class="card-primary card-border-glow p-6 sticky top-24 reveal" data-reveal-delay="200">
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
