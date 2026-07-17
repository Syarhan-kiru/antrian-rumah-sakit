<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Ambil Antrian</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rs.png') }}">


</head>

<body class="bg-light">


    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card border-0 shadow rounded-4">

                    <div class="card-body text-center p-5">

                        <i class="bi bi-ticket-perforated-fill text-primary" style="font-size: 70px;"></i>

                        <h2 class="fw-bold mt-3">
                            Ambil Nomor Antrian
                        </h2>

                        <p class="text-muted mb-4">
                            Silakan tekan tombol di bawah untuk mengambil nomor antrean umum.
                        </p>

                        <form action="{{ route('antrian.store') }}" method="POST">
                            @csrf

                            <button type="submit" class="btn btn-primary btn-lg px-5 py-3">
                                <i class="bi bi-printer-fill me-2"></i>
                                Ambil Nomor
                            </button>
                        </form>

                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary mt-4">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali ke Dashboard
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>
</body>

</html>