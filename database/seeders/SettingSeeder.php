<?php
namespace Database\Seeders;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder {
    public function run(): void {
        $data = [
            'company_name' => 'PT Indra Jaya Abadi',
            'tagline' => 'Civil Work Specialist & Rental Heavy Equipment',
            'address' => 'Jl. Salira Indah No. 46 Pulo Ampel, Serang – Banten',
            'phone' => '(0254) 5750120',
            'email' => 'indrajayaabadi@yahoo.co.id',
            'website' => 'indrajayaabadi.co.id',
            'maps_embed' => 'https://www.google.com/maps?q=Pulo+Ampel+Serang+Banten&output=embed',
            'stat_years' => '20', 'stat_projects' => '16',
            'stat_clients' => '5', 'stat_services' => '6',
        ];
        foreach ($data as $k => $v) Setting::updateOrCreate(['key' => $k], ['value' => $v]);
    }
}
