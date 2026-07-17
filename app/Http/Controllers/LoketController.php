<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoketController extends Controller
{
    private function bersihkanAntrianLama()
    {
        Antrian::whereDate('tanggal', '<', now()->toDateString())->delete();
    }

    private function ambilAntrianAktif($loket)
    {
        return Antrian::whereDate('tanggal', now()->toDateString())
            ->where('loket', $loket)
            ->where('status', 'calling')
            ->orderBy('nomor_urut', 'asc')
            ->first();
    }

    private function assignAntrianBerikutnya($loket)
    {
        return DB::transaction(function () use ($loket) {
            $aktif = $this->ambilAntrianAktif($loket);

            if ($aktif) {
                return $aktif;
            }

            $antrian = Antrian::whereDate('tanggal', now()->toDateString())
                ->where('status', 'waiting')
                ->orderBy('nomor_urut', 'asc')
                ->lockForUpdate()
                ->first();

            if (!$antrian) {
                return null;
            }

            $antrian->update([
                'loket' => $loket,
                'status' => 'calling',
            ]);

            return $antrian;
        });
    }

    private function responseAjax($success, $message, $suara = null)
    {
        if (request()->ajax()) {
            return response()->json([
                'success' => $success,
                'message' => $message,
                'suara_panggilan' => $suara,
            ]);
        }

        $response = back()->with($success ? 'success' : 'error', $message);

        if ($suara) {
            $response->with('suara_panggilan', $suara);
        }

        return $response;
    }

    public function index($loket)
    {
        $this->bersihkanAntrianLama();

        $antrianAktif = $this->assignAntrianBerikutnya($loket);

        $skipped = Antrian::whereDate('tanggal', now()->toDateString())
            ->where('status', 'skipped')
            ->orderBy('nomor_urut', 'asc')
            ->get();

        $sisaAntrian = Antrian::whereDate('tanggal', now()->toDateString())
            ->where('status', 'waiting')
            ->count();

        return view('loket.index', compact(
            'loket',
            'antrianAktif',
            'skipped',
            'sisaAntrian'
        ));
    }

    public function data($loket)
    {
        $this->bersihkanAntrianLama();

        $antrianAktif = $this->assignAntrianBerikutnya($loket);

        $skipped = Antrian::whereDate('tanggal', now()->toDateString())
            ->where('status', 'skipped')
            ->orderBy('nomor_urut', 'asc')
            ->get()
            ->map(function ($antrian) {
                return [
                    'id' => $antrian->id,
                    'nomor_antrian' => $antrian->nomor_antrian,
                    'status' => $antrian->status,
                ];
            });

        $sisaAntrian = Antrian::whereDate('tanggal', now()->toDateString())
            ->where('status', 'waiting')
            ->count();

        return response()->json([
            'antrianAktif' => $antrianAktif ? [
                'id' => $antrianAktif->id,
                'nomor_antrian' => $antrianAktif->nomor_antrian,
                'status' => $antrianAktif->status,
                'loket' => $antrianAktif->loket,
            ] : null,

            'skipped' => $skipped,
            'sisaAntrian' => $sisaAntrian,
        ]);
    }

   public function panggil($loket)
{
    $this->bersihkanAntrianLama();

    $antrian = $this->assignAntrianBerikutnya($loket);

    if (!$antrian) {
        return $this->responseAjax(false, 'Tidak ada antrean untuk dipanggil.');
    }

    $antrian->update([
        'status' => 'calling',
        'loket' => $loket,
        'call_token' => (string) Str::uuid(),
    ]);

    return $this->responseAjax(
        true,
        'Memanggil nomor ' . $antrian->nomor_antrian
    );
}

  public function berikutnya($loket)
{
    $this->bersihkanAntrianLama();

    $antrian = $this->ambilAntrianAktif($loket);

    if (!$antrian) {
        return $this->responseAjax(false, 'Tidak ada antrean aktif.');
    }

    $nomor = $antrian->nomor_antrian;

    $antrian->update([
        'status' => 'skipped',
        'loket' => null,
        'call_token' => null,
    ]);

    $this->assignAntrianBerikutnya($loket);

    return $this->responseAjax(
        true,
        'Antrean ' . $nomor . ' dipindahkan ke daftar menunggu.'
    );
}

    public function selesaiUtama($loket)
    {
        $this->bersihkanAntrianLama();

        $antrian = $this->ambilAntrianAktif($loket);

        if (!$antrian) {
            return $this->responseAjax(false, 'Tidak ada antrean aktif untuk diselesaikan.');
        }

        $nomor = $antrian->nomor_antrian;

       $antrian->update([
    'status' => 'done',
    'loket' => $loket,
    'call_token' => null,
]);

        $this->assignAntrianBerikutnya($loket);

        return $this->responseAjax(
            true,
            'Antrean ' . $nomor . ' telah selesai.'
        );
    }

   public function panggilSkipped($loket, Antrian $antrian)
{
    if ($antrian->status !== 'skipped') {
        return $this->responseAjax(false, 'Antrean ini tidak berada di daftar menunggu.');
    }

    $antrian->update([
        'loket' => $loket,
        'call_token' => (string) Str::uuid(),
    ]);

    return $this->responseAjax(
        true,
        'Memanggil nomor ' . $antrian->nomor_antrian
    );
}

    public function selesaiSkipped($loket, Antrian $antrian)
    {
        if ($antrian->status !== 'skipped') {
            return $this->responseAjax(false, 'Antrean ini tidak berada di daftar menunggu.');
        }

       $antrian->update([
    'status' => 'done',
    'loket' => $loket,
    'call_token' => null,
]);

        return $this->responseAjax(
            true,
            'Antrean ' . $antrian->nomor_antrian . ' telah selesai.'
        );
    }
}