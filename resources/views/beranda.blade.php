<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Karla:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --hijau:#123c35; --emas:#c2a14d; --dasar:#f6f8f6; --sage:#dce6e1; --tinta:#1e2a27; }
        * { box-sizing:border-box; margin:0; padding:0; }
        html { scroll-behavior:smooth; }
        body { font-family:Karla,sans-serif; background:var(--dasar); color:var(--tinta); line-height:1.6; }
        h1, h2, h3, .logo { font-family:Marcellus,serif; font-weight:400; line-height:1.2; }
        .wadah { width:min(1080px, 90%); margin:auto; }
        .atas { background:var(--hijau); color:#fff; }
        nav { display:flex; justify-content:space-between; align-items:center; padding:24px 0; }
        nav a { color:#fff; text-decoration:none; }
        .logo { font-size:1.6rem; }
        .hero { display:grid; grid-template-columns:1.3fr 1fr; gap:48px; align-items:end; padding-top:48px; }
        .hero h1 { font-size:clamp(2.4rem, 6vw, 4.2rem); margin-bottom:20px; }
        .hero p { color:var(--sage); max-width:42ch; margin-bottom:32px; }
        .teks { padding-bottom:72px; }
        .tombol { display:inline-block; background:var(--emas); color:var(--hijau); padding:14px 30px; text-decoration:none; font-weight:700; }
        .jendela { height:380px; border:2px solid var(--emas); border-bottom:0; border-radius:999px 999px 0 0; padding:14px 14px 0; }
        .jendela div { height:100%; border-radius:999px 999px 0 0; background:linear-gradient(#f3dca0, #c2a14d 55%, #2c6155 55%, #123c35); }
        section { padding:80px 0; }
        h2 { font-size:2.2rem; margin-bottom:40px; color:var(--hijau); }
        .daftar { display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:32px; }
        .foto { height:280px; border-radius:999px 999px 0 0; background:var(--sage) center/cover; }
        .info { padding-top:18px; }
        h3 { font-size:1.6rem; color:var(--hijau); }
        .harga { margin-top:12px; padding-top:12px; border-top:1px solid var(--emas); font-weight:700; }
        footer { background:var(--hijau); color:var(--sage); text-align:center; padding:28px; }
        @media (max-width:720px) { .hero { grid-template-columns:1fr; } .teks { padding-bottom:0; } .jendela { height:260px; } }
    </style>
</head>
<body>
    <div class="atas">
        <nav class="wadah">
            <span class="logo">{{ config('app.name') }}</span>
            <a href="#kamar">Kamar</a>
        </nav>
        <header class="wadah hero">
            <div class="teks">
                <h1>Istirahat tenang, serasa di rumah</h1>
                <p>Kamar bersih dan nyaman untuk perjalanan sendiri maupun bersama keluarga.</p>
                <a href="#kamar" class="tombol">Lihat kamar</a>
            </div>
            <div class="jendela"><div></div></div>
        </header>
    </div>

    <section class="wadah" id="kamar">
        <h2>Pilihan kamar</h2>
        <div class="daftar">
            @foreach ($tipeKamar as $tipe)
                <article>
                    <div class="foto" style="background-image:url('{{ asset('images/'.strtolower($tipe->nama).'.jpg') }}')"></div>
                    <div class="info">
                        <h3>{{ $tipe->nama }}</h3>
                        <p>{{ $tipe->deskripsi }}</p>
                        <p>Untuk {{ $tipe->kapasitas }} orang, tersedia {{ $tipe->kamar_count }} kamar</p>
                        <p class="harga">Rp {{ number_format($tipe->harga, 0, ',', '.') }} per malam</p>
                        <a href="{{ route('reservasi.create', $tipe) }}" class="tombol">Pesan</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
<section class="wadah">
    <h2>Sarapan pagi</h2>
    <p>Setiap pemesanan kamar sudah termasuk sarapan pagi dari Hotel Abadi.</p>

    <h2 style="margin-top:56px">Status kamar hari ini</h2>
    <div style="display:flex; flex-wrap:wrap; gap:12px">
        @foreach ($daftarKamar as $k)
            @php
                $status = $k->status === 'perbaikan' ? 'Perbaikan' : ($k->terisi ? 'Terisi' : 'Kosong');
                $warna = ['Kosong' => '#1f6b4a', 'Terisi' => '#a32020', 'Perbaikan' => '#7a7a7a'][$status];
            @endphp
            <div style="border-top:5px solid {{ $warna }}; background:#fff; padding:12px 20px; min-width:130px">
                <strong>Kamar {{ $k->nomor }}</strong><br>
                {{ $k->tipeKamar->nama }}<br>
                <span style="color:{{ $warna }}; font-weight:700">{{ $status }}</span>
            </div>
        @endforeach
    </div>
</section>
    <footer>{{ config('app.name') }}</footer>
</body>
</html>
