<section id="about" class="bg-surface py-20">
    <div class="max-w-7xl mx-auto px-5">
        <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">{{ __('messages.sections.about') }}</p>
                <h2 class="text-ink text-3xl md:text-4xl font-black mb-5">{{ setting('company_name') }}</h2>
                <p class="text-muted leading-relaxed mb-4">
                    PT Indra Jaya Abadi adalah perusahaan kontraktor yang bergerak dalam bidang pekerjaan sipil, pengadaan alat berat dan konstruksi yang menawarkan sistem pekerjaan terpadu dan melakukan bisnis di seluruh Indonesia.
                </p>
                <p class="text-muted leading-relaxed mb-6">
                    Ditetapkan pada tahun 2006 dengan Akta Pendirian No. 93 tanggal 14 Agustus 2006. Berpengalaman dalam berbagai project dan didukung dengan staff management serta teknisi-teknisi terampil, kami terus melakukan ekspansi dan inovasi untuk mendukung berbagai sektor industri.
                </p>
                <a href="{{ url('/about') }}" class="inline-flex items-center gap-2 bg-primary text-black px-6 py-3 rounded font-bold hover:bg-yellow-400 transition-colors">
                    Selengkapnya
                </a>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <img src="{{ asset('images/IMG-20130514-00323_n.jpg') }}" class="rounded-lg w-full h-40 object-cover" alt="Project">
                <img src="{{ asset('images/20150420_095922.jpg') }}" class="rounded-lg w-full h-40 object-cover" alt="Project">
                <img src="{{ asset('images/20170729_112440-1024x768.jpg') }}" class="rounded-lg w-full h-40 object-cover col-span-2" alt="Project">
            </div>
        </div>

        {{-- Culture PINTAR --}}
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase text-center">Culture of Company</p>
        <h3 class="text-ink text-2xl font-black mb-8 text-center">Nilai-Nilai PINTAR</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach([
                ['P','Profesional','Pelayanan profesional dan terbaik dalam setiap pekerjaan dengan sepenuh hati.'],
                ['I','Integritas','Mengedepankan integritas tinggi dalam setiap komitmen project yang dikerjakan.'],
                ['N','Nimble','Siap menghadapi tantangan global dengan implementasi sistem Smart.'],
                ['T','Target of Work','Setiap pekerjaan diselesaikan tepat waktu sesuai target yang disepakati.'],
                ['A','Awesome','Hasil pekerjaan luar biasa yang melampaui ekspektasi klien di setiap proyek.'],
                ['R','Relationship','Hubungan baik dengan tim, rekan bisnis, dan klien nasional maupun internasional.'],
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
