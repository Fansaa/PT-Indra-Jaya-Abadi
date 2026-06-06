@extends('layouts.app')
@section('title', __('messages.nav.equipment'))
@section('content')
<section class="pt-32 pb-20 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        <h1 class="text-ink text-4xl font-black mb-8">{{ __('messages.nav.equipment') }}</h1>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach($equipment as $item)
                <div class="reveal bg-surface rounded-lg overflow-hidden">
                    <div class="h-40 bg-navy flex items-center justify-center text-white/30 text-xs">
                        @if($item->image)<img src="{{ asset('storage/'.$item->image) }}" class="w-full h-full object-cover" alt="">@else Foto @endif
                    </div>
                    <div class="p-4">
                        <h3 class="text-ink font-bold">{{ $item->localized('name') }}</h3>
                        <p class="text-muted text-xs">{{ $item->type }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
