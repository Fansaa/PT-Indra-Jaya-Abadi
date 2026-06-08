@props(['project'])
<a href="{{ route('projects.show', $project) }}" class="group flex flex-col bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow reveal h-full">
    <div class="relative h-52 bg-navy flex items-center justify-center overflow-hidden flex-shrink-0">
        @if(!empty($project->images))
            <img src="{{ $project->first_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $project->localized('title') }}" loading="lazy">
        @else
            <svg class="w-12 h-12 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        @endif
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition"></div>
    </div>
    <div class="p-4 flex flex-col flex-1">
        <h3 class="text-ink text-sm font-bold leading-snug">{{ $project->localized('title') }}</h3>
        <p class="text-muted text-xs mt-1">
            {{ $project->client }}
            @if($project->client && $project->start_date) · @endif
            @if($project->start_date) {{ $project->start_date->locale(app()->getLocale())->translatedFormat('F Y') }} @endif
        </p>
    </div>
</a>
