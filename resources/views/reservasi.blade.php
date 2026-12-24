 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesan {{ $tipe->nama }}</title>
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
</head>
<body>
<main>
    <h1>Pesan kamar {{ $tipe->nama }}</h1>
    <p>Rp {{ number_format($tipe->harga, 0, ',', '.') }} per malam</p>

    @foreach ($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach

    <form method="POST" action="{{ route('reservasi.store', $tipe) }}">
        @csrf
        <label>Nama lengkap <input name="nama_tamu" value="{{ old('nama_tamu') }}" required></label>
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>No. HP <input name="no_hp" value="{{ old('no_hp') }}" required></label>
        <label>Check-in <input type="date" name="check_in" value="{{ old('check_in') }}" required></label>
        <label>Check-out <input type="date" name="check_out" value="{{ old('check_out') }}" required></label>
        <label>Pembayaran
            <select name="metode">
                <option value="transfer">Transfer</option>
                <option value="tunai">Tunai</option>
            </select>
        </label>
        <button>Pesan kamar</button>
    </form>
    <p><a href="{{ route('beranda') }}">Kembali ke beranda</a></p>
</main>
</body>
</html>