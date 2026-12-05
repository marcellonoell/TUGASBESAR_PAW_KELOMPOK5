<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Celoteh ({{ $startDate }} - {{ $endDate }})</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; padding: 24px; }
        h1 { margin: 0 0 4px 0; font-size: 18px; }
        p { margin: 0 0 16px 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
        .summary { margin-top: 16px; font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <button class="no-print" onclick="window.print()" style="margin-bottom:16px; padding:6px 12px;">Cetak / Simpan PDF</button>
    <h1>Laporan Penjualan - Celoteh</h1>
    <p>Periode: {{ $startDate }} s/d {{ $endDate }}</p>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kode Invoice</th>
                <th>Kasir</th>
                <th>Item Terjual</th>
                <th>Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->invoice_code }}</td>
                    <td>{{ $order->user->name ?? '-' }}</td>
                    <td>{{ $order->items->map(fn ($i) => $i->quantity . 'x ' . ($i->menu->name ?? '-') . ' (' . ($i->cup_size ?? 'Reguler') . ')')->implode(', ') }}</td>
                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="summary">
        Total Cup Terjual: {{ $totalCups }} Cup (Large: {{ $cupsBySize['Large'] }}, Reguler: {{ $cupsBySize['Reguler'] }}, Small: {{ $cupsBySize['Small'] }}) | Total Pendapatan: Rp {{ number_format($totalRevenue, 0, ',', '.') }}
    </div>
</body>
</html>
