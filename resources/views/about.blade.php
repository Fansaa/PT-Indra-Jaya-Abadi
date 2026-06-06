@extends('layouts.app')
@section('title', 'Tentang Kami — '.setting('company_name'))
@section('meta', 'PT Indra Jaya Abadi adalah perusahaan kontraktor pekerjaan sipil, alat berat, dan konstruksi berpengalaman sejak 2006.')
@section('content')

<x-page-header title="Tentang Kami" subtitle="Kenali lebih jauh PT Indra Jaya Abadi." />

{{-- Introduction --}}
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-5">
        <div class="grid md:grid-cols-2 gap-12 items-start">
            <div>
                <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">Introduction</p>
                <h2 class="text-ink text-3xl font-black mb-6">PT Indra Jaya Abadi</h2>
                <p class="text-muted leading-relaxed mb-4">
                    PT Indra Jaya Abadi adalah perusahaan kontraktor yang bergerak dalam bidang pekerjaan sipil, pengadaan alat berat dan konstruksi yang menawarkan sistem pekerjaan terpadu dan melakukan bisnis di seluruh Indonesia.
                </p>
                <p class="text-muted leading-relaxed mb-4">
                    Ditetapkan pada tahun 2006 dengan Akta Pendirian No. 93 tanggal 14 Agustus 2006. Perusahaan yang masih satu kepemilikan antara lain:
                </p>
                <ul class="mb-4 space-y-1">
                    <li class="flex items-center gap-2 text-muted"><span class="text-primary">▪</span> PT Waringin Jaya Abadi</li>
                    <li class="flex items-center gap-2 text-muted"><span class="text-primary">▪</span> PT Jagat Baratama</li>
                </ul>
                <p class="text-muted leading-relaxed">
                    Berpengalaman selama bertahun-tahun dalam berbagai project dan didukung dengan staff management serta teknisi-teknisi terampil, kami terus melakukan ekspansi dan inovasi untuk mendukung berbagai sektor industri dalam berbagai lokasi project.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <img src="{{ asset('images/IMG-20130702-00431_n.jpg') }}" class="rounded-xl w-full h-44 object-cover" alt="">
                <img src="{{ asset('images/20150420_095922.jpg') }}" class="rounded-xl w-full h-44 object-cover" alt="">
                <img src="{{ asset('images/20170808_111534-1024x768.jpg') }}" class="rounded-xl w-full h-44 object-cover" alt="">
                <img src="{{ asset('images/20171120_162657-1024x768.jpg') }}" class="rounded-xl w-full h-44 object-cover" alt="">
            </div>
        </div>
    </div>
</section>

{{-- Vision & Mission --}}
<section class="bg-navy-dark py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase text-center">Vision & Mission</p>
        <div class="grid md:grid-cols-2 gap-8 mt-8">
            <div class="bg-navy/50 border border-white/10 rounded-xl p-8">
                <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-black font-black text-xl mb-4">V</div>
                <h3 class="text-white text-xl font-black mb-4">Visi</h3>
                <p class="text-white/70 leading-relaxed">
                    Menjadi perusahaan yang memegang teguh amanat sebagai landasan perkembangan kearah yang lebih baik.
                </p>
            </div>
            <div class="bg-navy/50 border border-white/10 rounded-xl p-8">
                <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-black font-black text-xl mb-4">M</div>
                <h3 class="text-white text-xl font-black mb-4">Misi</h3>
                <p class="text-white/70 leading-relaxed">
                    Mewujudkan konsep profesional dan sumber daya yang mendukung untuk memberi kepuasan yang maksimal serta tepat waktu dalam setiap pekerjaan yang sedang ditangani.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Culture PINTAR --}}
<section class="bg-surface py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase text-center">Culture of Company</p>
        <h2 class="text-ink text-3xl font-black text-center mb-10">Nilai-Nilai PINTAR</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach([
                ['P','Profesional','PT Indra Jaya Abadi memberikan pelayanan profesional dan terbaik dalam proses layanan dan pekerjaan dengan sepenuh hati.'],
                ['I','Integritas','Kami selalu mengedepankan integritas tinggi untuk memastikan komitmen kami terhadap project-project yang kami kerjakan.'],
                ['N','Nimble','Dengan mengimplementasikan sistem Smart, PT Indra Jaya Abadi siap dengan tantangan-tantangan global yang harus dihadapi.'],
                ['T','Target of Work','Setiap pekerjaan diselesaikan tepat waktu sesuai target yang telah disepakati bersama klien kami.'],
                ['A','Awesome','Memberikan hasil pekerjaan yang luar biasa melampaui ekspektasi klien dalam setiap proyek yang kami tangani.'],
                ['R','Relationship','Mengedepankan hubungan baik / partnership dengan tim dan juga rekan bisnis serta klien kami, baik nasional maupun internasional.'],
            ] as [$letter, $name, $desc])
                <div class="reveal bg-white rounded-xl p-5 border-t-4 border-primary shadow-sm hover:shadow-md transition-shadow flex flex-col items-center text-center">
                    <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-black font-black text-2xl mb-4">{{ $letter }}</div>
                    <h4 class="text-ink font-bold text-sm mb-2">{{ $name }}</h4>
                    <p class="text-muted text-xs leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Scope of Company --}}
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">Scope of Company</p>
        <h2 class="text-ink text-3xl font-black mb-10">Lingkup Pekerjaan</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach([
                ['Civil Work', 'sipil1.jpg', [
                    'Fondasi – Piling Bore Pile (Equivalent)',
                    'Structure Concrete',
                    'Dike, Tank Foundation, Heavy Equipment Foundation',
                    'Retaining Wall','Paving',
                    'Road and Pavement','Graveling',
                    'Sanitasi & Drainase','U/G Facilities',
                ]],
                ['Konstruksi', 'konstruksi.jpg', [
                    'Erection of Equipment',
                    'Piping Installation',
                    'Thermal Insulation',
                    'Painting and Sand Blasting',
                    'Welding (Long Sim, MPH)',
                    'Electrostatic Precipitator (ESP)',
                ]],
                ['Heavy Equipment', 'alat-berat.jpg', [
                    'Excavator','Breaker','Loader',
                    'Trucking / Dump Truck','Forklift','Crane',
                ]],
                ['Maintenance', 'Pekerjaan-PUMPIT.jpg', [
                    'Repair & Maintenance Work of Paint Equipment',
                    'Retubing Work of Heat Exchanger',
                ]],
                ['Building', 'img1.jpg', [
                    'Pondasi','Wall & Roof',
                    'Interior & Exterior','Architectural',
                    'Modifikasi / Renovasi Bangunan',
                    'Demolisting','Rancang Bangun',
                ]],
                ['General Facilities', '20140606_094835.jpg', [
                    'Landscape',
                    'Public Facilities (Temporary & Permanent)',
                    'Site Preparation','Embankment',
                    'Road','Plant Area Maintenance',
                ]],
            ] as [$title, $img, $items])
                <div class="reveal bg-surface rounded-xl overflow-hidden shadow-sm">
                    <div class="relative h-36">
                        <img src="{{ asset('images/'.$img) }}" class="w-full h-full object-cover" alt="{{ $title }}">
                        <div class="absolute inset-0 bg-navy-dark/60"></div>
                        <h3 class="absolute bottom-3 left-4 text-white font-black text-lg">{{ $title }}</h3>
                    </div>
                    <ul class="p-5 space-y-1.5">
                        @foreach($items as $i => $item)
                            <li class="flex items-start gap-2 text-sm text-muted">
                                <span class="text-primary shrink-0">{{ $i+1 }}.</span>{{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Civil Struktur Foundation --}}
<section class="bg-surface py-16">
    <div class="max-w-7xl mx-auto px-5">
        <div class="grid md:grid-cols-2 gap-10 items-center">
            <img src="{{ asset('images/Pekerjaan-saluran-water-discharge.jpg') }}" class="rounded-xl w-full h-64 object-cover" alt="">
            <div>
                <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">Civil Struktur</p>
                <h2 class="text-ink text-2xl font-black mb-5">Civil Struktur Foundation</h2>
                <ul class="space-y-2">
                    @foreach(['Cut and fill','Bench slope excavation','Shore protection','Reclamation'] as $item)
                        <li class="flex items-center gap-3 text-muted">
                            <span class="w-6 h-6 bg-primary/20 rounded flex items-center justify-center text-primary text-xs font-bold shrink-0">✓</span>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- Corporation Partnership --}}
<section class="bg-navy-dark py-16">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-white/40 text-xs font-bold tracking-[0.3em] text-center mb-3 uppercase">Corporation Partnership</p>
        <h3 class="text-white text-2xl font-black text-center mb-8">Mitra Perusahaan</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach([
                ['PT PLN (Persero)','Perusahaan Listrik Negara'],
                ['PT Krakatau Steel','Industri Baja Nasional'],
                ['Indonesia Power','Pembangkit Listrik'],
                ['PT Lestari Banten Energi','Coal Fired Power Plant'],
                ['But. Beijing Power Electrical Company','International Partnership'],
                ['The Second Construction Engineering Bireu','Construction Partner'],
                ['China Harbor Indonesia','Harbor Engineering'],
                ['But. CCCC China Harbor Consultant','Consultant Partner'],
            ] as [$name, $type])
                <div class="bg-navy/50 border border-white/10 rounded-xl p-4 text-center">
                    <div class="text-white font-bold text-sm mb-1">{{ $name }}</div>
                    <div class="text-white/40 text-xs">{{ $type }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Legalitas --}}
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">Legalitas</p>
        <h2 class="text-ink text-3xl font-black mb-10">Dokumen Legalitas</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach([
                ['Akta Pendirian','No. 93 — 14 Agustus 2006','Akta-Pendirian-PT.-Indra-Jaya-Abadi.jpg'],
                ['SIUP Menengah','Surat Izin Usaha Perdagangan','SIUP-Menengah.jpg'],
                ['TDP','Tanda Daftar Perusahaan','TDP-PT.-Indra-Jaya-Abadi.jpg'],
                ['SBU','Sertifikat Badan Usaha','SBU-PT.-Indra-Jaya-Abadi-1.jpg'],
            ] as [$name, $desc, $img])
                <div class="reveal group">
                    <div class="rounded-xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                        <div class="relative h-52 bg-slate-100 overflow-hidden cursor-pointer">
                            <img src="{{ asset('images/'.$img) }}" alt="{{ $name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <div class="text-ink font-bold">{{ $name }}</div>
                            <div class="text-muted text-sm mt-1">{{ $desc }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
