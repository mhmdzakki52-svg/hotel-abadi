<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Kamar</title>
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
    <style>
        main { max-width: 800px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #dce6e1; padding: 8px; text-align: left; }
        td button { width: auto; margin: 0; padding: 8px 12px; }
                td form { display: inline-block; margin-right: 6px; }
        form[onsubmit] button { background: #a32020; }
    </style>
</head>
<body>
<main>
    <h1>Kelola Kamar</h1>
    <p><a href="{{ route('admin.index') }}">Kembali ke data reservasi</a></p>

    @if (session('pesan'))
        <p><strong>{{ session('pesan') }}</strong></p>
    @endif
    @foreach ($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach

    <h3>Tambah kamar</h3>
    <form method="POST" action="{{ route('kamar.store') }}">
        @csrf
        <label>Nomor kamar <input name="nomor" required></label>
        <label>Tipe
            <select name="tipe_kamar_id">
                @foreach ($tipeKamar as $t)
                    <option value="{{ $t->id }}">{{ $t->nama }}</option>
                @endforeach
            </select>
        </label>
        <input type="hidden" name="status" value="tersedia">
        <button>Tambah kamar</button>
    </form>

    <h3>Daftar kamar</h3>
    <table>
        <tr><th>Nomor</th><th>Tipe</th><th>Status</th><th>Aksi</th></tr>
        @foreach ($kamar as $k)
            <tr>
                <td><input form="ubah-{{ $k->id }}" name="nomor" value="{{ $k->nomor }}" required></td>
                <td>
                    <select form="ubah-{{ $k->id }}" name="tipe_kamar_id">
                        @foreach ($tipeKamar as $t)
                            <option value="{{ $t->id }}" @selected($t->id == $k->tipe_kamar_id)>{{ $t->nama }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select form="ubah-{{ $k->id }}" name="status">
                        <option value="tersedia" @selected($k->status === 'tersedia')>Tersedia</option>
                        <option value="perbaikan" @selected($k->status === 'perbaikan')>Perbaikan</option>
                    </select>
                </td>
                <td>
                    <form id="ubah-{{ $k->id }}" method="POST" action="{{ route('kamar.update', $k) }}">
                        @csrf
                        @method('PUT')
                        <button>Simpan</button>
                    </form>
                    <form method="POST" action="{{ route('kamar.destroy', $k) }}" onsubmit="return confirm('Hapus kamar ini?')">
                        @csrf
                        @method('DELETE')
                        <button>Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</main>
</body>
</html>