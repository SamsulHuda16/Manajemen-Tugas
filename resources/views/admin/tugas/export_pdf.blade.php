<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #444;
        }
        th {
            background-color: #f2f2f2;
            padding: 8px;
            text-align: center;
            font-weight: bold;
        }
        td {
            padding: 6px 8px;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            color: #fff;
        }
        .bg-success { background-color: #28a745; }
        .bg-info { background-color: #17a2b8; }
        .bg-warning { background-color: #ffc107; color: #000; }
        .bg-danger { background-color: #dc3545; }
        .bg-secondary { background-color: #6c757d; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>LAPORAN REKAPITULASI PENUGASAN KARYAWAN</h2>
        <p>Sistem Informasi Manajemen Tugas (M-TUGAS)</p>
        <p style="font-size: 10px; color: #777;">Dicetak Pada: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Judul Tugas</th>
                <th>Penanggung Jawab</th>
                <th>Prioritas</th>
                <th>Deadline</th>
                <th>Status Pengerjaan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tugas as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->judul }}</strong></td>
                    <td>{{ $item->user->nama ?? '-' }}</td>
                    <td class="text-center">{{ $item->prioritas }}</td>
                    <td class="text-center">{{ $item->deadline ? $item->deadline->format('d-m-Y H:i') : '-' }}</td>
                    <td class="text-center">
                        @if($item->status == 'Selesai')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($item->status == 'Sedang Dikerjakan')
                            <span class="badge bg-info">Sedang Dikerjakan</span>
                        @elseif($item->status == 'Revisi')
                            <span class="badge bg-warning">Revisi</span>
                        @else
                            <span class="badge bg-secondary">Belum Dikerjakan</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data penugasan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak Oleh: {{ auth()->user()->nama }} ({{ auth()->user()->jabatan }})</p>
    </div>

</body>
</html>
