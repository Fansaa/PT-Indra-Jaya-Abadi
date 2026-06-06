@extends('layouts.app')
@section('title', __('messages.nav.gallery'))
@section('content')
<section class="pt-32 pb-20 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        <h1 class="text-ink text-4xl font-black mb-8">{{ __('messages.nav.gallery') }}</h1>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4" id="gallery-grid">
            @foreach($photos as $photo)
                <button class="gallery-item rounded-lg overflow-hidden" data-src="{{ asset('storage/'.$photo->image) }}">
                    <img src="{{ asset('storage/'.$photo->image) }}" class="w-full h-56 object-cover" loading="lazy" alt="{{ $photo->title }}">
                </button>
            @endforeach
        </div>
    </div>
    <div id="lightbox" class="fixed inset-0 bg-black/90 z-[60] hidden items-center justify-center p-6">
        <img id="lightbox-img" src="" class="max-h-[85vh] max-w-full rounded-lg" alt="">
    </div>
</section>
@endsection
