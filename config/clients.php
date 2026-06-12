<?php

/*
|--------------------------------------------------------------------------
| Klien & Mitra
|--------------------------------------------------------------------------
| Sumber tunggal data klien (pemilik proyek / owner) dan mitra (kontraktor
| utama / JO tempat IJA bekerja). Diturunkan dari 26 data pengalaman proyek
| (lihat ExperienceSeeder). Dipakai di Beranda (top 8) dan halaman Tentang
| (lengkap). Type label memetakan ke lang messages.php -> partner_types.
*/

return [
    // Klien — pemilik proyek (owner). Urut dari yang paling besar/dikenal.
    'klien' => [
        ['Indonesia Power', 'type_power'],
        ['PT. Lestari Banten Energi', 'type_coal'],
        ['PT. Krakatau Steel', 'type_steel'],
        ['PT. Prima Anugerah Mulya', 'type_reclamation'],
        ['Lotte Chemical Titan', 'type_chemical'],
        ['PT. Sulfindo Adi Usaha', 'type_chemical'],
        ['PT. Hidrogen Peroxida Indonesia', 'type_chemical'],
        ['MNC', 'type_property'],
        ['PUPR', 'type_govt'],
        ['Kemenhub Dirjen HUBLA', 'type_govt'],
        ['PP Marfri Bangunnusa KSO', 'type_dam'],
        ['SRBGC-WIKA-ADHI (JO)', 'type_jo'],
    ],

    // Mitra — kontraktor utama / JO tempat IJA jadi subkontraktor.
    'mitra' => [
        ['BUT. BPCC (Beijing Power)', 'type_epc'],
        ['PT. Krakatau Engineering', 'type_main'],
        ['PT. Boskalis International Indonesia', 'type_intl'],
        ['PT. Istaka Karya (Persero)', 'type_state'],
        ['PT. Dahana (Persero)', 'type_state'],
        ['PT. Indo Raya Tenaga', 'type_contractor'],
        ['PT. Artha Daya Coalindo', 'type_contractor'],
        ['PT. Hans Jaya Utama', 'type_contractor'],
        ['PT. Sayap Mas Utama', 'type_contractor'],
        ['PT. Mutiara Kahal', 'type_contractor'],
        ['Poros Maritim Logistic', 'type_contractor'],
        ['JO PML - BSDA', 'type_jo'],
        ['KSO STC - NRC', 'type_jo'],
        ['JO MCC-WIKA-NINDYA-WASKITA', 'type_jo'],
    ],
];
