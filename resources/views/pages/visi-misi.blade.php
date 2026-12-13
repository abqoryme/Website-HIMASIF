<x-layouts.app title="Visi & Misi HIMASIF ー Himpunan Mahasiswa Sistem Informasi UIKA"
    description="Arah gerak HIMASIF dalam membangun mahasiswa Sistem Informasi UIKA yang sistematis, kolaboratif, dan berdampak.">
    @push('head')
        @vite('resources/js/visi-misi.js')
    @endpush

    @php
        $panels = [
            'Visi' => 'Menjadikan Himpunan Mahasiswa Sistem Informasi sebagai ruang untuk berekspresi, berinovasi serta menciptakan lingkungan yang solidaritas, dinamis dan inklusif.',
            'Misi' => 'Menjadikan HIMASIF sebagai wadah untuk mengoptimalkan minat bakat dan potensi yang dimiliki mahasiswa Sistem Informasi Universitas Nasional, meningkatkan rasa kebersamaan dan kepedulian antarmahasiswa Sistem Informasi Universitas Nasional, menjalin kerja sama dan membangun relasi dengan berbagai pihak, baik internal maupun eksternal, serta menciptakan lingkungan kepengurusan yang aktif dan progresif.',
        ];
        $nilaiList = ['SISTEMATIS', 'EFISIENSI', 'KOLABORATIF', 'INOVATIF', 'REFORMASI', 'AKTIF', 'BERDAMPAK'];
    @endphp

       <div class="tk-page tk-vm">
        {{-- HERO --}}
        <section class="tk-hero tk-hero--image">
            <div class="tk-hero__bg">
                <img src="{{ img_asset('hero_slide/bg-hero-1.webp') }}" alt="HIMASIF UIKA">
            </div>
            <span class="tk-spark" style="top:24%; left:10%;">&#10022;</span>
            <span class="tk-spark" style="top:18%; right:12%;">&#10022;</span>
            <div class="tk-glow" style="top:35%; left:20%;"></div>

            <div class="tk-container tk-center">
                <p class="tk-hero__sub" data-aos="fade-down" data-aos-duration="800">HIMASIF 2026</p>
                <h1 class="tk-title" data-tk-words>VISI <span class="tk-text-gold">&amp; MISI</span></h1>
                <p class="tk-desc" data-aos="fade-up" data-aos-delay="350" data-aos-duration="800">
                    Arah gerak HIMASIF dalam membangun mahasiswa Sistem Informasi UIKA yang sistematis, kolaboratif, dan
                    berdampak.
                </p>
                <a href="#arah-gerak" class="tk-scroll-hint" aria-label="Gulir ke bawah" data-aos="fade-up"
                    data-aos-delay="500">
                    <span></span>
                    Gulir
                </a>
            </div>
        </section>

        {{-- MARQUEE --}}
        <div class="tk-marquee" aria-label="Nilai Kabinet HIMASIF">
            <div class="tk-marquee__track">
                @foreach (['SISTEMATIS', 'EFISIENSI', 'KOLABORATIF', 'INOVATIF', 'REFORMASI', 'AKTIF', 'BERDAMPAK'] as $nilai)
                    <span class="tk-marquee__item">{{ $nilai }} <span class="tk-text-gold">&#10022;</span></span>
                @endforeach
            </div>
        </div>

        {{-- ARAH GERAK, VISI, MISI --}}
        <section class="tk-section" id="arah-gerak">
            <div class="tk-glow tk-glow--gold" style="top:28%; right:8%;"></div>
            <div class="tk-container">
                <div class="tk-intro" style="margin-bottom:56px;">
                    <div data-aos="fade-right" data-aos-duration="800">
                        <span class="tk-eyebrow">Arah Gerak</span>
                        <h2 class="tk-title">Visi dan Misi Sistem Informasi</h2>
                        <p class="tk-desc">
                            Arah gerak Himpunan Mahasiswa Sistem Informasi dalam berekspresi, berinovasi, dan
                            bertumbuh bersama.
                        </p>
                    </div>
                    <div class="tk-intro__media" data-aos="fade-left" data-aos-duration="800">
                        <img src="{{ img_asset('hero_team/sifa-bersama.webp') }}" alt="Pengurus HIMASIF" loading="lazy">
                    </div>
                </div>

                <div class="tk-card tk-shine tk-visi tk-split" data-aos="zoom-in" data-aos-duration="800">
                    <span class="tk-visi__corner tk-visi__corner--tl" aria-hidden="true"></span>
                    <span class="tk-visi__corner tk-visi__corner--br" aria-hidden="true"></span>
                    <div class="tk-split__label"><span class="tk-visi__badge">VISI</span></div>
                    <p class="tk-visi__text" data-tk-reveal data-tk-keys="solidaritas,dinamis,inklusif,berinovasi">
                        “Menjadikan Himpunan Mahasiswa Sistem Informasi sebagai ruang untuk berekspresi, berinovasi
                        serta menciptakan lingkungan yang solidaritas, dinamis dan inklusif.”
                    </p>
                </div>

                <div class="tk-card tk-shine tk-visi tk-split" data-aos="zoom-in" data-aos-duration="800">
                    <span class="tk-visi__corner tk-visi__corner--tl" aria-hidden="true"></span>
                    <span class="tk-visi__corner tk-visi__corner--br" aria-hidden="true"></span>
                    <div class="tk-split__label"><span class="tk-visi__badge">MISI</span></div>
                    <p class="tk-visi__text" data-tk-reveal data-tk-keys="kebersamaan,kepedulian,relasi,progresif">
                        “Menjadikan Himasif sebagai wadah untuk mengoptimalkan minat bakat dan potensi yang dimiliki
                        mahasiswa sistem informasi Universitas Nasional, Meningkatkan rasa kebersamaan dan kepedulian
                        antar mahasiswa sistem informasi Universitas Nasional, Menjalin kerjasama dan membangun relasi
                        dengan berbagai pihak, baik internal maupun eksternal, Menciptakan lingkungan kepengurusan yang
                        aktif dan progresif.”
                    </p>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>