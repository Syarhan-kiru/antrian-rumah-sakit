<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Loket {{ $loket }}</title>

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
            background: rgba(255, 255, 255, 0.92);
            border-radius: 18px;
            padding: 8px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, .18);
        }

        .header-loket {
            background: linear-gradient(135deg, #0b74d1 0%, #00a6c8 45%, #7ac943 100%);
            color: white;
            border-radius: 0 0 24px 24px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .15);
        }

        .card-custom {
            border: none;
            border-radius: 22px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
        }

        .nomor-antrian {
            font-size: 110px;
            font-weight: 800;
            color: #0d6efd;
            line-height: 1;
        }

        .tombol-loket {
            min-width: 210px;
        }

        .stat-number {
            font-size: 42px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header-loket py-4 mb-4">
        <div class="container d-flex justify-content-between align-items-center">

            <div class="d-flex align-items-center gap-3">

                <img src="{{ asset('images/logo-rs.png') }}"
                    alt="Logo RS"
                    class="logo-rs">

                <div>
                    <h2 class="fw-bold mb-1">
                        LOKET {{ $loket }}
                    </h2>

                    <span>
                        Mengambil antrean berdasarkan loket yang kosong terlebih dahulu
                    </span>
                </div>

            </div>

            <a href="{{ route('dashboard') }}" class="btn btn-light">
                <i class="bi bi-house-door me-1"></i>
                Dashboard
            </a>

        </div>
    </div>

    <div class="container pb-5">

        <div id="alertContainer"></div>

        <div class="row g-4 mb-4">

            <div class="col-lg-8">

                <div class="card card-custom h-100">
                    <div class="card-body text-center p-5">

                        <p class="text-muted mb-2">
                            Nomor Antrean Loket {{ $loket }}
                        </p>

                        <div class="nomor-antrian" id="nomorAktif">
                            {{ $antrianAktif?->nomor_antrian ?? '-' }}
                        </div>

                        <div id="statusAktif" class="mt-3">
                            @if ($antrianAktif)
                            <span class="badge text-bg-info fs-6">
                                Sedang Dipanggil
                            </span>
                            @else
                            <span class="badge text-bg-secondary fs-6">
                                Tidak Ada Antrean
                            </span>
                            @endif
                        </div>

                        <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">

                            <form action="{{ route('loket.panggil', ['loket' => $loket]) }}" method="POST" class="form-ajax">
                                @csrf

                                <button id="btnPanggil" type="submit" class="btn btn-primary btn-lg tombol-loket"
                                    {{ !$antrianAktif ? 'disabled' : '' }}>
                                    <i class="bi bi-megaphone-fill me-2"></i>
                                    Panggil
                                </button>
                            </form>

                            <form action="{{ route('loket.berikutnya', ['loket' => $loket]) }}" method="POST" class="form-ajax">
                                @csrf

                                <button id="btnBerikutnya" type="submit" class="btn btn-warning btn-lg tombol-loket"
                                    {{ !$antrianAktif ? 'disabled' : '' }}>
                                    <i class="bi bi-skip-forward-fill me-2"></i>
                                    Antrian Selanjutnya
                                </button>
                            </form>

                            <form action="{{ route('loket.selesai-utama', ['loket' => $loket]) }}" method="POST" class="form-ajax">
                                @csrf

                                <button id="btnSelesai" type="submit" class="btn btn-success btn-lg tombol-loket"
                                    {{ !$antrianAktif ? 'disabled' : '' }}>
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Selesai
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="card card-custom h-50">
                    <div class="card-body">
                        <small class="text-muted">Sisa Antrean Baru</small>
                        <div class="stat-number text-warning" id="sisaAntrian">
                            {{ $sisaAntrian }}
                        </div>



                        <p class="text-muted mb-0">
                            Antrean yang belum pernah masuk loket.
                        </p>
                    </div>
                </div>

            </div>

        </div>

        <div class="card card-custom">
            <div class="card-body p-4">

                <h4 class="fw-bold mb-1">
                    Daftar Antrean Menunggu
                </h4>

                <p class="text-muted">
                    Berisi nomor antrean yang sudah dipanggil, tetapi pasien belum datang ke loket.
                </p>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nomor Antrean</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="bodySkipped">
                            @forelse ($skipped as $antrian)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-bold fs-5">
                                    {{ $antrian->nomor_antrian }}
                                </td>

                                <td>
                                    <span class="badge text-bg-warning">
                                        Menunggu
                                    </span>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        <form action="{{ route('loket.skipped.panggil', ['loket' => $loket, 'antrian' => $antrian->id]) }}"
                                            method="POST" class="form-ajax">
                                            @csrf

                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="bi bi-megaphone-fill"></i>
                                                Panggil
                                            </button>
                                        </form>

                                        <form action="{{ route('loket.skipped.selesai', ['loket' => $loket, 'antrian' => $antrian->id]) }}"
                                            method="POST" class="form-ajax">
                                            @csrf

                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-check-circle-fill"></i>
                                                Selesai
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Tidak ada antrean yang menunggu.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>

    <script>
        const loket = @json($loket);
        const urlDataLoket = "{{ route('loket.data', ['loket' => $loket]) }}";
        const csrfToken = "{{ csrf_token() }}";

        function tampilkanAlert(data) {
            const container = document.getElementById('alertContainer');

            const warna = data.success ? 'success' : 'danger';
            const icon = data.success ? 'check-circle-fill' : 'exclamation-triangle-fill';

            container.innerHTML = `
            <div class="alert alert-${warna} alert-dismissible fade show">
                <i class="bi bi-${icon} me-2"></i>
                ${data.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        }

        function updateTombol(adaAntrian) {
            document.getElementById('btnPanggil').disabled = !adaAntrian;
            document.getElementById('btnBerikutnya').disabled = !adaAntrian;
            document.getElementById('btnSelesai').disabled = !adaAntrian;
        }

        function renderSkipped(skipped) {
            const tbody = document.getElementById('bodySkipped');

            let html = '';

            skipped.forEach(function(antrian, index) {
                html += `
                <tr>
                    <td>${index + 1}</td>

                    <td class="fw-bold fs-5">
                        ${antrian.nomor_antrian}
                    </td>

                    <td>
                        <span class="badge text-bg-warning">
                            Menunggu
                        </span>
                    </td>

                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">

                            <form action="/loket/${loket}/skipped/${antrian.id}/panggil" method="POST" class="form-ajax">
                                <input type="hidden" name="_token" value="${csrfToken}">

                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-megaphone-fill"></i>
                                    Panggil
                                </button>
                            </form>

                            <form action="/loket/${loket}/skipped/${antrian.id}/selesai" method="POST" class="form-ajax">
                                <input type="hidden" name="_token" value="${csrfToken}">

                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Selesai
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            `;
            });

            if (html === '') {
                html = `
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Tidak ada antrean yang menunggu.
                    </td>
                </tr>
            `;
            }

            tbody.innerHTML = html;
        }

        function loadDataLoket() {
            fetch(urlDataLoket, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    const adaAntrian = data.antrianAktif !== null;

                    document.getElementById('nomorAktif').innerText =
                        adaAntrian ? data.antrianAktif.nomor_antrian : '-';

                    document.getElementById('statusAktif').innerHTML =
                        adaAntrian ?
                        `<span class="badge text-bg-info fs-6">Sedang Dipanggil</span>` :
                        `<span class="badge text-bg-secondary fs-6">Tidak Ada Antrean</span>`;

                    document.getElementById('sisaAntrian').innerText = data.sisaAntrian;

                    updateTombol(adaAntrian);
                    renderSkipped(data.skipped);
                })
                .catch(error => {
                    console.error('Gagal mengambil data loket:', error);
                });
        }

        document.addEventListener('submit', function(e) {
            const form = e.target;

            if (!form.matches('form.form-ajax')) {
                return;
            }

            e.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            const teksAwal = button ? button.innerHTML : '';

            if (button) {
                button.disabled = true;
                button.innerHTML = 'Memproses...';
            }

            fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    tampilkanAlert(data);
                    loadDataLoket();

                    if (data.message) {
                        console.log(data.message);
                    }
                })
                .catch(error => {
                    console.error('Gagal menjalankan aksi:', error);
                })
                .finally(() => {
                    if (button) {
                        button.disabled = false;
                        button.innerHTML = teksAwal;
                    }
                });
        });

        setInterval(loadDataLoket, 3000);

        loadDataLoket();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>