<?php
namespace Database\Seeders;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder {
    public function run(): void {
        $rows = [
            ['PLTU Banten 2×660MW', 'Pembuatan Drainage', 'civil', '2016-07-02', '2016-08-30', true],
            ['PLTU Banten 2×660MW', 'Pembuatan Pump House', 'civil', '2014-08-08', '2015-07-31', false],
            ['PLTU Banten 2×660MW', 'CWP Welding Long Sim', 'construction', '2014-11-12', '2015-01-12', false],
            ['PLTU Banten 2×660MW', 'Electrostatic Precipitator (ESP)', 'construction', '2015-11-02', '2016-08-30', false],
            ['PLTU Banten 2×660MW', 'MPH Welding', 'construction', '2014-11-15', '2015-06-30', false],
            ['PLTU Banten 2×660MW', 'Condenser', 'construction', '2014-03-03', '2015-06-30', false],
            ['PLTU Banten 2×660MW', 'CWP Joint', 'construction', '2015-10-02', '2015-11-30', false],
            ['PLTU Banten 2×660MW', 'Stator Turbin', 'construction', '2015-11-01', '2017-02-28', true],
            ['PLTU Banten 2×660MW', 'Water Treatment Plant', 'construction', null, null, false],
            ['PLTU Banten 2×660MW', 'Water Tank 3000 M3 × 2', 'civil', null, null, false],
            ['PLTU Banten 2×660MW', 'CWP Install', 'construction', null, null, false],
            ['PLTU Banten 2×660MW', 'Labour Supply', 'civil', '2014-09-01', '2016-11-30', false],
            ['PLTU Banten 2×660MW', 'Life Water Tank + 2000 M3 Oil Tank', 'civil', '2015-09-05', '2015-11-30', false],
            ['PT Lestari Banten Energi', 'Coal Fired Power Plant Project', 'civil', '2013-02-22', '2013-05-22', true],
            ['Indonesia Power', 'Jasa Pembongkaran + Pembersihan PLTU Suralaya', 'civil', '2017-06-07', '2017-08-07', false],
            ['Indonesia Power', 'Cut and Fill Suralaya 2×1000MW', 'civil', '2017-08-26', '2018-07-26', false],
            ['PT Krakatau Steel', 'Jo Soil Excavation Main Bay', 'civil', null, null, false],
        ];
        foreach ($rows as [$client, $title, $cat, $start, $end, $featured]) {
            Project::create([
                'title_id' => $title, 'title_en' => $title,
                'client' => $client, 'category' => $cat,
                'location' => 'Banten, Indonesia',
                'start_date' => $start, 'end_date' => $end,
                'featured' => $featured, 'images' => [],
            ]);
        }
    }
}
