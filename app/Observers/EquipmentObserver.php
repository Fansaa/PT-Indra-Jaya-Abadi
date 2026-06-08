<?php
namespace App\Observers;

use App\Models\Equipment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class EquipmentObserver
{
    public function saved(Equipment $equipment): void
    {
        if (empty($equipment->image) || str_ends_with($equipment->image, '.webp')) return;

        $disk = str_starts_with($equipment->image, 'images/')
            ? Storage::disk('public_images')
            : Storage::disk('public');

        $fullPath = $disk->path($equipment->image);
        if (!file_exists($fullPath)) return;

        $webpPath = preg_replace('/\.[^.]+$/', '.webp', $equipment->image);
        $webpFullPath = $disk->path($webpPath);

        (new ImageManager(new Driver()))->read($fullPath)->toWebp(85)->save($webpFullPath);
        $disk->delete($equipment->image);

        DB::table('equipment')->where('id', $equipment->id)->update(['image' => $webpPath]);
    }
}
