@extends('layouts.app')
@section('title', $project->localized('title'))
@section('content')
<section class="pt-32 pb-20 bg-white min-h-screen">
    <div class="max-w-4xl mx-auto px-5">
        <a href="{{ route('projects.index') }}" class="text-primary text-sm">← {{ __('messages.common.view_all') }}</a>
        <h1 class="text-ink text-4xl font-black mt-4 mb-2">{{ $project->localized('title') }}</h1>
        <p class="text-muted mb-6">{{ $project->client }} · {{ $project->location }}</p>
        <div class="flex gap-6 text-sm text-muted mb-8">
            @if($project->start_date)<span>Mulai: {{ $project->start_date->format('d M Y') }}</span>@endif
            @if($project->end_date)<span>Selesai: {{ $project->end_date->format('d M Y') }}</span>@endif
        </div>
        @if($project->localized('description'))
            <p class="text-ink leading-relaxed mb-8">{{ $project->localized('description') }}</p>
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
