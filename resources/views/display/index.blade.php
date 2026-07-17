<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian RS Thursina</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rs.png') }}">

    <script src="https://code.responsivevoice.org/responsivevoice.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            background: #0f172a;
            color: white;
            overflow: hidden;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        .logo-rs {
            width: 72px;
            height: 72px;
            object-fit: contain;
            background: white;
            border-radius: 18px;
            padding: 8px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, .18);
        }

        .header-text .title,
        .header-text .subtitle,
        .header-text .date {
            text-shadow: 0 2px 6px rgba(0, 0, 0, .25);
        }

        .header-display {
            flex: 0 0 90px;
            background: linear-gradient(135deg, #0d6efd, #198754);
            padding: 14px 32px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .35);
        }

        .title {
            font-size: clamp(26px, 2.2vw, 42px);
            font-weight: 800;
            letter-spacing: 1px;
            line-height: 1.1;
        }

        .clock {
            font-size: clamp(26px, 2vw, 38px);
            font-weight: bold;
            line-height: 1.1;
        }

        .date {
            font-size: clamp(13px, 1vw, 18px);
            opacity: .9;
        }

        .content-area {
            flex: 1;
            min-height: 0;
            padding: 22px 30px;
        }

        .content-area .row {
            height: 100%;
        }

        .video-card {
            height: 100%;
            background: #020617;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(0, 0, 0, .35);
        }

        .video-card video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .loket-wrapper {
            height: 100%;
            display: grid;
            grid-template-rows: 1fr 1fr auto;
            gap: 18px;
        }

        .loket-card {
            min-height: 0;
            background: #1e293b;
            border-radius: 24px;
            padding: 22px 28px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .28);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .next-card {
            background: #1e293b;
            border-radius: 24px;
            padding: 22px 28px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .28);
        }

        .loket-title {
            font-size: clamp(26px, 2.2vw, 40px);
            font-weight: 800;
            color: #f8fafc;
            line-height: 1;
            margin-bottom: 16px;
        }

        .label-antrian {
            font-size: clamp(15px, 1vw, 20px);
            color: #cbd5e1;
            margin-bottom: 6px;
        }

        .nomor-dipanggil {
            font-size: clamp(42px, 5vw, 82px);
            font-weight: 900;
            color: #facc15;
            line-height: 1;
        }

        .nomor-next {
            font-size: clamp(34px, 3.5vw, 64px);
            font-weight: 900;
            color: #38bdf8;
            line-height: 1;
        }

        .footer-running {
            flex: 0 0 60px;
            background: #020617;
            border-top: 3px solid #198754;
            overflow: hidden;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }

        .running-text {
            display: inline-block;
            padding-left: 100%;
            font-size: clamp(18px, 1.5vw, 28px);
            font-weight: 700;
            color: #facc15;
            animation: runningText 25s linear infinite;
        }

        @keyframes runningText {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-100%);
            }
        }

        @media (max-height: 800px) {
            .header-display {
                flex-basis: 78px;
                padding: 10px 28px;
            }

            .content-area {
                padding: 18px 28px;
            }

            .footer-running {
                flex-basis: 52px;
            }

            .loket-wrapper {
                gap: 14px;
            }

            .loket-card {
                padding: 18px 24px;
                border-radius: 20px;
            }

            .next-card {
                padding: 18px 24px;
                border-radius: 20px;
            }

            .loket-title {
                font-size: 32px;
                margin-bottom: 12px;
            }

            .label-antrian {
                font-size: 16px;
                margin-bottom: 4px;
            }

            .nomor-dipanggil {
                font-size: 56px;
            }

            .nomor-next {
                font-size: 48px;
            }
        }

        @media (min-width: 1600px) and (min-height: 900px) {
            .header-display {
                flex-basis: 100px;
            }

            .content-area {
                padding: 28px 34px;
            }

            .footer-running {
                flex-basis: 64px;
            }

            .loket-card {
                padding: 28px 32px;
            }

            .next-card {
                padding: 28px 32px;
            }

            .nomor-dipanggil {
                font-size: 90px;
            }

            .nomor-next {
                font-size: 72px;
            }
        }
    </style>
</head>

<body>

    <div class="header-display d-flex justify-content-between align-items-center">

        <div class="d-flex align-items-center gap-3">

            <img src="{{ asset('images/logo-rs.png') }}"
                alt="Logo RS"
                class="logo-rs">

            <div class="header-text">
                <div class="title">
                    ANTRIAN PENDAFTARAN
                </div>

                <div class="date"></div>
            </div>

        </div>

        <div class="text-end">
            <div class="clock" id="clockDisplay">00:00:00</div>
            <div class="date" id="tanggalDisplay">WIB</div>
        </div>

    </div>
    <div class="container-fluid content-area">
        <div class="row g-4 h-100">

            <div class="col-lg-8 h-100">
                <div class="video-card">
                    <video autoplay muted loop playsinline>
                        <source src="{{ asset('video/video-rs1.mp4') }}" type="video/mp4">
                        Browser Anda tidak mendukung video.
                    </video>
                </div>
            </div>

            <div class="col-lg-4 h-100">
                <div class="loket-wrapper">

                    <div class="loket-card">
                        <div>
                            <div class="loket-title">
                                <i class="bi bi-pc-display me-2"></i>
                                LOKET 1
                            </div>

                            <div class="label-antrian">
                                Sedang Dipanggil
                            </div>

                            <div class="nomor-dipanggil" id="loket1Dipanggil">
                                -
                            </div>
                        </div>
                    </div>

                    <div class="loket-card">
                        <div>
                            <div class="loket-title">
                                <i class="bi bi-pc-display-horizontal me-2"></i>
                                LOKET 2
                            </div>

                            <div class="label-antrian">
                                Sedang Dipanggil
                            </div>

                            <div class="nomor-dipanggil" id="loket2Dipanggil">
                                -
                            </div>
                        </div>
                    </div>

                    <div class="next-card">
                        <div class="label-antrian">
                            Antrian Berikutnya
                        </div>

                        <div class="nomor-next" id="antrianBerikutnya">
                            -
                        </div>

                        <div class="label-antrian mt-2">
                            Sisa Antrian:
                            <span id="sisaAntrian">0</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="footer-running">
        <div class="running-text">
            Selamat datang di RS Thursina • Harap menunggu nomor antrean Anda dipanggil • Kami siap melayani Anda dengan sepenuh hati • Kebutuhan Anda adalah prioritas kami • Siapkan berkas pendaftaran sebelum menuju loket • Terima kasih telah menggunakan layanan kami | IT RS THURSINA - 2025 &copy; All rights reserved
        </div>
    </div>

    <script>
        const urlDisplayData = "{{ route('display.data') }}";

        let lastVoiceKey = null;
        let isFirstLoad = true;
        const angka = {
            '0': 'nol',
            '1': 'satu',
            '2': 'dua',
            '3': 'tiga',
            '4': 'empat',
            '5': 'lima',
            '6': 'enam',
            '7': 'tujuh',
            '8': 'delapan',
            '9': 'sembilan'
        };

        function updateClock() {
            const now = new Date();

            document.getElementById('clockDisplay').innerText =
                now.toLocaleTimeString('id-ID');

            document.getElementById('tanggalDisplay').innerText =
                now.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
        }

        function ubahNomorKeSuara(text) {
            return text.replace(/([A-Z])(\d+)/g, function(_, huruf, nomor) {
                const nomorSuara = nomor
                    .split('')
                    .map(function(digit) {
                        return angka[digit];
                    })
                    .join(' ');

                return huruf + ' ' + nomorSuara;
            });
        }

        function panggilSuara(nomor, loket) {
            const teks = `Nomor antrean ${nomor}, silakan menuju loket ${loket}`;
            const teksSuara = ubahNomorKeSuara(teks);

            if (typeof responsiveVoice === 'undefined') {
                console.log('responsiveVoice belum tersedia.');
                return;
            }

            responsiveVoice.cancel();

            responsiveVoice.speak(
                teksSuara,
                "Indonesian Female", {
                    rate: 0.8,
                    pitch: 1,
                    volume: 10
                }
            );
        }

        function loadDisplayData() {
            fetch(urlDisplayData, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('loket1Dipanggil').innerText =
                        data.loket1.dipanggil ?
                        data.loket1.dipanggil.nomor_antrian :
                        '-';

                    document.getElementById('loket2Dipanggil').innerText =
                        data.loket2.dipanggil ?
                        data.loket2.dipanggil.nomor_antrian :
                        '-';

                    document.getElementById('antrianBerikutnya').innerText =
                        data.antrianBerikutnya ?
                        data.antrianBerikutnya.nomor_antrian :
                        '-';

                    document.getElementById('sisaAntrian').innerText =
                        data.sisaAntrian ?? 0;

                    if (
                        data.panggilanTerbaru &&
                        data.panggilanTerbaru.call_token
                    ) {
                        if (isFirstLoad) {
                            lastVoiceKey = data.panggilanTerbaru.call_token;
                            isFirstLoad = false;
                            return;
                        }

                        if (data.panggilanTerbaru.call_token !== lastVoiceKey) {
                            lastVoiceKey = data.panggilanTerbaru.call_token;

                            panggilSuara(
                                data.panggilanTerbaru.nomor_antrian,
                                data.panggilanTerbaru.loket
                            );
                        }
                    } else {
                        isFirstLoad = false;
                    }
                })
                .catch(error => {
                    console.error('Gagal mengambil data display:', error);
                });
        }

        updateClock();
        loadDisplayData();

        setInterval(updateClock, 1000);
        setInterval(loadDisplayData, 1000);
    </script>

</body>

</html>