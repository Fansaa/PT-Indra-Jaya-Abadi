@extends('layouts.app')
@section('title', __('messages.nav.projects').' — '.setting('company_name'))
@section('meta', __('messages.pages.projects_subtitle'))
@section('content')
<x-page-header title="{{ __('messages.sections.projects') }}" subtitle="{{ __('messages.pages.projects_subtitle') }}" />
<section class="bg-white py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        <div class="grid md:grid-cols-3 gap-5">
            @foreach($projects as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>

        @if($projects->hasPages())
            <div class="mt-12 flex justify-center gap-2">
                @if($projects->onFirstPage())
                    <span class="px-4 py-2 rounded-lg bg-slate-100 text-slate-400 text-sm">‹</span>
                @else
                    <a href="{{ $projects->previousPageUrl() }}" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-primary text-ink hover:text-black text-sm transition">‹</a>
                @endif

                @foreach($projects->getUrlRange(1, $projects->lastPage()) as $page => $url)
                    @if($page == $projects->currentPage())
                        <span class="px-4 py-2 rounded-lg bg-primary text-black font-bold text-sm">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-primary text-ink hover:text-black text-sm transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if($projects->hasMorePages())
                    <a href="{{ $projects->nextPageUrl() }}" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-primary text-ink hover:text-black text-sm transition">›</a>
                @else
                    <span class="px-4 py-2 rounded-lg bg-slate-100 text-slate-400 text-sm">›</span>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection
