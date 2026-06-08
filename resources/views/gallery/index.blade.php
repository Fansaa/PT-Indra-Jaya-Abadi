@extends('layouts.app')
@section('title', __('messages.nav.gallery').' — '.setting('company_name'))
@section('meta', __('messages.pages.gallery_subtitle'))
@section('content')
<x-page-header title="{{ __('messages.nav.gallery') }}" subtitle="{{ __('messages.pages.gallery_subtitle') }}" />
<section class="bg-white py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @forelse($photos as $photo)
                @php
                    $basename = pathinfo($photo->image, PATHINFO_FILENAME);
                    $thumb = 'images/thumbs/' . $basename . '.webp';
                    $thumbSrc = file_exists(public_path($thumb)) ? asset($thumb) : $photo->image_url;
                @endphp
                <div class="reveal group cursor-pointer"
                     data-src="{{ $photo->image_url }}"
                     data-date="{{ $photo->created_at->locale(app()->getLocale())->translatedFormat('F Y') }}"
                     onclick="openGalleryLightbox(this.dataset.src, this.dataset.date)">
                    <div class="rounded-xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                        <div class="relative h-44 bg-slate-100 overflow-hidden">
                            <img src="{{ $thumbSrc }}" alt="{{ $photo->created_at->locale(app()->getLocale())->translatedFormat('F Y') }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition"></div>
                        </div>
                        <div class="p-3 text-center">
                            <div class="text-muted text-xs">{{ $photo->created_at->locale(app()->getLocale())->translatedFormat('F Y') }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center text-muted py-20">{{ __('messages.pages.gallery_empty') }}</div>
            @endforelse
        </div>

        @if($photos->hasPages())
            <div class="mt-12 flex justify-center gap-2">
                @if($photos->onFirstPage())
                    <span class="px-4 py-2 rounded-lg bg-slate-100 text-slate-400 text-sm">‹</span>
                @else
                    <a href="{{ $photos->previousPageUrl() }}" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-primary text-ink hover:text-black text-sm transition">‹</a>
                @endif

                @foreach($photos->getUrlRange(1, $photos->lastPage()) as $page => $url)
                    @if($page == $photos->currentPage())
                        <span class="px-4 py-2 rounded-lg bg-primary text-black font-bold text-sm">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-primary text-ink hover:text-black text-sm transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if($photos->hasMorePages())
                    <a href="{{ $photos->nextPageUrl() }}" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-primary text-ink hover:text-black text-sm transition">›</a>
                @else
                    <span class="px-4 py-2 rounded-lg bg-slate-100 text-slate-400 text-sm">›</span>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection

@push('modals')
<style>
#gallery-lightbox { transition: opacity 0.25s ease; }
#gallery-lightbox-card { transition: transform 0.25s cubic-bezier(0.34,1.56,0.64,1), opacity 0.25s ease; }
#gallery-lightbox.entering { opacity: 0; }
#gallery-lightbox.entering #gallery-lightbox-card { transform: scale(0.85); opacity: 0; }
</style>
<div id="gallery-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4" onclick="closeGalleryLightbox()">
    <div id="gallery-lightbox-card" class="relative bg-white rounded-xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col" style="max-height:90vh" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 flex-shrink-0">
            <p id="gallery-lb-date" class="text-muted text-xs"></p>
            <button onclick="closeGalleryLightbox()" class="text-muted hover:text-ink text-xl leading-none flex-shrink-0">&times;</button>
        </div>
        <div class="p-3 bg-slate-50 overflow-hidden flex items-center justify-center">
            <img id="gallery-lb-img" src="" alt="" class="rounded" style="display:block;max-width:100%;max-height:calc(90vh - 56px);object-fit:contain;">
        </div>
    </div>
</div>
<script>
function openGalleryLightbox(src, date) {
    document.getElementById('gallery-lb-img').src = src;
    document.getElementById('gallery-lb-date').textContent = date;
    const lb = document.getElementById('gallery-lightbox');
    lb.classList.remove('hidden');
    lb.classList.add('flex', 'entering');
    document.body.style.overflow = 'hidden';
    document.querySelector('main').style.cssText = 'filter:blur(4px);transition:filter 0.25s ease';
    requestAnimationFrame(() => requestAnimationFrame(() => lb.classList.remove('entering')));
}
function closeGalleryLightbox() {
    const lb = document.getElementById('gallery-lightbox');
    lb.classList.add('entering');
    document.querySelector('main').style.filter = '';
    setTimeout(() => {
        lb.classList.add('hidden');
        lb.classList.remove('flex', 'entering');
        document.body.style.overflow = '';
    }, 250);
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeGalleryLightbox(); });
</script>
@endpush
