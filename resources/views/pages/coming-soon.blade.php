
@php
    // Pengaturan Coming Soon
    $showSchedule = false;

    // Jadwal publikasi (zona waktu WIB)
    $publishAt = '2026-12-20 09:00:00';

    // Informasi halaman
    $comingTitle = 'Something Exciting Is Coming';
    $comingDescription = 'Kami sedang mempersiapkan sesuatu yang menarik untuk kamu. Nantikan informasi terbaru dari HIMASIF!';
@endphp

<x-layouts.app :title="'Coming Soon ー '.config('site.name')">

    <section class="coming-page">

        <div class="coming-glow glow-one"></div>
        <div class="coming-glow glow-two"></div>

        <div class="coming-content">

            <div class="coming-logo">
                <i class="bi bi-stars"></i>
            </div>

            <span class="coming-label">
                <span class="coming-indicator"></span>
                COMING SOON
            </span>

            <h1>
                {{ $comingTitle }}
            </h1>

            <p class="coming-description">
                {{ $comingDescription }}
            </p>

            @if($showSchedule)

                <div class="coming-schedule">

                    <div class="schedule-heading">
                        <i class="bi bi-calendar-event"></i>
                        <span>ESTIMATED RELEASE</span>
                    </div>

                    <div class="countdown" id="comingCountdown"
                         data-date="{{ $publishAt }}">

                        <div class="countdown-item">
                            <strong id="days">00</strong>
                            <span>HARI</span>
                        </div>

                        <div class="countdown-item">
                            <strong id="hours">00</strong>
                            <span>JAM</span>
                        </div>

                        <div class="countdown-item">
                            <strong id="minutes">00</strong>
                            <span>MENIT</span>
                        </div>

                        <div class="countdown-item">
                            <strong id="seconds">00</strong>
                            <span>DETIK</span>
                        </div>

                    </div>

                    <div class="coming-date">
                        <i class="bi bi-clock"></i>
                        <span id="publishDate"></span>
                        <span>WIB</span>
                    </div>

                    <p class="countdown-status" id="countdownStatus">
                        Kami sedang mempersiapkannya.
                    </p>

                </div>

            @else

                <div class="coming-unscheduled">
                    <i class="bi bi-hourglass-split"></i>
                    <span>Sedang dalam tahap persiapan</span>
                </div>

            @endif

            <a href="{{ route('home') }}" class="coming-home">
                <i class="bi bi-house-door-fill"></i>
                <span>Kembali ke Beranda</span>
            </a>

            <div class="coming-footer">
                <span>HIMASIF</span>
                <span class="coming-dot"></span>
                <span>Himpunan Mahasiswa Sistem Informasi</span>
            </div>

        </div>
    </section>

    <style>
        .coming-page {
            min-height: 85vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 150px 24px 80px;
            background: #01082D;
            isolation: isolate;
        }

        .coming-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
            width: 100%;
        }

        .coming-glow {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            filter: blur(110px);
            opacity: .18;
            pointer-events: none;
        }

        .glow-one {
            background: #2563EB;
            top: 0;
            left: -100px;
        }

        .glow-two {
            background: #06B6D4;
            bottom: 0;
            right: -100px;
        }

        .coming-logo {
            font-size: 42px;
            color: #60A5FA;
            margin-bottom: 20px;
            animation: coming-float 3s ease-in-out infinite;
        }

        .coming-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 4px;
            color: #60A5FA;
            margin-bottom: 25px;
        }

        .coming-indicator {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #3B82F6;
            box-shadow: 0 0 12px #3B82F6;
            animation: coming-pulse 1.5s infinite;
        }

        .coming-content h1 {
            font-size: clamp(30px, 6vw, 48px);
            line-height: 1.2;
            font-weight: 900;
            color: white;
            margin: 0 0 18px;
            letter-spacing: -1.5px;
        }

        .coming-description {
            color: rgba(255,255,255,.65);
            font-size: 15px;
            line-height: 1.8;
            max-width: 500px;
            margin: 0 auto;
        }

        .coming-schedule {
            margin: 40px auto 30px;
            padding: 25px 20px;
            max-width: 490px;
            border: 1px solid rgba(96,165,250,.18);
            border-radius: 18px;
            background: rgba(255,255,255,.035);
            backdrop-filter: blur(12px);
        }

        .schedule-heading {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            color: #93C5FD;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 25px;
        }

        .countdown {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .countdown-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 16px 5px;
            border-radius: 12px;
            background: rgba(37,99,235,.12);
            border: 1px solid rgba(96,165,250,.12);
        }

        .countdown-item strong {
            font-size: clamp(25px, 6vw, 38px);
            line-height: 1;
            color: #fff;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .countdown-item span {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #60A5FA;
        }

        .coming-date {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 23px;
            color: rgba(255,255,255,.75);
            font-size: 12px;
        }

        .countdown-status {
            color: rgba(255,255,255,.4);
            font-size: 11px;
            margin: 15px 0 0;
        }

        .coming-unscheduled {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 35px 0;
            padding: 14px 22px;
            border: 1px solid rgba(96,165,250,.2);
            border-radius: 30px;
            color: #93C5FD;
            background: rgba(37,99,235,.1);
            font-size: 13px;
        }

        .coming-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 14px 25px;
            border-radius: 10px;
            color: white;
            background: #2563EB;
            border: 1px solid #2563EB;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: .3s ease;
        }

        .coming-home:hover {
            background: #1D4ED8;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(37,99,235,.3);
        }

        .coming-footer {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 60px;
            color: rgba(255,255,255,.4);
            font-size: 11px;
        }

        .coming-footer span:first-child {
            color: #60A5FA;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .coming-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: #60A5FA;
        }

        @keyframes coming-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes coming-pulse {
            50% { opacity: .35; }
        }

        @media(max-width: 480px) {
            .coming-page {
                padding: 130px 18px 60px;
            }

            .coming-schedule {
                padding: 20px 12px;
            }

            .countdown {
                gap: 7px;
            }

            .countdown-item {
                padding: 15px 3px;
            }

            .coming-footer {
                margin-top: 40px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            .coming-logo,
            .coming-indicator {
                animation: none;
            }

            .coming-home {
                transition: none;
            }
        }
    </style>

    @if($showSchedule)
        <script>
            (() => {
                const countdown = document.getElementById('comingCountdown');
                if (!countdown) return;

                // Waktu publikasi menggunakan zona WIB (UTC+7)
                const target = new Date(
                    countdown.dataset.date.replace(' ', 'T') + '+07:00'
                ).getTime();

                const dateElement = document.getElementById('publishDate');
                const statusElement = document.getElementById('countdownStatus');

                const date = new Date(target);

                dateElement.textContent = new Intl.DateTimeFormat('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    timeZone: 'Asia/Jakarta'
                }).format(date);

                function updateCountdown() {
                    const distance = target - Date.now();

                    if (distance <= 0) {
                        ['days', 'hours', 'minutes', 'seconds'].forEach(id => {
                            document.getElementById(id).textContent = '00';
                        });

                        statusElement.textContent = 'Waktu publikasi yang direncanakan telah tiba.';
                        clearInterval(timer);
                        return;
                    }

                    const values = {
                        days: Math.floor(distance / 86400000),
                        hours: Math.floor((distance % 86400000) / 3600000),
                        minutes: Math.floor((distance % 3600000) / 60000),
                        seconds: Math.floor((distance % 60000) / 1000)
                    };

                    Object.entries(values).forEach(([id, value]) => {
                        document.getElementById(id).textContent =
                            String(value).padStart(2, '0');
                    });
                }

                updateCountdown();
                const timer = setInterval(updateCountdown, 1000);
            })();
        </script>
    @endif

</x-layouts.app>
