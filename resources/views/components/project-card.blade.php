@props(['project'])
<a href="{{ route('projects.show', $project) }}" class="block bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition reveal">
    <div class="h-40 bg-navy flex items-center justify-center text-white/30 text-xs">
        @if(!empty($project->images))
            <img src="{{ asset('storage/'.$project->images[0]) }}" class="w-full h-full object-cover" alt="{{ $project->localized('title') }}">
        @else Foto Proyek @endif
    </div>
    <div class="p-4">
        <h3 class="text-ink text-sm font-bold">{{ $project->localized('title') }}</h3>
        <p class="text-muted text-xs mt-1">{{ $project->client }} @if($project->start_date)· {{ $project->start_date->format('Y') }}@endif</p>
    </div>
</a>
