<x-layouts.app title="Galeri HIMASIF ー Himpunan Mahasiswa Sistem Informasi UIKA"
    description="Lihat kembali momen berharga, pencapaian, dan kebersamaan dari seluruh program kerja Himpunan Mahasiswa Sistem Informasi UIKA.">
    @push('head')
        @vite('resources/js/galeri.js')
    @endpush

    @php
        $kategoriList = [
            'semua' => 'Semua',
            'proker' => 'Proker',
            'kebersamaan' => 'Kebersamaan',
        ];

        $heroPhotos = [
            'back' => 'gallery/IMG_0718.jpg',
            'mid' => 'gallery/IMG_3684.jpg',
            'front' => 'gallery/IMG_8599.jpg',
        ];

        $galeriItems = [
            [
                'judul' => 'Aniversary',
                'kategori' => 'kebersamaan',
                'span' => 'tk-gallery__item--wide',
                'foto' => 'gallery/IMG_8599.jpg',
                'drive' => 'https://drive.google.com/drive/folders/1VjsZj2zufiTszaGLwkqTGUps9f3Be9NH',
                'ket' => 'Aniversary HIMASIF 2026',
            ],
            [
                'judul' => 'MAPSIF',
                'kategori' => 'kebersamaan',
                'span' => 'tk-gallery__item--tall',
                'foto' => 'gallery/IMG_3684.jpg',
                'drive' => 'https://drive.google.com/drive/folders/1sSagIotlvn3FlxUQuGaIh8jXMhBZt5Qu',
                'ket' => 'Malam Penyematan Sistem Informasi (MAPSIF) 2026',
            ],
            [
                'judul' => 'SIFA',
                'kategori' => 'kebersamaan',
                'span' => '',
                'foto' => 'gallery/IMG_0718.jpg',
                'drive' => 'https://drive.google.com/drive/folders/1KfD_iiEE8T5WihqFFnIJsAL6nJmkN-N1',
                'ket' => 'Sistem Informasi Fun Academic (SIFA) 2026',
            ],
            [
                'judul' => 'Swimming Day',
                'kategori' => 'proker',
                'span' => '',
                'foto' => 'gallery/IMG-20261003-WA0003.jpg',
                'drive' => 'https://drive.google.com/drive/folders/1GmwsKP4d8RTlNwPTtrYOqiuA8qAi8MZa',
                'ket' => 'Renang bersama oleh Departemen Pemikat (Pengembangan Minat dan Bakat) 2026',
            ],
            [
                'judul' => 'Pengajian Bersama',
                'kategori' => 'proker',
                'span' => '',
                'foto' => 'gallery/20261212-180336.jpg',
                'drive' => 'https://drive.google.com/drive/folders/1GmwsKP4d8RTlNwPTtrYOqiuA8qAi8MZa',
                'ket' => 'Pengajian bersama oleh Departemen Pemikat (Pengembangan Minat dan Bakat) 2026',
            ],
        ];

        $jumlahKategori = count($kategoriList) - 1; // tidak menghitung "Semua"
    @endphp

    <div class="tk-page">
        {{-- ===== HERO 2 KOLOM ===== --}}
        <section class="tk-hero">
            <span class="tk-spark" style="top:20%; left:6%;">&#10022;</span>
            <span class="tk-spark" style="top:16%; right:8%;">&#10022;</span>
            <span class="tk-spark" style="top:54%; left:44%;">&#10022;</span>
            <div class="tk-glow" style="top:32%; left:28%;"></div>
            <div class="tk-glow tk-glow--gold" style="top:35%; right:16%;"></div>

            <div class="tk-container">
                <div class="tk-gl-hero__grid">
                    {{-- Kiri: judul, ajakan, statistik --}}
                    <div class="tk-gl-hero__copy">
                        <span class="tk-eyebrow" data-aos="fade-down" data-aos-duration="800">Galeri HIMASIF</span>
                        <h1 class="tk-title" data-tk-words>Dokumentasi Kegiatan <span
                                class="tk-text-gold">HIMASIF</span></h1>
                        <p class="tk-desc" data-aos="fade-up" data-aos-delay="350" data-aos-duration="800">
                            Lihat kembali momen berharga, pencapaian, dan kebersamaan dari seluruh program kerja
                            Himpunan Mahasiswa Sistem Informasi UIKA.
                        </p>
                        <div class="tk-btn-row" data-aos="fade-up" data-aos-delay="500" data-aos-duration="800">
                            <a href="#momen" class="tk-btn">Lihat Galeri <i class="fa-solid fa-arrow-down"></i></a>
                        </div>
                    </div>

                    {{-- Kanan: tumpukan foto miring --}}
                    <div data-aos="zoom-in" data-aos-delay="250" data-aos-duration="900">
                        <div class="tk-gl-stack">
                            <div class="tk-gl-stack__card tk-gl-stack__card--back">
                                @if (!empty($heroPhotos['back']))
                                    <img class="tk-gl-stack__img" src="{{ img_asset($heroPhotos['back']) }}"
                                        alt="Dokumentasi SIFA 2026">
                                @endif
                            </div>
                            <div class="tk-gl-stack__card tk-gl-stack__card--mid">
                                @if (!empty($heroPhotos['mid']))
                                    <img class="tk-gl-stack__img" src="{{ img_asset($heroPhotos['mid']) }}"
                                        alt="Dokumentasi MAPSIF 2026">
                                @endif
                            </div>
                            <div class="tk-gl-stack__card tk-gl-stack__card--front">
                                @if (!empty($heroPhotos['front']))
                                    <img class="tk-gl-stack__img" src="{{ img_asset($heroPhotos['front']) }}"
                                        alt="Dokumentasi Aniversary HIMASIF 2026" fetchpriority="high">
                                @endif
                            </div>
                            <span class="tk-gl-stack__badge">{{ count($galeriItems) }} momen</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== MOMEN KAMI ===== --}}
        <section class="tk-section" id="momen">
            <div class="tk-glow" style="top:140px; right:6%;"></div>
            <div class="tk-container">
                <div class="tk-section-head tk-center" data-aos="fade-up" data-aos-duration="800">
                    <span class="tk-eyebrow tk-eyebrow--center">Momen Kami</span>
                    <h2 class="tk-title">Setiap Kegiatan <span class="tk-text-gold">Punya Cerita</span></h2>
                </div>

                {{-- Filter tab --}}
                <div class="tk-center">
                    <div class="tk-filter tk-gl-filter" role="group" aria-label="Kategori galeri">
                        <span class="tk-filter__pill" aria-hidden="true"></span>
                        @foreach ($kategoriList as $slug => $label)
                            <button type="button" class="tk-filter__btn {{ $slug === 'semua' ? 'is-active' : '' }}"
                                data-filter="{{ $slug }}" aria-pressed="{{ $slug === 'semua' ? 'true' : 'false' }}">
                                {{ $label }}
                                <span class="tk-filter__count" aria-hidden="true"></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Grid bento --}}
                <div class="tk-gallery" data-page="10">
                    @foreach ($galeriItems as $item)
                        @php
                            $hasPhoto = !empty($item['foto']);
                            $photoUrl = $hasPhoto
                                ? (str_starts_with($item['foto'], 'https://') ? $item['foto'] : img_asset($item['foto']))
                                : img_asset('hero_logo/HIMASIF.webp');
                        @endphp
                        <article
                            class="tk-gallery__item {{ $hasPhoto ? '' : 'tk-gallery__item--placeholder' }} {{ $item['span'] }}"
                            data-category="{{ $item['kategori'] }}" data-title="{{ $item['judul'] }}"
                            data-full="{{ $photoUrl }}" data-drive="{{ $item['drive'] ?? '' }}" tabindex="0"
                            role="button" aria-label="Buka foto {{ $item['judul'] }}">

                            <img class="tk-gallery__photo" src="{{ $photoUrl }}" alt="{{ $item['judul'] }}"
                                loading="lazy" decoding="async">

                            <span class="tk-gallery__chip">{{ $kategoriList[$item['kategori']] ?? $item['kategori'] }}</span>

                            <span class="tk-gallery__open" aria-hidden="true">
                                <i class="fa-solid fa-expand"></i>
                            </span>

                            <div class="tk-gallery__center">
                                <span class="tk-gallery__icon" aria-hidden="true">
                                    <i class="fa-regular fa-image"></i>
                                </span>
                                <h3>{{ $item['judul'] }}</h3>
                                <p>{{ $item['ket'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <p class="tk-gallery__empty">Belum ada foto di kategori ini. Coba pilih kategori lain.</p>

                <div class="tk-btn-row tk-center" style="margin-top:36px;">
                    <button type="button" class="tk-btn tk-btn--ghost" data-tk-more>
                        Lihat Lainnya <i class="fa-solid fa-chevron-down"></i>
                    </button>
                </div>
            </div>
        </section>

        {{-- ===== LIGHTBOX ===== --}}
        <div class="tk-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Pratinjau foto">

            <div class="tk-lightbox__bg" aria-hidden="true"></div>

            <button type="button" class="tk-slider-btn tk-lightbox__close" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <button type="button" class="tk-slider-btn tk-lightbox__prev" aria-label="Sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <div class="tk-lightbox__box">
                <a class="tk-lightbox__image-link" href="#" target="_blank" rel="noopener noreferrer"
                    aria-label="Buka folder foto di Google Drive">
                    <img class="tk-lightbox__img" src="" alt="">
                </a>

                <div class="tk-lightbox__cap">
                    <h3></h3>
                    <span></span>
                    <p class="tk-lightbox__desc"></p>
                </div>

                <div class="tk-lightbox__actions">
                    <a class="tk-lightbox__drive" href="#" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-google-drive"></i> Buka di Google Drive
                    </a>
                    <div class="tk-lightbox__count" aria-live="polite"></div>
                </div>

                <div class="tk-lightbox__thumbs" aria-label="Daftar foto"></div>
            </div>

            <button type="button" class="tk-slider-btn tk-lightbox__next" aria-label="Berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>
    </div>
</x-layouts.app>
