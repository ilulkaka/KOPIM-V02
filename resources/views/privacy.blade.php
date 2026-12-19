<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi | KOPIM</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('vendor/adminlte/dist/img/logo.png') }}">
    <style>
        body {
            font-family: "Segoe UI", -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            margin: 0;
            padding: 2rem 1rem;
            line-height: 1.65;
        }

        .container {
            max-width: 760px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 1rem;
            padding: 2.25rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .header {
            display: flex;
            align-items: center;
            gap: 1rem;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .header img {
            width: 52px;
            height: 52px;
            object-fit: contain;
        }

        h1 {
            font-size: 1.4rem;
            margin: 0;
            color: #0f766e;
        }

        .subtitle {
            font-size: 0.85rem;
            color: #64748b;
            margin: 0.15rem 0 0;
        }

        h2 {
            font-size: 1.05rem;
            color: #0f172a;
            margin-top: 1.5rem;
            margin-bottom: 0.4rem;
        }

        p, li {
            font-size: 0.94rem;
            color: #334155;
        }

        .back-link {
            display: inline-block;
            margin-top: 1.75rem;
            color: #0f766e;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('vendor/adminlte/dist/img/logo.png') }}" alt="Logo KOPIM">
            <div>
                <h1>Kebijakan Privasi</h1>
                <p class="subtitle">Koperasi Konsumen Insan Mandiri Jaya (KOPIM)</p>
            </div>
        </div>

        <p>
            Kebijakan privasi ini menjelaskan bagaimana aplikasi <strong>KOPIM</strong> mengelola dan melindungi
            data anggota serta transaksi internal koperasi.
        </p>

        <h2>1. Data yang Dikumpulkan</h2>
        <ul>
            <li>Identitas anggota koperasi (NIK, nama, nomor KTP, nomor telepon, alamat, nomor barcode, dan ID Telegram bila tersedia).</li>
            <li>Riwayat transaksi belanja anggota dan umum, serta data pemesanan B2B dan stok barang.</li>
            <li>Informasi akun pengguna internal untuk keperluan otentikasi dan otorisasi akses menu.</li>
        </ul>

        <h2>2. Penggunaan Data</h2>
        <p>
            Data digunakan semata-mata untuk operasional koperasi, pencatatan transaksi, pengiriman notifikasi
            transaksi kepada anggota yang bersangkutan, serta penyusunan laporan internal.
        </p>

        <h2>3. Keamanan &amp; Penyimpanan Data</h2>
        <p>
            Kami menerapkan pembatasan akses berbasis peran (Administrator, Pengurus, dan Kasir) serta autentikasi
            berbasis sesi dan token untuk menjaga kerahasiaan data.
        </p>

        <h2>4. Kontak</h2>
        <p>
            Jika terdapat pertanyaan terkait pengelolaan data pribadi, silakan hubungi pengurus
            Koperasi Konsumen Insan Mandiri Jaya di Jl. Rembang Industri II No.24 Pier, Rembang Pasuruan
            atau telepon <strong>0857-3330-6147</strong>.
        </p>

        <a href="{{ route('login') }}" class="back-link">&larr; Kembali ke halaman login</a>
    </div>
</body>

</html>
