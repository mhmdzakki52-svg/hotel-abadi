<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti reservasi</title>
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
</head>
<body>
<main>
    <h1>Reservasi diterima</h1>
    <p>Kode booking: <strong>{{ $reservasi->kode_booking }}</strong></p>
    <p>Nama: {{ $reservasi->nama_tamu }}</p>
    <p>Kamar: {{ $reservasi->kamar->tipeKamar->nama }}, nomor {{ $reservasi->kamar->nomor }}</p>
    <p>Menginap: {{ $reservasi->check_in->format('d/m/Y') }} sampai {{ $reservasi->check_out->format('d/m/Y') }}</p>
    <p>Total: Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</p>
    <p>Status: {{ $reservasi->status }}</p>
        <p>Sarapan pagi: termasuk</p>
    <p><a href="{{ route('beranda') }}">Kembali ke beranda</a></p>
</main>
</body>
</html>