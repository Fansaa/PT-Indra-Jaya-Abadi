<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function projects()
    {
        $projectGroups = [
            [
                'client' => 'PLTU Banten 2 x 660MW',
                'projects' => [
                    'Excavation',
                    'Excavation (Phase 2)',
                    'Circulating Water Pump (Welding Long Sim)',
                    'Electrostatic Precipitator (ESP)',
                    'MPH Welding',
                    'Condenser',
                    'Circulating Water Pump Joint',
                    'Stator Turbin',
                    'Water Treatment Plant',
                    'Water Tank 3000 M3 x 2',
                    'Water Treatment Plant (Phase 2)',
                    'Water Tank 3000 M3 x 2 (Phase 2)',
                    'Circulating Water Pump (Install)',
                    'Labour Supply',
                    'Life Water Tank 2000 M3 Oil Tank',
                ]
            ],
            [
                'client' => 'PT. Lestari Banten Energi',
                'projects' => ['Civil Work & Construction']
            ],
            [
                'client' => 'Indonesia Power',
                'projects' => ['Maintenance & Civil Work', 'Heavy Equipment Rental']
            ],
            [
                'client' => 'PT. Krakatau Steel',
                'projects' => ['Civil Work & Construction']
            ],
        ];

        return view('pages.projects', compact('projectGroups'));
    }

    public function equipments()
    {
        $equipments = [
            ['name' => 'Excavator CAT 320D', 'type' => 'Excavator'],
            ['name' => 'Excavator Komatsu PC200', 'type' => 'Excavator'],
            ['name' => 'Crawler Crane 50 Ton', 'type' => 'Crane'],
            ['name' => 'Crawler Crane 25 Ton', 'type' => 'Crane'],
            ['name' => 'Bulldozer Komatsu D65', 'type' => 'Bulldozer'],
            ['name' => 'Dump Truck 20 Ton', 'type' => 'Truck'],
            ['name' => 'Vibro Roller 10 Ton', 'type' => 'Roller'],
            ['name' => 'Wheel Loader CAT 950', 'type' => 'Loader'],
        ];

        return view('pages.equipments', compact('equipments'));
    }

    public function gallery()
    {
        return view('pages.gallery');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
