<!DOCTYPE html>
<html>

    <head>
        <title>Rekap Pendapatan Bulanan</title>
        <style>
            body {font-family: DejaVu Sans, sans-serif;}
            table {width: 100%; border-collapse: collapse;}
            th,td {border: 1px solid #000; padding: 8px;}
        </style>
    </head>

    <body>
        <h1>Rekap Pendapatan Bulanan</h1>
        <p>Bulan: {{ $bulan }}</p>
        <p>Tahun: {{ $tahun }}</p>

        <table>
            <thead>
                <tr>
                    <th>Penyewa</th>
                    <th>Jumlah Tagihan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bills as $bill)
                    <tr>
                        <td>{{ $bill->penyewa->nama ?? 'Tidak diketahui' }}</td>
                        <td>{{ number_format($bill->amount_due + $bill->denda + $bill->listrik + $bill->air, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p><strong>Total Pendapatan:</strong> {{ number_format($total, 0, ',', '.') }}</p>
    </body>
</html>

