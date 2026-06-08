@props(['title', 'subtitle' => null, 'bg' => 'images/bg_head1-1024x421.jpg'])
<section class="relative pt-32 pb-14 overflow-hidden">
    <div class="absolute inset-0">
        <img src="{{ asset($bg) }}" alt="" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-navy-dark/80"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-5">
        <h1 id="ph-title" class="text-white text-4xl md:text-5xl font-black mb-2">{{ $title }}</h1>
        @if($subtitle)
            <p id="ph-sub" class="text-white/60 text-base">{{ $subtitle }}</p>
        @endif
        <div id="ph-breadcrumb" class="flex items-center gap-2 mt-4 text-sm text-white/60">
            <a href="{{ url('/') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.home') }}</a>
            <span>/</span>
            <span class="text-white/70">{{ $title }}</span>
        </div>
    </div>
</section>
