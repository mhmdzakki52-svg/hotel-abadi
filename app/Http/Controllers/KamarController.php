<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamar = Kamar::with('tipeKamar')->orderBy('nomor')->get();
        $tipeKamar = TipeKamar::orderBy('harga')->get();

        return view('kamar', compact('kamar', 'tipeKamar'));
    }

    public function store(Request $request)
    {
        Kamar::create($this->validasi($request));

        return back()->with('pesan', 'Kamar ditambahkan.');
    }

    public function update(Request $request, Kamar $kamar)
    {
        $kamar->update($this->validasi($request, $kamar));

        return back()->with('pesan', 'Kamar diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        // Kamar yang punya riwayat reservasi tidak boleh dihapus
        if ($kamar->reservasi()->exists()) {
            return back()->with('pesan', 'Kamar ' . $kamar->nomor . ' punya riwayat reservasi, jadi tidak bisa dihapus.');
        }

        $kamar->delete();

        return back()->with('pesan', 'Kamar dihapus.');
    }

    private function validasi(Request $request, ?Kamar $kamar = null): array
    {
        return $request->validate([
            'nomor' => 'required|string|max:10|unique:kamar,nomor,' . ($kamar?->id ?? 'NULL'),
            'tipe_kamar_id' => 'required|exists:tipe_kamar,id',
            'status' => 'required|in:tersedia,perbaikan',
        ]);
    }
}