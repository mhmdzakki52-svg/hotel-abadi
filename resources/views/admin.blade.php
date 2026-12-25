<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
    <style>
        main { max-width: 1100px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border-bottom: 1px solid #dce6e1; padding: 8px; text-align: left; }
        td button, .keluar button { width: auto; margin: 2px; padding: 6px 10px; }
    </style>
</head>
<body>
<main>
    <h1>Data Reservasi</h1>
    <p><a href="{{ route('kamar.index') }}">Kelola kamar</a></p>

    @if (session('pesan'))
        <p><strong>{{ session('pesan') }}</strong></p>
    @endif

    <table>
        <tr>
            <th>Kode</th><th>Tamu</th><th>Kamar</th><th>Tanggal</th>
            <th>Total</th><th>Status</th><th>Bayar</th><th>Aksi</th>
        </tr>
        @forelse ($reservasi as $r)
            <tr>
                <td>{{ $r->kode_booking }}</td>
                <td>{{ $r->nama_tamu }}<br>{{ $r->no_hp }}</td>
                <td>{{ $r->kamar->tipeKamar->nama }} {{ $r->kamar->nomor }}</td>
                <td>{{ $r->check_in->format('d/m/Y') }} - {{ $r->check_out->format('d/m/Y') }}</td>
                <td>Rp {{ number_format($r->total_harga, 0, ',', '.') }}</td>
                <td>{{ $r->status }}</td>
                <td>{{ $r->pembayaran->metode }}, {{ str_replace('_', ' ', $r->pembayaran->status) }}</td>
                <td>
                    @if (! in_array($r->status, ['batal', 'selesai']))
                        <form method="POST" action="{{ route('admin.update', $r) }}">
                            @csrf
                            @method('PATCH')
                            @if ($r->status === 'menunggu')
                                <button name="aksi" value="konfirmasi">Konfirmasi</button>
                            @endif
                            @if ($r->pembayaran->status === 'belum_lunas')
                                <button name="aksi" value="lunas">Lunas</button>
                            @endif
                            @if ($r->status === 'dikonfirmasi')
                                <button name="aksi" value="selesai">Selesai</button>
                            @endif
                            <button name="aksi" value="batal">Batal</button>
                        </form>
                    @endif
                                        @if ($r->status === 'selesai')
                        <form method="POST" action="{{ route('admin.destroy', $r) }}" onsubmit="return confirm('Hapus data tamu ini beserta pembayarannya?')">
                            @csrf
                            @method('DELETE')
                            <button style="background:#a32020">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8">Belum ada reservasi.</td></tr>
        @endforelse
    </table>

    <form class="keluar" method="POST" action="{{ route('logout') }}">
        @csrf
        <button>Keluar</button>
    </form>
</main>
</body>
</html>