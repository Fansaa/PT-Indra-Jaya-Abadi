<section id="about" class="bg-surface min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <div class="grid md:grid-cols-2 gap-12 items-center">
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
    </div>
</section>
