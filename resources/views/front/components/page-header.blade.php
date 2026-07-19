<section class="relative min-h-[40vh] flex items-center justify-center overflow-hidden bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900">
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 -left-32 w-96 h-96 bg-secondary-400/15 rounded-full blur-[130px]"></div>
        <div class="absolute bottom-0 -right-32 w-[500px] h-[500px] bg-secondary-300/10 rounded-full blur-[150px]"></div>
        <svg class="absolute inset-0 w-full h-full opacity-[0.03]" viewBox="0 0 1000 1000" preserveAspectRatio="none">
            <defs><pattern id="ph{{ md5($title) }}" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"/></pattern></defs>
            <rect width="100%" height="100%" fill="url(#ph{{ md5($title) }})"/>
        </svg>
    </div>
    <div class="relative text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto {{ $extraClass ?? '' }}">
        @if(!empty($breadcrumbs))
            <nav class="flex items-center justify-center gap-2 text-sm text-white/60 mb-6" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    @foreach($breadcrumbs as $label => $url)
                        <li class="flex items-center gap-2">
                            @if($loop->last || empty($url))
                                <span class="text-white/90 font-medium" aria-current="page">{{ $label }}</span>
                            @else
                                <a href="{{ $url }}" class="hover:text-white transition-colors">{{ $label }}</a>
                                <svg class="w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ direction() === 'rtl' ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7' }}"/>
                                </svg>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif
        @if(!empty($badge))
            <span class="inline-block text-sm font-semibold text-secondary-300 tracking-widest uppercase mb-4">{{ $badge }}</span>
        @endif
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">{{ $title }}</h1>
        @if(!empty($subtitle))
            <p class="text-xl sm:text-2xl text-white/70 max-w-2xl mx-auto font-normal leading-relaxed">{{ $subtitle }}</p>
        @endif
        <div class="w-20 h-1 bg-gradient-to-r from-secondary-400 via-accent-500 to-primary-600 rounded-full mx-auto mt-8"></div>
    </div>
    <div class="absolute bottom-0 inset-x-0 overflow-hidden leading-[0] pointer-events-none select-none" style="height: 60px" aria-hidden="true">
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none" class="w-full h-full">
            <path d="M0,40Q72,60 144,50T288,55T432,45T576,50T720,40T864,45T1008,55T1152,50T1296,45T1440,50L1440,80L0,80Z" fill="white"/>
            <path d="M0,56Q60,45 120,52T240,48T360,55T480,50T600,52T720,48T840,55T960,50T1080,52T1200,48T1320,55T1440,52L1440,80L0,80Z" fill="white" opacity="0.4"/>
        </svg>
    </div>
</section>
