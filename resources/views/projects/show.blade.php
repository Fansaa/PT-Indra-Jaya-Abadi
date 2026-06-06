@extends('layouts.app')
@section('title', $project->localized('title'))
@section('content')
<x-page-header title="{{ $project->localized('title') }}" subtitle="{{ $project->client }} · {{ $project->location }}" />
<section class="bg-white py-16 min-h-screen">
    <div class="max-w-4xl mx-auto px-5">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-primary text-sm mb-8 hover:text-yellow-500 transition-colors">
            ← {{ __('messages.common.view_all') }}
        </a>
        <div class="flex flex-wrap gap-4 text-sm text-muted mb-8 p-4 bg-surface rounded-lg">
            <span><strong class="text-ink">Klien:</strong> {{ $project->client }}</span>
            @if($project->location)<span><strong class="text-ink">Lokasi:</strong> {{ $project->location }}</span>@endif
            @if($project->start_date)<span><strong class="text-ink">Mulai:</strong> {{ $project->start_date->format('d M Y') }}</span>@endif
            @if($project->end_date)<span><strong class="text-ink">Selesai:</strong> {{ $project->end_date->format('d M Y') }}</span>@endif
            <span><span class="bg-primary/20 text-ink px-2 py-0.5 rounded text-xs font-bold uppercase">{{ $project->category }}</span></span>
        </div>
        @if($project->localized('description'))
            <p class="text-ink leading-relaxed mb-8 text-base">{{ $project->localized('description') }}</p>
        @endif
        @if(!empty($project->images))
            <div class="grid md:grid-cols-2 gap-4">
                @foreach($project->images as $img)
                    <img src="{{ asset('storage/'.$img) }}" class="rounded-lg w-full" alt="">
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
