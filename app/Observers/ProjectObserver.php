<?php

namespace App\Observers;

use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProjectObserver
{
    public function saved(Project $project): void
    {
        if (empty($project->images)) return;

        $manager = new ImageManager(new Driver());
        $converted = [];
        $changed = false;

        foreach ($project->images as $path) {
            if (str_ends_with($path, '.webp')) {
                $converted[] = $path;
                continue;
            }

            // New uploads: images/projects/* → public_images disk
            // Old uploads: projects/* → public disk
            $disk = str_starts_with($path, 'images/')
                ? Storage::disk('public_images')
                : Storage::disk('public');

            $fullPath = $disk->path($path);

            if (!file_exists($fullPath)) {
                $converted[] = $path;
                continue;
            }

            $webpPath = preg_replace('/\.[^.]+$/', '.webp', $path);
            $webpFullPath = $disk->path($webpPath);

            $manager->read($fullPath)->toWebp(85)->save($webpFullPath);
            $disk->delete($path);

            $converted[] = $webpPath;
            $changed = true;
        }

        if ($changed) {
            DB::table('projects')->where('id', $project->id)->update(['images' => json_encode($converted)]);
        }
    }
}
