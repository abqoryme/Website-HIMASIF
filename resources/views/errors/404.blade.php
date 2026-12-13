<x-layouts.app
    title="Halaman Tidak Ditemukan (404) ー HIMASIF"
    description="Halaman yang kamu cari tidak ditemukan di website HIMASIF."
    :noindex="true"
>
    <div class="tk-page">
        <section class="tk-hero" style="min-height: 80vh; display: flex; align-items: center;">
            <span class="tk-spark" style="top:24%; left:12%;">&#10022;</span>
            <span class="tk-spark" style="top:18%; right:14%;">&#10022;</span>
            <span class="tk-spark" style="bottom:22%; left:20%;">&#10022;</span>
            <div class="tk-glow" style="top:30%; left:30%;"></div>
            <div class="tk-glow tk-glow--gold" style="bottom:20%; right:12%;"></div>

            <div class="tk-container tk-center">
                <span class="tk-eyebrow tk-eyebrow--center" data-aos="fade-down" data-aos-duration="800">Error 404</span>

                <p data-aos="zoom-in" data-aos-duration="900"
                   style="font-family: var(--tk-font-head); font-weight: 800; line-height: 1; font-size: clamp(88px, 22vw, 200px); color: transparent; -webkit-text-stroke: 2px var(--tk-gold); margin: 0 0 8px;">
                    404
                </p>

                <h1 class="tk-title" data-tk-words>Halaman Tidak <span class="tk-text-gold">Ditemukan</span></h1>

                <p class="tk-desc" data-aos="fade-up" data-aos-delay="350" data-aos-duration="800">
                    Maaf, halaman yang kamu cari mungkin sudah dipindahkan, dihapus, atau alamatnya salah ketik.
                    Yuk kembali ke beranda atau jelajahi halaman lainnya.
                </p>

                <div class="tk-btn-row" data-aos="fade-up" data-aos-delay="500" data-aos-duration="800">
                    <a href="{{ route('home') }}" class="tk-btn">Kembali ke Beranda <i class="fa-solid fa-house"></i></a>
                    <a href="{{ route('pages.kontak') }}" class="tk-btn tk-btn--ghost">Hubungi Kami</a>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
