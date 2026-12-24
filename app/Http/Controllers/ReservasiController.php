<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\TipeKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    public function create(TipeKamar $tipe)
    {
        return view('reservasi', compact('tipe'));
    }

    public function store(Request $request, TipeKamar $tipe)
    {
        $data = $request->validate([
            'nama_tamu' => 'required|string|max:100',
            'email' => 'required|email',
            'no_hp' => 'required|string|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'metode' => 'required|in:transfer,tunai',
        ]);

        $reservasi = DB::transaction(function () use ($data, $tipe) {
            $tipe->kamar()->lockForUpdate()->get();

            $kamar = $tipe->kamar()
                ->where('status', 'tersedia')
                ->whereDoesntHave('reservasi', function ($q) use ($data) {
                    $q->where('status', '!=', 'batal')
                        ->where('check_in', '<', $data['check_out'])
                        ->where('check_out', '>', $data['check_in']);
                })
                ->first();

            if (! $kamar) {
                return null;
            }

            $malam = (int) Carbon::parse($data['check_in'])->diffInDays($data['check_out']);

            $reservasi = Reservasi::create([
                ...collect($data)->except('metode')->all(),
                'kode_booking' => 'ABD-' . Str::upper(Str::random(8)),
                'kamar_id' => $kamar->id,
                'total_harga' => $malam * $tipe->harga,
            ]);

            $reservasi->pembayaran()->create([
                'jumlah' => $reservasi->total_harga,
                'metode' => $data['metode'],
            ]);

            return $reservasi;
        });

        if (! $reservasi) {
            return back()->withInput()->withErrors(['check_in' => 'Kamar penuh pada tanggal tersebut. Pilih tanggal lain.']);
        }

        return redirect()->route('reservasi.show', $reservasi);
    }

    public function show(Reservasi $reservasi)
    {
        return view('bukti', compact('reservasi'));
    }
}