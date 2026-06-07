<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GenerateGalleryThumbs extends Command
{
    protected $signature = 'gallery:thumbs {--force : Regenerate existing thumbs}';
    protected $description = 'Generate WebP thumbnails for all gallery images';

    public function handle(): void
    {
        $manager = new ImageManager(new Driver());
        $thumbDir = public_path('images/thumbs');

        $images = \App\Models\GalleryPhoto::all();
        $bar = $this->output->createProgressBar($images->count());
        $bar->start();

        foreach ($images as $photo) {
            $src = public_path($photo->image);
            $basename = pathinfo($photo->image, PATHINFO_FILENAME);
            $thumbPath = $thumbDir . '/' . $basename . '.webp';

            if (!$this->option('force') && file_exists($thumbPath)) {
                $bar->advance();
                continue;
            }

            if (!file_exists($src)) {
                $bar->advance();
                continue;
            }

            try {
                $manager->read($src)
                    ->scaleDown(width: 480)
                    ->toWebp(quality: 75)
                    ->save($thumbPath);
            } catch (\Throwable) {}

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Done.');
    }
}
