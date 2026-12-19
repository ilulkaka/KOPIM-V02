<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Jalan {{ $datas[0]->no_dokumen }}</title>
    <style>
        @page {
            margin: 1.4cm 1.6cm 1.8cm 1.6cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11.5px;
            line-height: 1.45;
            color: #111827;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            border-bottom: 2px solid #0f766e;
        }

        .header-table td {
            vertical-align: middle;
            padding-bottom: 8px;
        }

        .logo {
            height: 62px;
        }

        .doc-title {
            font-size: 17px;
            font-weight: bold;
            text-align: center;
            text-decoration: underline;
            letter-spacing: 1px;
            margin: 12px 0 14px;
            color: #0f172a;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .meta-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 26px;
        }

        .item-table th,
        .item-table td {
            border: 1px solid #334155;
            padding: 5px 6px;
        }

        .item-table th {
            background-color: #f1f5f9;
            font-weight: bold;
            text-align: center;
            font-size: 11px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
        }

        .sign-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .sign-space {
            height: 68px;
        }
    </style>
</head>

<body>
    @php
        $logoPath = public_path('vendor/adminlte/dist/img/logo.png');
        $hasLogo = file_exists($logoPath);
    @endphp

    <table class="header-table">
        <tr>
            @if ($hasLogo)
                <td style="width: 72px;">
                    <img class="logo" src="data:image/png;base64,{{ base64_encode(file_get_contents($logoPath)) }}" alt="Logo KOPIM">
                </td>
            @endif
            <td>
                <strong style="font-size: 14px; color: #0f766e;">Koperasi Konsumen Insan Mandiri Jaya</strong><br>
                Jl. Rembang Industri II No.24 Pier, Rembang Pasuruan<br>
                Telp: 0857-3330-6147
            </td>
        </tr>
    </table>

    <div class="doc-title">SURAT JALAN</div>

    <table class="meta-table">
        <tr>
            <td colspan="3"><strong>Kepada Yth,</strong></td>
            <td style="width: 16%;"><strong>Nomor</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 22%;" class="text-right">{{ $datas[0]->no_dokumen }}</td>
        </tr>
        <tr>
            <td style="width: 10%;"><strong>Nama</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 48%;">PT. NPR Manufacturing Indonesia</td>
            <td><strong>Tanggal Kirim</strong></td>
            <td>:</td>
            <td class="text-right">{{ date('d M Y', strtotime($datas[0]->tgl_kirim)) }}</td>
        </tr>
        <tr>
            <td><strong>Alamat</strong></td>
            <td>:</td>
            <td>Jl. Rembang Industri II No. 24 Pier Pasuruan</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td><strong>No. Telp</strong></td>
            <td>:</td>
            <td>(0343) 740215</td>
            <td colspan="3"></td>
        </tr>
    </table>

    <table class="item-table">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th>Nama Barang</th>
                <th style="width: 18%;">No. PO</th>
                <th style="width: 10%;">Jumlah</th>
                <th style="width: 10%;">Unit</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($datas as $d)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $d->nama }} {{ $d->spesifikasi }}</td>
                    <td class="text-center">{{ $d->nomor_po }}</td>
                    <td class="text-center">{{ $d->qty_out }}</td>
                    <td class="text-center">{{ $d->satuan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="sign-table">
        <tr>
            <td>
                &nbsp;<br>
                Penerima,
                <div class="sign-space"></div>
                ( .............................. )
            </td>
            <td>
                Bangil, {{ date('d M Y', strtotime($datas[0]->tgl_kirim)) }}<br>
                Pengirim,
                <div class="sign-space"></div>
                <strong>Elis Fitriyani</strong>
            </td>
        </tr>
    </table>
</body>

</html>
