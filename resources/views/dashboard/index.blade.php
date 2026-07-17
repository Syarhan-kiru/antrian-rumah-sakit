<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Sistem Antrian RSU Mutiasari</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rs.png') }}">

    <style>
        body {

            background: #edf2f7;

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

        .navbar-custom {
            background: linear-gradient(120deg, #0b74d1 0%, #0789c9 45%, #1fae6f 100%);
            color: white;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .15);
        }

        .title {

            font-size: 32px;

            font-weight: bold;

        }

        .subtitle {

            opacity: .9;

        }

        .stat-card {

            border: none;

            border-radius: 18px;

            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);

            transition: .3s;

        }

        .stat-card:hover {

            transform: translateY(-5px);

        }

        .menu-card {

            border: none;

            border-radius: 20px;

            transition: .3s;

            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);

        }

        .menu-card:hover {

            transform: translateY(-10px);

            box-shadow: 0 15px 35px rgba(0, 0, 0, .18);

        }

        .menu-icon {

            font-size: 65px;

        }

        .footer {

            color: #888;

            font-size: 14px;

        }
    </style>

</head>

<body>

    <div class="navbar-custom py-4">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <div class="d-flex align-items-center gap-3">

                        <img src="{{ asset('images/logo-rs.png') }}"
                            alt="Logo RS"
                            class="logo-rs">

                        <div class="header-text">
                            <div class="title">
                                SISTEM ANTRIAN RS THURSINA
                            </div>

                            <div class="subtitle">
                                Dashboard Manajemen Pelayanan Pasien
                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-md-4 text-end">

                    <h5 id="clock"></h5>

                    <span id="tanggal"></span>

                </div>

            </div>

        </div>

    </div>


    <div class="container py-5">
        <h3 class="mb-4 fw-bold">
            Menu Utama
        </h3>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">

                <a href="{{ route('loket.index', ['loket' => 1]) }}" class="text-decoration-none">

                    <div class="card menu-card p-4 text-center">

                        <i class="bi bi-pc-display menu-icon text-primary"></i>

                        <h4 class="mt-3">

                            Loket 1

                        </h4>

                        <p class="text-muted">

                            Operator Pelayanan

                        </p>

                    </div>

                </a>

            </div>

            <div class="col-lg-3 col-md-6">

                <a href="{{ route('loket.index', ['loket' => 2]) }}" class="text-decoration-none">

                    <div class="card menu-card p-4 text-center">

                        <i class="bi bi-pc-display-horizontal menu-icon text-success"></i>

                        <h4 class="mt-3">

                            Loket 2

                        </h4>

                        <p class="text-muted">

                            Operator Pelayanan

                        </p>

                    </div>

                </a>

            </div>

            <div class="col-lg-3 col-md-6">

                <a href="{{ route('display.index') }}" class="text-decoration-none">

                    <div class="card menu-card p-4 text-center">

                        <i class="bi bi-tv menu-icon text-warning"></i>

                        <h4 class="mt-3">

                            Display

                        </h4>

                        <p class="text-muted">

                            Monitor Antrian

                        </p>

                    </div>

                </a>

            </div>

            <div class="col-lg-3 col-md-6">

                <a href="{{ route('antrian.index') }}" class="text-decoration-none">

                    <div class="card menu-card p-4 text-center">

                        <i class="bi bi-printer menu-icon text-danger"></i>

                        <h4 class="mt-3">

                            Cetak Nomor

                        </h4>

                        <p class="text-muted">

                            Mesin Pengambilan Tiket

                        </p>

                    </div>

                </a>

            </div>

        </div>

    </div>


    <div class="container text-center mt-5 footer">

        © 2026 Sistem Informasi Antrian RS THURSINA

    </div>


    <script>
        function updateClock() {

            const now = new Date();

            document.getElementById('clock').innerHTML = now.toLocaleTimeString('id-ID');

            document.getElementById('tanggal').innerHTML = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });

        }

        setInterval(updateClock, 1000);

        updateClock();
    </script>

</body>

</html>