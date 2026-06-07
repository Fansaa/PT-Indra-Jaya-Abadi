<section id="projects" class="bg-surface min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-primary text-xs font-bold tracking-[0.3em] mb-4 uppercase">{{ app()->getLocale() === 'id' ? 'Proyek Terbaru' : 'Latest Projects' }}</p>
                <h2 class="text-ink text-4xl md:text-5xl font-black">{{ app()->getLocale() === 'id' ? 'Proyek Terbaru' : 'Latest Projects' }}</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="text-primary border-b border-primary text-sm pb-0.5">{{ __('messages.common.view_all') }}</a>
        </div>
        <div class="grid md:grid-cols-3 gap-7">
            @foreach($featured as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>
    </div>
</section>
