<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ConvertImagesToWebp extends Command
{
    protected $signature = 'images:to-webp';
    protected $description = 'Convert all jpg/jpeg/png in public/images/ to WebP, update DB and blade references';

    private function rglob(string $dir, string $pattern): array
    {
        $files = glob("$dir/$pattern") ?: [];
        foreach (glob("$dir/*", GLOB_ONLYDIR) as $sub) {
            $files = array_merge($files, $this->rglob($sub, $pattern));
        }
        return $files;
    }

    public function handle(): int
    {
        ini_set('memory_limit', '512M');
        $manager = new ImageManager(new Driver());
        $dir = public_path('images');
        $extensions = ['jpg', 'jpeg', 'png'];

        $files = collect(scandir($dir))
            ->filter(fn($f) => is_file("$dir/$f") && in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), $extensions))
            ->values();

        $this->info("Found {$files->count()} files to convert.");
        $renamed = [];

        foreach ($files as $file) {
            $oldPath = "$dir/$file";
            $webpFile = pathinfo($file, PATHINFO_FILENAME) . '.webp';
            $newPath = "$dir/$webpFile";

            try {
                $image = $manager->read($oldPath);
                $image->toWebp(85)->save($newPath);
                unset($image);
                unlink($oldPath);
                $renamed[$file] = $webpFile;
                $this->line("  ✓ $file → $webpFile");
            } catch (\Exception $e) {
                $this->error("  ✗ $file: {$e->getMessage()}");
            }
        }

        if (empty($renamed)) {
            $this->info('Nothing to convert.');
            return self::SUCCESS;
        }

        // Update gallery_photos
        foreach (DB::table('gallery_photos')->get() as $row) {
            $filename = basename($row->image);
            if (isset($renamed[$filename])) {
                $new = str_replace($filename, $renamed[$filename], $row->image);
                DB::table('gallery_photos')->where('id', $row->id)->update(['image' => $new]);
            }
        }

        // Update equipment
        foreach (DB::table('equipment')->whereNotNull('image')->get() as $row) {
            $filename = basename($row->image);
            if (isset($renamed[$filename])) {
                $new = str_replace($filename, $renamed[$filename], $row->image);
                DB::table('equipment')->where('id', $row->id)->update(['image' => $new]);
            }
        }

        // Update projects (JSON array)
        foreach (DB::table('projects')->whereNotNull('images')->get() as $row) {
            $images = json_decode($row->images, true);
            if (!is_array($images)) continue;
            $changed = false;
            $images = array_map(function ($img) use ($renamed, &$changed) {
                $filename = basename($img);
                if (isset($renamed[$filename])) {
                    $changed = true;
                    return str_replace($filename, $renamed[$filename], $img);
                }
                return $img;
            }, $images);
            if ($changed) {
                DB::table('projects')->where('id', $row->id)->update(['images' => json_encode($images)]);
            }
        }

        // Update blade file references
        $bladeFiles = $this->rglob(resource_path('views'), '*.blade.php');
        foreach ($bladeFiles as $file) {
            $content = file_get_contents($file);
            $updated = str_replace(array_keys($renamed), array_values($renamed), $content);
            if ($updated !== $content) {
                file_put_contents($file, $updated);
                $this->line('  Blade updated: ' . basename($file));
            }
        }

        $this->info('Done! Converted ' . count($renamed) . ' files.');
        return self::SUCCESS;
    }
}
