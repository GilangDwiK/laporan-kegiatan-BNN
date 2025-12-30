<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kegiatan BNN</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; color: #0047AB; }
        .header p { margin: 2px 0; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>BADAN NARKOTIKA NASIONAL</h1>
        <p>LAPORAN HASIL KEGIATAN</p>
        <p>
            Periode: 
            {{ request('day') ? request('day') . ' ' : '' }}
            {{ request('month') ? DateTime::createFromFormat('!m', request('month'))->format('F') . ' ' : '' }}
            {{ request('year') ? request('year') : 'Semua Periode' }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 15%">Tanggal & Waktu</th>
                <th style="width: 15%">Kategori</th>
                <th style="width: 25%">Judul Kegiatan</th>
                <th style="width: 20%">Lokasi & Pelaksana</th>
                <th style="width: 10%">Peserta</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $index => $activity)
            <tr>
                <td style="text-align: center">{{ $index + 1 }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($activity->date)->format('d F Y') }}<br>
                    <small>{{ \Carbon\Carbon::parse($activity->time)->format('H:i') }} WIB</small>
                </td>
                <td>{{ $activity->category }}</td>
                <td>{{ $activity->title }}</td>
                <td>
                    <strong>Loc:</strong> {{ $activity->location }}<br>
                    <strong>Oleh:</strong> {{ $activity->executor }}
                </td>
                <td style="text-align: center">{{ $activity->participants_count }} Org</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px;">Tidak ada data kegiatan pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>