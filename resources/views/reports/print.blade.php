<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Celoteh ({{ $startDate }} - {{ $endDate }})</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; padding: 24px; }
        h1 { margin: 0 0 4px 0; font-size: 18px; }
        h2 { margin: 22px 0 8px 0; font-size: 14px; color: #14281D; }
        p { margin: 0 0 14px 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 7px 8px; text-align: left; vertical-align: top; }
        th { background: #f3f4f6; font-size: 11px; text-transform: uppercase; }
        .badge { display: inline-block; padding: 1px 6px; border-radius: 4px; font-size: 10px; font-weight: bold; }
        .badge-minuman { background: #e8f3ec; color: #16794F; }
        .badge-makanan { background: #fef3c7; color: #92400e; }
        .summary-grid { display: flex; gap: 12px; margin-bottom: 16px; }
        .summary-box { flex: 1; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; background: #fafafa; }
        .summary-box small { display: block; color: #666; font-size: 10px; text-transform: uppercase; margin-bottom: 4px; }
        .summary-box strong { font-size: 14px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <button class="no-print" onclick="window.print()" style="margin-bottom:16px; padding:6px 12px;">Cetak / Simpan PDF</button>
    <h1>Laporan Penjualan - Celoteh</h1>
    <p>Periode: {{ $startDate }} s/d {{ $endDate }} ({{ $orders->count() }} transaksi selesai) &middot; Dicetak: {{ now()->format('d/m/Y H:i') }}</p>

    <div class="summary-grid">
        <div class="summary-box">
            <small>Total Pendapatan</small>
            <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-box">
            <small>Penjualan Minuman</small>
            <strong>{{ $categorySummary['Minuman']['qty'] }} Cup</strong>
            <div style="font-size:11px; color:#555; margin-top:2px;">Rp {{ number_format($categorySummary['Minuman']['revenue'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-box">
            <small>Penjualan Makanan</small>
            <strong>{{ $categorySummary['Makanan']['qty'] }} Porsi</strong>
            <div style="font-size:11px; color:#555; margin-top:2px;">Rp {{ number_format($categorySummary['Makanan']['revenue'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-box">
            <small>Ukuran Cup Minuman</small>
            <strong>Regular: {{ $cupsBySize['Regular'] }} · Jumbo: {{ $cupsBySize['Jumbo'] }}</strong>
            <div style="font-size:11px; color:#555; margin-top:2px;">Total Item Terjual: {{ $totalCups }}</div>
        </div>
    </div>

    <h2>Rekap Penjualan Makanan &amp; Minuman per Menu</h2>
    <table>
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>Nama Menu</th>
                <th style="width:100px;">Kategori</th>
                <th style="width:110px;">Jumlah Terjual</th>
                <th style="width:130px;">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bestSellers as $idx => $menu)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $menu['name'] }}</td>
                    <td>
                        <span class="badge {{ $menu['category'] === 'Makanan' ? 'badge-makanan' : 'badge-minuman' }}">
                            {{ $menu['category'] }}
                        </span>
                    </td>
                    <td>{{ $menu['total_qty'] }} {{ $menu['category'] === 'Makanan' ? 'porsi' : 'cup' }}</td>
                    <td>Rp {{ number_format($menu['total_revenue'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; color:#777;">Belum ada penjualan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Rincian Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kode Invoice</th>
                <th>Kasir</th>
                <th>Pembayaran</th>
                <th>Item Terjual (Makanan &amp; Minuman)</th>
                <th>Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->invoice_code }}</td>
                    <td>{{ $order->user->name ?? '-' }}</td>
                    <td>{{ strtoupper($order->payment_method ?? 'tunai') }}</td>
                    <td>
                        @foreach($order->items as $i)
                            @php $catName = $i->menu->category->name ?? 'Minuman'; @endphp
                            <div>
                                {{ $i->quantity }}x {{ $i->menu->name ?? '-' }}
                                <span class="badge {{ $catName === 'Makanan' ? 'badge-makanan' : 'badge-minuman' }}">{{ $catName }}</span>
                                @if($catName === 'Minuman' && $i->cup_size)
                                    <span style="color:#555;">({{ $i->cup_size }})</span>
                                @endif
                            </div>
                        @endforeach
                    </td>
                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
