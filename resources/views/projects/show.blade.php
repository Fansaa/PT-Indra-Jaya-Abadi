@extends('layouts.app')
@section('title', $project->localized('title').' — '.setting('company_name'))
@section('meta', \Illuminate\Support\Str::limit($project->localized('description') ?: $project->client.' · '.$project->location, 155))
@section('og_image', $project->first_image_url)
@section('content')
<x-page-header title="{{ $project->localized('title') }}" subtitle="{{ $project->client }} · {{ $project->location }}" />
<section class="bg-white py-16 min-h-screen">
    <div class="max-w-4xl mx-auto px-5">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-primary text-sm mb-8 hover:text-yellow-500 transition-colors">
            ← {{ __('messages.common.view_all') }}
        </a>
        <div class="flex flex-wrap gap-4 text-sm text-muted mb-8 p-4 bg-surface rounded-lg">
            @if($project->client)
                <span><strong class="text-ink">{{ __('messages.projects.owner') }}:</strong> {{ $project->client }}</span>
            @endif
            @if($project->location)
                <span><strong class="text-ink">{{ __('messages.projects.location') }}:</strong> {{ $project->location }}</span>
            @endif
            @if($project->start_date)
                <span><strong class="text-ink">{{ __('messages.projects.period') }}:</strong> {{ $project->start_date->locale(app()->getLocale())->translatedFormat('F Y') }}</span>
            @endif
        </div>
        @if($project->localized('description'))
            <p class="text-ink leading-relaxed mb-8 text-base">{{ $project->localized('description') }}</p>
        @endif
        @if(!empty($project->images))
            <div class="flex flex-col gap-4">
                @foreach($project->images as $img)
                    <img src="{{ $project->resolveImageUrl($img) }}" class="rounded-lg w-full" alt="{{ $project->localized('title') }} — {{ $loop->iteration }}">
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
