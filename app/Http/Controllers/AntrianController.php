<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Support\Facades\DB;

class AntrianController extends Controller
{
    public function index()
    {
        return view('antrian.index');
    }

    public function store()
    {
        $antrian = DB::transaction(function () {
        // $hariIni = '2026-07-10';
            $hariIni = now()->toDateString();

            $nomorTerakhir = Antrian::where('tanggal', $hariIni)
                ->lockForUpdate()
                ->max('nomor_urut');

            $nomorUrut = ($nomorTerakhir ?? 0) + 1;

            return Antrian::create([
                'tanggal' => $hariIni,
                'nomor_urut' => $nomorUrut,
                'nomor_antrian' => 'A' . str_pad($nomorUrut, 3, '0', STR_PAD_LEFT),
                'status' => 'waiting',
            ]);
        });

        return redirect()->route('antrian.tiket', $antrian->id);
    }

    public function tiket(Antrian $antrian)
    {
        return view('antrian.tiket', compact('antrian'));
    }
}
