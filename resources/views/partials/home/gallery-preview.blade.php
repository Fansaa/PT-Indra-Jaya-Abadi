<section class="bg-surface min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-primary text-xs font-bold tracking-[0.3em] mb-4 uppercase">{{ __('messages.gallery_section.label') }}</p>
                <h2 class="text-ink text-4xl md:text-5xl font-black">{{ __('messages.gallery_section.title') }}</h2>
            </div>
            <a href="{{ route('gallery.index') }}" class="text-primary border-b border-primary hover:text-yellow-500 transition-colors text-sm pb-0.5">{{ __('messages.common.view_all') }}</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach([
                'sipil1.jpg','PHOTO-2018-08-21-16-52-05-1024x768.jpg',
                'header1b-1024x573.jpg','header1-1024x521.jpg',
                'header0-1024x412.jpg','20170918_171323-1024x768.jpg',
                '20170918_151031-1024x768.jpg','20150420_210509.jpg',
            ] as $img)
                <a href="{{ route('gallery.index') }}" class="reveal block overflow-hidden rounded-xl group h-56">
                    <img src="{{ asset('images/'.$img) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Gallery">
                </a>
            @endforeach
        </div>
    </div>
</section>
