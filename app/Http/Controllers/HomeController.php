<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\TipeKamar;

class HomeController extends Controller
{
    public function index()
    {
        $tipeKamar = TipeKamar::withCount('kamar')->orderBy('harga')->get();

        // Tanggal hari ini menurut WIB
        $hariIni = now('Asia/Jakarta')->toDateString();

        $daftarKamar = Kamar::with('tipeKamar')
            ->withExists(['reservasi as terisi' => function ($q) use ($hariIni) {
                $q->whereIn('status', ['menunggu', 'dikonfirmasi'])
                    ->whereDate('check_in', '<=', $hariIni)
                    ->whereDate('check_out', '>', $hariIni);
            }])
            ->orderBy('nomor')
            ->get();

        return view('beranda', compact('tipeKamar', 'daftarKamar'));
    }
}