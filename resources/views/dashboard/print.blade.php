<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Rekap pengaduan · E-Report</title>
        <style>
            body { color: #17233c; font: 14px Arial, sans-serif; margin: 32px; }
            h1 { margin-bottom: 4px; }
            p { color: #5e6b80; margin-top: 0; }
            table { border-collapse: collapse; margin-top: 24px; width: 100%; }
            th, td { border: 1px solid #dfe5ec; padding: 10px; text-align: left; vertical-align: top; }
            th { background: #f0f4f8; }
            @media print { .print-button { display: none; } body { margin: 0; } }
        </style>
    </head>
    <body>
        <button class="print-button" type="button" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        <h1>Rekap pengaduan E-Report</h1>
        <p>Dicetak {{ now()->format('d-m-Y H:i') }} · {{ $laporans->count() }} laporan</p>
        <table>
            <thead>
                <tr><th>Nomor tiket</th><th>Judul</th><th>Kategori</th><th>Instansi</th><th>Status</th><th>Lokasi</th></tr>
            </thead>
            <tbody>
                @foreach ($laporans as $laporan)
                    <tr>
                        <td>{{ $laporan->ticket_number }}</td>
                        <td>{{ $laporan->judul }}</td>
                        <td>{{ $laporan->kategori?->nama ?? 'Umum' }}</td>
                        <td>{{ $laporan->instansi?->nama ?? 'Belum ditugaskan' }}</td>
                        <td>{{ \App\Models\Laporan::STATUSES[$laporan->status] ?? $laporan->status }}</td>
                        <td>{{ $laporan->lokasi }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <script>window.addEventListener('load', () => window.print());</script>
    </body>
</html>
