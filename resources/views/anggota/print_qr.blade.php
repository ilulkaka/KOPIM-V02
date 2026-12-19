<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Anggota | KOPIM</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 16px;
            background: #f8fafc;
            color: #0f172a;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding: 12px 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .toolbar button {
            background: #0f766e;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
        }

        .grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .item {
            background: #ffffff;
            border: 1px solid #0f172a;
            border-radius: 6px;
            padding: 8px;
            width: 112px;
            text-align: center;
            page-break-inside: avoid;
        }

        .qr-code {
            margin-bottom: 5px;
            display: flex;
            justify-content: center;
        }

        .info .barcode {
            margin: 0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .info .nama {
            margin: 2px 0 0;
            font-size: 9px;
            color: #334155;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        @media print {
            body {
                background: #ffffff;
                margin: 8mm;
            }

            .toolbar {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="toolbar">
        <strong>Kartu QR Anggota KOPIM ({{ count($anggota) }} item)</strong>
        <button type="button" onclick="window.print()">Cetak Halaman</button>
    </div>

    <div class="grid">
        @foreach ($anggota as $index => $pq)
            <div class="item">
                <div class="qr-code">{!! $qrCodes[$index] !!}</div>
                <div class="info">
                    <p class="barcode">{{ $pq->no_barcode }}</p>
                    @if (!empty($pq->nama))
                        <p class="nama">{{ $pq->nama }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</body>

</html>
