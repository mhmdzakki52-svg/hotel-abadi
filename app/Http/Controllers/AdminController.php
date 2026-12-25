<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with(['kamar.tipeKamar', 'pembayaran'])->latest()->get();

        return view('admin', compact('reservasi'));
    }

    public function update(Request $request, Reservasi $reservasi)
    {
        $aksi = $request->validate([
            'aksi' => 'required|in:konfirmasi,lunas,selesai,batal',
        ])['aksi'];

        // Pesanan yang sudah batal atau selesai tidak bisa diubah lagi
        abort_if(in_array($reservasi->status, ['batal', 'selesai']), 403);

        if ($aksi === 'lunas') {
            $reservasi->pembayaran->update(['status' => 'lunas', 'dibayar_pada' => now()]);
        } else {
            $status = ['konfirmasi' => 'dikonfirmasi', 'selesai' => 'selesai', 'batal' => 'batal'];
            $reservasi->update(['status' => $status[$aksi]]);
        }

        return back()->with('pesan', 'Reservasi ' . $reservasi->kode_booking . ' diperbarui.');
    }

    public function destroy(Reservasi $reservasi)
    {
        // Hanya tamu yang sudah check-out yang boleh dihapus
        abort_if($reservasi->status !== 'selesai', 403);

        $reservasi->delete();

        return back()->with('pesan', 'Data reservasi dihapus.');
    }
}