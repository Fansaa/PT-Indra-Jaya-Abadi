@extends('layouts.app')
@section('title', __('messages.nav.projects'))
@section('content')
<x-page-header title="{{ __('messages.sections.projects') }}" subtitle="{{ __('messages.pages.projects_subtitle') }}" />
<section class="bg-white py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        <div class="grid md:grid-cols-3 gap-5">
            @foreach($projects as $project)
                <div class="project-item" data-category="{{ $project->category }}">
                    <x-project-card :project="$project" />
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
