<?php

namespace App\Observers;

use App\Models\GalleryPhoto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GalleryPhotoObserver
{
    public function saved(GalleryPhoto $photo): void
    {
        if (empty($photo->image) || str_ends_with($photo->image, '.webp')) return;

        $manager = new ImageManager(new Driver());
        $disk = str_starts_with($photo->image, 'images/')
            ? Storage::disk('public_images')
            : Storage::disk('public');

        $fullPath = $disk->path($photo->image);
        if (!file_exists($fullPath)) return;

        $webpPath = preg_replace('/\.[^.]+$/', '.webp', $photo->image);
        $manager->read($fullPath)->toWebp(85)->save($disk->path($webpPath));
        $disk->delete($photo->image);

        DB::table('gallery_photos')->where('id', $photo->id)->update(['image' => $webpPath]);
    }
}
