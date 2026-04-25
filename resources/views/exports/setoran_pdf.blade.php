<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Setoran Hafalan</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            margin: 20px;
        }
        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 10px;
        }
        .date-info {
            text-align: center;
            font-size: 11px;
            color: #555;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px 4px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #777;
        }
        /* Landscape orientation */
        @page {
            size: landscape;
            margin: 1.5cm;
        }
        /* Optional: adjust column widths */
        .table-responsive {
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <h1>Setoran Hafalan</h1>
    <div class="date-info">Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}</div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 3%;">No</th>
                    <th style="width: 12%;">Santri</th>
                    <th style="width: 10%;">Pengurus</th>
                    <th style="width: 4%;">Juz</th>
                    <th style="width: 12%;">Surat</th>
                    <th style="width: 6%;">Ayat Mulai</th>
                    <th style="width: 6%;">Ayat Selesai</th>
                    <th style="width: 8%;">Tanggal Setoran</th>
                    <th style="width: 7%;">Kelancaran</th>
                    <th style="width: 7%;">Tajwid</th>
                    <th style="width: 7%;">Ketepatan</th>
                    <th style="width: 18%;">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $item)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $item->santri?->nama ?? '-' }}</td>
                    <td>{{ $item->pengurus?->nama ?? '-' }}</td>
                    <td style="text-align: center;">{{ $item->juz }}</td>
                    <td>{{ $item->surat }}</td>
                    <td style="text-align: center;">{{ $item->ayat_mulai }}</td>
                    <td style="text-align: center;">{{ $item->ayat_selesai }}</td>
                    <td style="text-align: center;">{{ \Carbon\Carbon::parse($item->tanggal_setoran)->format('d-m-Y') }}</td>
                    <td style="text-align: center;">{{ $item->evaluasi?->kelancaran ?? '-' }}</td>
                    <td style="text-align: center;">{{ $item->evaluasi?->tajwid ?? '-' }}</td>
                    <td style="text-align: center;">{{ $item->evaluasi?->ketepatan ?? '-' }}</td>
                    <td>{{ $item->evaluasi?->catatan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Laporan ini dihasilkan secara otomatis oleh sistem.</p>
    </div>
</body>
</html>