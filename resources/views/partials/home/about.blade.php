<section id="about" class="bg-surface py-20">
    <div class="max-w-7xl mx-auto px-5">
        <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">— {{ __('messages.sections.about') }}</p>
                <h2 class="text-ink text-3xl md:text-4xl font-black mb-5">{{ setting('company_name') }}</h2>
                <p class="text-muted leading-relaxed mb-4">
                    PT Indra Jaya Abadi adalah perusahaan kontraktor yang bergerak dalam bidang pekerjaan sipil, pengadaan alat berat dan konstruksi yang menawarkan sistem pekerjaan terpadu dan melakukan bisnis di seluruh Indonesia.
                </p>
                <p class="text-muted leading-relaxed mb-6">
                    Ditetapkan pada tahun 2006 dengan Akta Pendirian No. 93 tanggal 14 Agustus 2006. Berpengalaman dalam berbagai project dan didukung dengan staff management serta teknisi-teknisi terampil, kami terus melakukan ekspansi dan inovasi untuk mendukung berbagai sektor industri.
                </p>
                <a href="{{ url('/about') }}" class="inline-flex items-center gap-2 bg-primary text-black px-6 py-3 rounded font-bold hover:bg-yellow-400 transition-colors">
                    Selengkapnya →
                </a>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <img src="{{ asset('images/IMG-20130514-00323_n.jpg') }}" class="rounded-lg w-full h-40 object-cover" alt="Project">
                <img src="{{ asset('images/20150420_095922.jpg') }}" class="rounded-lg w-full h-40 object-cover" alt="Project">
                <img src="{{ asset('images/20170729_112440-1024x768.jpg') }}" class="rounded-lg w-full h-40 object-cover col-span-2" alt="Project">
            </div>
        </div>

        {{-- Culture PINTAR --}}
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase text-center">— Culture of Company</p>
        <h3 class="text-ink text-2xl font-black mb-8 text-center">Nilai-Nilai PINTAR</h3>
        <div class="grid md:grid-cols-3 gap-4">
            @foreach([
                ['P','Profesional','PT Indra Jaya Abadi memberikan pelayanan profesional dan terbaik dalam proses layanan dan pekerjaan dengan sepenuh hati.'],
                ['I','Integritas','Kami selalu mengedepankan integritas tinggi untuk memastikan komitmen kami terhadap project-project yang kami kerjakan.'],
                ['N','Nimble','Dengan mengimplementasikan sistem Smart, PT Indra Jaya Abadi siap dengan tantangan-tantangan global yang harus dihadapi.'],
                ['T','Target of Work','Setiap pekerjaan diselesaikan tepat waktu sesuai target yang telah disepakati bersama klien kami.'],
                ['A','Awesome','Memberikan hasil pekerjaan yang luar biasa melampaui ekspektasi klien dalam setiap proyek yang kami tangani.'],
                ['R','Relationship','Mengedepankan hubungan baik / partnership dengan tim dan juga rekan bisnis serta klien kami. Baik nasional maupun internasional.'],
            ] as [$letter, $name, $desc])
                <div class="reveal bg-white rounded-xl p-6 border-l-4 border-primary shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-black font-black text-lg mb-3">{{ $letter }}</div>
                    <h4 class="text-ink font-bold mb-2">{{ $name }}</h4>
                    <p class="text-muted text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
