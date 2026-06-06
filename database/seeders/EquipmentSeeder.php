<?php

namespace Database\Seeders;

use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'name_id' => 'Excavator',
                'name_en' => 'Excavator',
                'type' => 'Excavator',
                'description_id' => 'Excavator berat untuk penggalian tanah, parit, dan pekerjaan sipil skala besar.',
                'description_en' => 'Heavy excavator for earthwork, trenching, and large-scale civil works.',
                'specs' => ['Kapasitas Bucket' => '0.9 m³', 'Berat Operasi' => '20 Ton', 'Jangkauan Max' => '9.7 m'],
                'available' => true,
            ],
            [
                'name_id' => 'Breaker / Rock Breaker',
                'name_en' => 'Rock Breaker',
                'type' => 'Breaker',
                'description_id' => 'Alat pemecah batu dan beton untuk demolisi dan pekerjaan penggalian berbatu.',
                'description_en' => 'Rock and concrete breaker for demolition and rocky excavation work.',
                'specs' => ['Tipe' => 'Hydraulic Breaker', 'Berat' => '18 Ton', 'Tekanan' => '250 bar'],
                'available' => true,
            ],
            [
                'name_id' => 'Loader / Wheel Loader',
                'name_en' => 'Wheel Loader',
                'type' => 'Loader',
                'description_id' => 'Loader roda karet untuk pemindahan material, pemuatan truk, dan pekerjaan area luas.',
                'description_en' => 'Wheel loader for material handling, truck loading, and wide-area operations.',
                'specs' => ['Kapasitas Bucket' => '1.8 m³', 'Berat Operasi' => '12 Ton', 'Tenaga' => '147 HP'],
                'available' => true,
            ],
            [
                'name_id' => 'Dump Truck / Trucking',
                'name_en' => 'Dump Truck',
                'type' => 'Trucking',
                'description_id' => 'Armada dump truck untuk pengangkutan material tanah, pasir, batu, dan material konstruksi.',
                'description_en' => 'Dump truck fleet for transporting soil, sand, stone, and construction materials.',
                'specs' => ['Kapasitas' => '20 Ton', 'Tipe' => 'Articulated', 'Jenis' => 'Rear Dump'],
                'available' => true,
            ],
            [
                'name_id' => 'Forklift',
                'name_en' => 'Forklift',
                'type' => 'Forklift',
                'description_id' => 'Forklift untuk penanganan dan pemindahan material berat di area proyek dan gudang.',
                'description_en' => 'Forklift for handling and moving heavy materials in project sites and warehouses.',
                'specs' => ['Kapasitas Angkat' => '3 Ton', 'Tinggi Angkat Max' => '3 m', 'Tipe' => 'Diesel'],
                'available' => true,
            ],
        ];

        foreach ($rows as $row) {
            Equipment::create($row);
        }
    }
}
