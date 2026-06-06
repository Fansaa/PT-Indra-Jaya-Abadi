<section class="bg-navy-dark py-12">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-white/40 text-xs font-bold tracking-[0.3em] text-center mb-8">{{ __('messages.sections.clients') }}</p>
        <div class="flex flex-wrap gap-4 justify-center">
            @foreach(['PT PLN','Krakatau Steel','Indonesia Power','PT Lestari Banten Energi'] as $c)
                <div class="bg-navy rounded px-5 py-3 text-white/60 text-sm font-bold">{{ $c }}</div>
            @endforeach
        </div>
    </div>
</section>
