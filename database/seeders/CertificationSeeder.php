<?php
namespace Database\Seeders;
use App\Models\Certification;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder {
    public function run(): void {
        $rows = [
            ['Akta Pendirian', 'No. 93', 'Notaris', '2006-08-14'],
            ['SIUP', null, 'Pemerintah', null],
            ['TDP', null, 'Pemerintah', null],
            ['SBU', null, 'LPJK', null],
        ];
        foreach ($rows as [$name, $number, $by, $date]) {
            Certification::create(['name' => $name, 'number' => $number,
                'issued_by' => $by, 'issued_date' => $date]);
        }
    }
}
