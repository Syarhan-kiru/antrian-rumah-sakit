<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tiket {{ $antrian->nomor_antrian }}</title>


    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            text-align: center;
            color: #000;
        }

        .tiket {
            width: 80mm;
            margin: 0 auto;
            padding: 8px;
        }

        .judul {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .subjudul {
            font-size: 12px;
            margin-bottom: 12px;
        }

        .nomor-label {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .nomor-antrian {
            font-size: 52px;
            font-weight: bold;
            margin: 8px 0;
        }

        .garis {
            border-top: 1px dashed #000;
            margin: 12px 0;
        }

        .keterangan {
            font-size: 12px;
            line-height: 1.5;
        }

        .no-print {
            margin-top: 25px;
        }

        @media print {
            @page {
                size: 80mm auto;
                margin: 0;
            }

            .no-print {
                display: none;
            }

            body {
                margin: 0;
            }

            .tiket {
                width: 80mm;
                padding: 6px;
            }
        }
    </style>


</head>

<body>

    <div class="tiket">

        <div class="judul">
            RS THURSINA
        </div>

        <div class="subjudul">
            SISTEM ANTRIAN PELAYANAN
        </div>

        <div class="garis"></div>

        <div class="nomor-label">
            NOMOR ANTRIAN ANDA
        </div>

        <div class="nomor-antrian">
            {{ $antrian->nomor_antrian }}
        </div>

        <div class="garis"></div>

        <div class="keterangan">
            Tanggal: {{ $antrian->tanggal->format('d-m-Y') }}<br>
            Jam Ambil: {{ $antrian->created_at->format('H:i') }} WIB<br><br>

            Harap menunggu panggilan petugas.
            <br>
            Nomor ini hanya berlaku pada hari dicetak
        </div>

    </div>



    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 400);
        });

        window.addEventListener('afterprint', function() {
            window.location.href = "{{ route('antrian.index') }}";
        });
    </script>


</body>

</html>