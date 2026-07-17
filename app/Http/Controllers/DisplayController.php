<?php

namespace App\Http\Controllers;

use App\Models\Antrian;

class DisplayController extends Controller
{
    private function bersihkanAntrianLama()
    {
        Antrian::whereDate('tanggal', '<', now()->toDateString())->delete();
    }

    private function antrianDipanggil($loket, $hariIni)
    {
        return Antrian::whereDate('tanggal', $hariIni)
            ->where('loket', $loket)
            ->whereIn('status', ['calling', 'skipped'])
            ->whereNotNull('call_token')
            ->orderBy('updated_at', 'desc')
            ->first();
    }

    private function antrianBerikutnya($hariIni)
    {
        return Antrian::whereDate('tanggal', $hariIni)
            ->where('status', 'waiting')
            ->orderBy('nomor_urut', 'asc')
            ->first();
    }

    public function index()
    {
        return view('display.index');
    }

    public function data()
    {
        $this->bersihkanAntrianLama();

        $hariIni = now()->toDateString();

        $loket1Dipanggil = $this->antrianDipanggil(1, $hariIni);
        $loket2Dipanggil = $this->antrianDipanggil(2, $hariIni);

        $antrianBerikutnya = $this->antrianBerikutnya($hariIni);

        $panggilanTerbaru = Antrian::whereDate('tanggal', $hariIni)
            ->whereIn('status', ['calling', 'skipped'])
            ->whereNotNull('call_token')
            ->whereNotNull('loket')
            ->orderBy('updated_at', 'desc')
            ->first();

        $sisaAntrian = Antrian::whereDate('tanggal', $hariIni)
            ->where('status', 'waiting')
            ->count();

        return response()->json([
            'panggilanTerbaru' => $panggilanTerbaru ? [
                'id' => $panggilanTerbaru->id,
                'nomor_antrian' => $panggilanTerbaru->nomor_antrian,
                'loket' => $panggilanTerbaru->loket,
                'status' => $panggilanTerbaru->status,
                'call_token' => $panggilanTerbaru->call_token,
            ] : null,

            'loket1' => [
                'dipanggil' => $loket1Dipanggil ? [
                    'nomor_antrian' => $loket1Dipanggil->nomor_antrian,
                    'status' => $loket1Dipanggil->status,
                ] : null,
            ],

            'loket2' => [
                'dipanggil' => $loket2Dipanggil ? [
                    'nomor_antrian' => $loket2Dipanggil->nomor_antrian,
                    'status' => $loket2Dipanggil->status,
                ] : null,
            ],

            'antrianBerikutnya' => $antrianBerikutnya ? [
                'nomor_antrian' => $antrianBerikutnya->nomor_antrian,
            ] : null,

            'sisaAntrian' => $sisaAntrian,
        ]);
    }
}