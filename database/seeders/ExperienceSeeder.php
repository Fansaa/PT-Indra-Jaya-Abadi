<?php
namespace Database\Seeders;
use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['ESP', 'BPCC-YNWD-JW-2014-008', '16 Sep 2014 - 31 Des 2015', 'PT. Lestari Banten Energi', 'BUT. BPCC', 9205307200],
            ['MPH Welding', 'BPCC-YNWD-LJ-2014-011', '15 Nov 2014 - 31 Mei 2015', 'PT. Lestari Banten Energi', 'BUT. BPCC', 1080000000],
            ['CWP', 'BPCC-YNWD-JW-2015-011', '25 Apr 2015 - 31 Agu 2015', 'PT. Lestari Banten Energi', 'BUT. BPCC', 1520000000],
            ['Chemical Demineralized Water Tank', 'BPCC-YNWD-JW-2015-020', '20 Nov 2015 - 31 Jan 2016', 'PT. Lestari Banten Energi', 'BUT. BPCC', 1821084595],
            ['Oil Tank 2000 M3 x 2, Fire & Life Water Tank', 'BPCC-YNWD-JW-2015-013', '30 Agu 2015 - 30 Nov 2015', 'PT. Lestari Banten Energi', 'BUT. BPCC', 2596006772],
            ['HSM #2 Project', '49/JO/DU-KE/2751/III/2017', '20 Jan 2017 - 20 Apr 2017', 'PT. Krakatau Steel', 'PT. Krakatau Engineering', 3133059750],
            ['HSM #2 Project', '36/SPK/PM-KE/2751/I/2017', '01 Mar 2017 - 31 Mar 2017', 'PT. Krakatau Steel', 'PT. Krakatau Engineering', 2061207000],
            ['Jasa Pembongkaran Bangunan Dan Pembersihan Komplek Perumahan Suralaya 2x1000 MW', '002.MK/SPK/VI/2017', '07 Jun 2017 - 07 Agu 2017', 'Indonesia Power', 'PT. Mutiara Kahal', 2500000000],
            ['Pekerjaan Cut And Fill (Pemotongan Dan Perataan Lahan) Suralaya 2x1000 MW', '011-PML/KONT-SL.A/VIII/2017', '26 Agu 2017 - 28 Jul 2018', 'Indonesia Power', 'JO PML - BSDA', 146410000000],
            ['Pengalihan Jalan Pembangkit PLTU Suralaya 2x1000 MW', '009-PML/KONT/-SL.A/VII/2017', '25 Jul 2017 - 25 Nov 2017', 'Indonesia Power', 'Poros Maritim Logistic', 28000000000],
            ['Pekerjaan Pembuatan Tanggul PLTU Suralaya 2x1000 MW', 'KDVO/SPP/XI/2018', '14 Nop 2018 - 23 Des 2018', 'Indonesia Power', 'PT. Istaka Karya (Persero)', 6121280000],
            ['Pekerjaan Pemberaian Batu Keras PLTU Suralaya 2x1000 MW', 'IPSLRY/DHN-IJA/VI/2019', '20 Jun 2019 - 03 Des 2019', 'Indonesia Power', 'PT. Dahana (Persero)', 1349000000],
            ['Pekerjaan Cut To Dispose - MNC Lido City', '001/KSO STC-NRC/SPPJ/VI/2019', '17 Jun 2019 - 17 Jul 2019', 'MNC', 'KSO STC - NRC', 1020000000],
            ['Pekerjaan Tol Cisumdawu Fase 2', 'TP.02.01/CSDW-2/2063/IX/2019', '04 Sep 2019 - 03 Des 2019', 'PUPR', 'JO MCC-WIKA-NINDYA-WASKITA', 5060000000],
            ['PT. Boskalis International Indonesia', null, 'Sep 2019 - Des 2019', 'LOTTE CHEMICAL TITAN', 'PT. BOSKALIS INTERNATIONAL INDONESIA', 8701837160],
            ['Food Court', 'No. 4200000659', '14 Apr 2021 - 14 Agu 2021', 'Indonesia Power', 'PT. Indo Raya Tenaga', 3995000000],
            ['Temporary Jetty Trucking PLTU Pelabuhan Ratu', '020/1.PJ/061/KP/2021', '12 Mei 2021 - 13 Jun 2021', 'Indonesia Power', 'PT. Artha Daya Coalindo', 2530000000],
            ['Ash Handling Facilities', null, '29 Nop 2021 - 31 Okt 2022', 'Indonesia Power', 'PT. Hans Jaya Utama', 65000000000],
            ['Cutting Hill VCM & PVC Expansion Project', 'No. MS-22-1959', '4 Jul 2022 - 4 Maret 2023', 'PT. Sulfindo Adi Usaha', 'PT. Sulfindo Adi Usaha', 59000000000],
            ['Paket Pekerjaan Infrastruktur Sisi Darat', 'PL.101/1/3/UPBU-UOL-2022', '18 Jul 2022', 'Kemenhub Dirjen HUBLA', 'Kemenhub Dirjen HUBLA', 78411045000],
            ['Reklamasi', 'No. 164', '21 Okt 2022 - 20 Apr 2023', 'PT. Prima Anugerah Mulya', 'PT. Sayap Mas Utama', 36500000000],
            ['Pembongkaran Bangunan Nelayan', 'No. 165', '21 Okt 2022 - 20 Apr 2023', 'PT. Prima Anugerah Mulya', 'PT. Sayap Mas Utama', 5000000000],
            ['Pengurugan', 'No. 166', '21 Okt 2022 - 20 Apr 2023', 'PT. Prima Anugerah Mulya', 'PT. Sayap Mas Utama', 13800000000],
            ['Pekerjaan Timbunan Tubuh Bendungan', '059/SPS/PP-MR-BN/322307/XII/2023', '19 Des 2023 - 30 Mei 2024', 'PP MARFRI BANGUNNUSA KSO', 'PP MARFRI BANGUNNUSA KSO', 28293900000],
            ['Pekerjaan Timbunan Tanah', '(JO)/SERPAN3/X/2023', '6 Nov 2023 - 15 Mar 2023', 'SRBGC-WIKA-ADHI (JO)', 'SRBGC-WIKA-ADHI (JO)', 14285700000],
            ['Land Clearing', '006/HPI-PROC/II/24', '21 Feb 2024 - 21 Mar 2024', 'PT. Hidrogen Peroxida Indonesia', 'PT. Hidrogen Peroxida Indonesia', 2131200000],
        ];

        foreach ($rows as $i => [$desc, $contractNo, $period, $owner, $client, $amount]) {
            Experience::create([
                'description_id' => $desc,
                'description_en' => null,
                'contract_no' => $contractNo,
                'period' => $period,
                'owner' => $owner,
                'client' => $client,
                'contract_amount' => (string) $amount,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
