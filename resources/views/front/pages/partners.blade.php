@php $locale = app()->getLocale(); @endphp

@extends('front.layouts.app')

@section('title', __('messages.partners_title'))
@section('meta_description', __('messages.partners_subtitle'))
@section('og_title', __('messages.partners_title'))
@section('og_description', __('messages.partners_subtitle'))

@section('content')
    @include('front.components.page-header', [
        'title' => __('messages.partners_title'),
        'subtitle' => __('messages.partners_subtitle'),
    ])

    {{-- Partners Carousel --}}
    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @php $hasPartners = isset($partners) && count($partners) > 0; @endphp

            @if($hasPartners)
            <div x-data="{
                canScrollLeft: false,
                canScrollRight: true,
                checkScroll() {
                    const el = this.$refs.container;
                    if (!el) return;
                    this.canScrollLeft = el.scrollLeft > 5;
                    this.canScrollRight = el.scrollLeft < el.scrollWidth - el.clientWidth - 5;
                },
                scroll(dir) {
                    const el = this.$refs.container;
                    const cardW = el.querySelector('.card-item')?.offsetWidth || 260;
                    const gap = 24;
                    el.scrollBy({ left: dir * (cardW + gap), behavior: 'smooth' });
                    setTimeout(() => this.checkScroll(), 400);
                }
            }"
            x-init="$nextTick(() => checkScroll())"
            class="relative">

                <button x-show="canScrollLeft" x-cloak
                    @click="scroll(-1)"
                    class="absolute -left-2 sm:-left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white shadow-lg flex items-center justify-center hover:scale-110 hover:shadow-xl transition-all duration-200 rtl:scale-x-[-1]"
                    aria-label="{{ __('messages.previous') }}">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <div x-ref="container"
                    @scroll.debounce.50ms="checkScroll()"
                    class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-4 scrollbar-hide">
                    @foreach($partners as $partner)
                        <div class="card-item snap-start shrink-0 w-[260px] sm:w-[280px] lg:w-[260px]">
                            <div class="card-secondary card-border-glow p-8 flex items-center justify-center h-32 group hover:scale-[1.02] transition-all duration-300" data-reveal-delay="{{ $loop->index * 60 }}">
                                @if(!empty($partner->logo))
                                    <img loading="lazy" src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}" class="max-h-16 max-w-full object-contain opacity-70 hover:opacity-100 transition-all duration-300 group-hover:scale-110">
                                @elseif(!empty($partner->website))
                                    <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="w-full h-full flex items-center justify-center">
                                        <span class="text-gray-400 font-medium text-lg text-center group-hover:text-secondary-500 transition-colors">{{ $partner->name }}</span>
                                    </a>
                                @else
                                    <span class="text-gray-400 font-medium text-lg text-center group-hover:text-secondary-500 transition-colors">{{ $partner->name }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <button x-show="canScrollRight" x-cloak
                    @click="scroll(1)"
                    class="absolute -right-2 sm:-right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white shadow-lg flex items-center justify-center hover:scale-110 hover:shadow-xl transition-all duration-200 rtl:scale-x-[-1]"
                    aria-label="{{ __('messages.next') }}">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
            @else
                <div class="col-span-full empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-16 h-16 mx-auto mb-4 text-gray-300"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <p class="text-gray-500">{{ __('messages.no_data') }}</p>
                </div>
            @endif
        </div>
    </section>
@endsection
