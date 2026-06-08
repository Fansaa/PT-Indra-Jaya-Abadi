<?php

namespace App\Providers;

use App\Models\Equipment;
use App\Models\GalleryPhoto;
use App\Models\Project;
use App\Observers\EquipmentObserver;
use App\Observers\GalleryPhotoObserver;
use App\Observers\ProjectObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer(['layouts.app', 'partials.*'], \App\View\Composers\LayoutComposer::class);

        Project::observe(ProjectObserver::class);
        GalleryPhoto::observe(GalleryPhotoObserver::class);
        Equipment::observe(EquipmentObserver::class);
    }
}
