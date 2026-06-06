@extends('layouts.app')
@section('title', __('messages.nav.projects'))
@section('content')
<x-page-header title="{{ __('messages.sections.projects') }}" subtitle="Berikut ini beberapa project yang sudah kami kerjakan." />
<section class="bg-white py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        <div class="flex gap-2 mb-8 flex-wrap" id="project-filters">
            @foreach(['all','civil','construction','equipment'] as $cat)
                <button class="filter-btn px-4 py-2 rounded text-sm border border-slate-300 {{ $cat==='all' ? 'bg-primary text-black font-bold border-primary' : 'text-muted hover:border-primary hover:text-ink' }} transition-colors" data-filter="{{ $cat }}">
                    {{ __('messages.cat.'.$cat) }}
                </button>
            @endforeach
        </div>
        <div class="grid md:grid-cols-3 gap-5" id="project-grid">
            @foreach($projects as $project)
                <div class="project-item" data-category="{{ $project->category }}">
                    <x-project-card :project="$project" />
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
