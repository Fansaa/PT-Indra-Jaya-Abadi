@extends('layouts.app')
@section('title', __('messages.nav.gallery'))
@section('content')
<x-page-header title="{{ __('messages.nav.gallery') }}" subtitle="Dokumentasi foto dari berbagai proyek yang telah kami kerjakan." />
<section class="bg-white py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" id="gallery-grid">
            @forelse($photos as $photo)
                <button class="gallery-item rounded-lg overflow-hidden group aspect-square" data-src="{{ asset($photo->image) }}">
                    <img src="{{ asset($photo->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy" alt="{{ $photo->title }}">
                </button>
            @empty
                {{-- Fallback gambar dari public/images --}}
                @foreach([
                    'images/IMG-20130514-00323_n.jpg','images/IMG-20130702-00431_n.jpg',
                    'images/20140314_180412.jpg','images/20140415_163757.jpg',
                    'images/20140606_094835.jpg','images/20140609_095711.jpg',
                    'images/20141212_140914.jpg','images/20150420_095922.jpg',
                    'images/20170728_083156-1024x768.jpg','images/20170729_112440-1024x768.jpg',
                    'images/20170808_111534-1024x768.jpg','images/20171120_162657-1024x768.jpg',
                    'images/Pekerjaan-PUMPIT.jpg','images/Pekerjaan-saluran-water-discharge.jpg',
                ] as $img)
                    <button class="gallery-item rounded-lg overflow-hidden group aspect-square" data-src="{{ asset($img) }}">
                        <img src="{{ asset($img) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy" alt="Gallery">
                    </button>
                @endforeach
            @endforelse
        </div>
    </div>
    <div id="lightbox" class="fixed inset-0 bg-black/95 z-[60] hidden items-center justify-center p-6">
        <button id="lightbox-close" class="absolute top-6 right-6 text-white/60 hover:text-white text-3xl leading-none">✕</button>
        <img id="lightbox-img" src="" class="max-h-[85vh] max-w-full rounded-lg" alt="">
    </div>
</section>
@endsection
