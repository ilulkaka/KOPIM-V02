<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $datas[0]->no_dokumen }}</title>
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
            padding-bottom: 8px;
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
            margin-bottom: 14px;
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

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .summary-table td {
            padding: 3px 4px;
            vertical-align: top;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .sign-box {
            width: 100%;
            margin-top: 24px;
            border-top: 1px solid #cbd5e1;
            padding-top: 16px;
        }

        .sign-inner {
            float: right;
            width: 200px;
            text-align: center;
        }

        .sign-space {
            height: 65px;
        }
    </style>
</head>

<body>
    @php
        $logoPath = public_path('vendor/adminlte/dist/img/logo.png');
        $hasLogo = file_exists($logoPath);
        $subtotal = 0;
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

    <div class="doc-title">INVOICE</div>

    <table class="meta-table">
        <tr>
            <td style="width: 60%;"><strong>BILL TO:</strong></td>
            <td style="width: 16%;"><strong>Nomor</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 22%;" class="text-right">{{ $datas[0]->no_dokumen }}</td>
        </tr>
        <tr>
            <td>PT. NPR Manufacturing Indonesia</td>
            <td><strong>Tanggal Kirim</strong></td>
            <td>:</td>
            <td class="text-right">{{ date('d M Y', strtotime($datas[0]->tgl_kirim)) }}</td>
        </tr>
        <tr>
            <td>Jl. Rembang Industri II No. 24 Pier Pasuruan</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td>(0343) 740215</td>
            <td colspan="3"></td>
        </tr>
    </table>

    <table class="item-table">
        <thead>
            <tr>
                <th style="width: 16%;">No. PO</th>
                <th>Description</th>
                <th style="width: 7%;">Qty</th>
                <th style="width: 8%;">Unit</th>
                <th style="width: 13%;">Price</th>
                <th style="width: 15%;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($datas as $d)
                @php $subtotal += $d->total; @endphp
                <tr>
                    <td class="text-center">{{ $d->nomor_po }}</td>
                    <td>{{ $d->nama }} {{ $d->spesifikasi }}</td>
                    <td class="text-center">{{ $d->qty_out }}</td>
                    <td class="text-center">{{ $d->satuan }}</td>
                    <td class="text-right">{{ number_format($d->harga, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($d->total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary-table">
        <tr>
            <td style="width: 58%;" colspan="3"><strong>Bank Transfer:</strong></td>
            <td style="width: 17%;" class="text-right"><strong>SUBTOTAL</strong></td>
            <td style="width: 3%;" class="text-center">:</td>
            <td style="width: 22%;" class="text-right">{{ number_format($subtotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="width: 17%;"><strong>Bank Account</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 39%;">DANAMON</td>
            <td class="text-right"><strong>TAX</strong></td>
            <td class="text-center">:</td>
            <td class="text-right">0</td>
        </tr>
        <tr>
            <td><strong>Account No</strong></td>
            <td>:</td>
            <td>003648864001</td>
            <td class="text-right"><strong>OTHER</strong></td>
            <td class="text-center">:</td>
            <td class="text-right" style="border-bottom: 1px solid #334155;">0</td>
        </tr>
        <tr>
            <td><strong>Account Name</strong></td>
            <td>:</td>
            <td>Koperasi Konsumen Insan Mandiri Jaya</td>
            <td class="text-right"><strong>TOTAL</strong></td>
            <td class="text-center">:</td>
            <td class="text-right"><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <div class="sign-box">
        <div class="sign-inner">
            Bangil, {{ date('d M Y', strtotime($datas[0]->tgl_kirim)) }}<br>
            Hormat Kami,
            <div class="sign-space"></div>
            <strong>Elis Fitriyani</strong>
        </div>
    </div>
</body>

</html>
