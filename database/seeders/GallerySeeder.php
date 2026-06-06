<?php

namespace Database\Seeders;

use App\Models\GalleryPhoto;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['PLTU Banten — Excavation', null, 'civil', 'images/20140314_180412.jpg', 1],
            ['PLTU Banten — Pump House', null, 'civil', 'images/20140415_163757.jpg', 2],
            ['PLTU Banten — Pekerjaan Sipil', null, 'civil', 'images/20140506_192206.jpg', 3],
            ['PLTU Banten — Site Work', null, 'construction', 'images/20140606_094835.jpg', 4],
            ['PLTU Banten — Welding', null, 'construction', 'images/20140609_095711.jpg', 5],
            ['PLTU Banten — Condenser', null, 'construction', 'images/20141212_140914.jpg', 6],
            ['PLTU Banten — CWP', null, 'construction', 'images/20150216_171737.jpg', 7],
            ['PLTU Banten — Labour Supply', null, 'civil', 'images/20150420_095922.jpg', 8],
            ['PLTU Banten — Site', null, 'civil', 'images/20160318_135057.jpg', 9],
            ['Indonesia Power — Suralaya', null, 'civil', 'images/20170728_083156-1024x768.jpg', 10],
            ['Indonesia Power — Cut and Fill', null, 'civil', 'images/20170729_112440-1024x768.jpg', 11],
            ['Indonesia Power — Suralaya Works', null, 'civil', 'images/20170808_111534-1024x768.jpg', 12],
            ['Krakatau Steel — Excavation', null, 'construction', 'images/20171120_162657-1024x768.jpg', 13],
            ['Pekerjaan PUMPIT', null, 'equipment', 'images/Pekerjaan-PUMPIT.jpg', 14],
            ['Water Discharge', null, 'civil', 'images/Pekerjaan-saluran-water-discharge.jpg', 15],
            ['PT Lestari Banten Energi', null, 'civil', 'images/IMG-20130514-00323_n.jpg', 16],
            ['PT Lestari — Coal Power Plant', null, 'civil', 'images/IMG-20130702-00431_n.jpg', 17],
        ];

        foreach ($rows as [$title, $caption, $category, $image, $order]) {
            GalleryPhoto::create([
                'title' => $title,
                'caption' => $caption,
                'category' => $category,
                'image' => $image,
                'order' => $order,
            ]);
        }
    }
}
