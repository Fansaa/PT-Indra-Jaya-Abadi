<section id="projects" class="bg-surface min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <div class="flex items-center justify-between mb-8">
            <div>
                <p class="text-primary text-xs font-bold tracking-[0.3em] mb-2">{{ __('messages.sections.projects') }}</p>
                <h2 class="text-ink text-3xl font-black">{{ __('messages.sections.projects') }}</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="text-primary border-b border-primary">{{ __('messages.common.view_all') }}</a>
        </div>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach($featured as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>
    </div>
</section>
