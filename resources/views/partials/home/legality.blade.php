<section id="legality" class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-2">— {{ __('messages.sections.legality') }}</p>
        <h2 class="text-ink text-3xl font-black mb-8">{{ __('messages.sections.legality') }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($certifications as $cert)
                <div class="reveal bg-surface rounded-lg p-5 text-center border border-slate-200">
                    <div class="text-ink font-bold">{{ $cert->name }}</div>
                    @if($cert->number)<div class="text-muted text-xs mt-1">{{ $cert->number }}</div>@endif
                </div>
            @endforeach
        </div>
    </div>
</section>
