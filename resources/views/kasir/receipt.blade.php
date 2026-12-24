<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $order->order_code }} - Batik Beber Pace</title>
    <style>
        body { font-family: 'Courier New', monospace; max-width: 320px; margin: 20px auto; padding: 20px; background: #fff; color: #111; }
        .center { text-align: center; }
        table { width: 100%; font-size: 12px; border-collapse: collapse; }
        td { padding: 3px 0; vertical-align: top; }
        .line { border-top: 1px dashed #444; margin: 10px 0; }
        .btn { display: inline-block; padding: 9px 18px; border-radius: 999px; text-decoration: none; font-family: system-ui, sans-serif; font-size: 12px; font-weight: 700; cursor: pointer; border: none; }
        @media print { .no-print { display: none; } body { margin: 0; padding: 8px; } }
    </style>
</head>
<body>
    <div class="center">
        <h2 style="margin:0;letter-spacing:0.5px;">BATIK BEBER PACE</h2>
        <p style="font-size:11px;margin:4px 0 0;">Pace, Pacitan, Jawa Timur<br>Telp. 0812-3456-7890</p>
    </div>

    <div class="line"></div>

    <p style="font-size:11.5px;margin:0;line-height:1.6;">
        No: {{ $order->order_code }}<br>
        Tgl: {{ $order->created_at->format('d/m/Y H:i') }}<br>
        Kasir: {{ $order->transaction->cashier->name ?? '-' }}<br>
        Pelanggan: {{ $order->customer_name ?? 'Pelanggan Toko' }}<br>
        Metode: {{ strtoupper($order->transaction->payment_method ?? $order->payment_method ?? 'CASH') }}
    </p>

    <div class="line"></div>

    <table>
        @foreach($order->items as $item)
            <tr>
                <td>
                    {{ $item->product_name }}<br>
                    <span style="color:#555;">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                </td>
                <td style="text-align:right;white-space:nowrap;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <table style="font-size:12.5px;">
        <tr>
            <td><strong>TOTAL</strong></td>
            <td style="text-align:right;"><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
        </tr>
        @if($order->transaction)
            <tr>
                <td>Bayar</td>
                <td style="text-align:right;">Rp {{ number_format($order->transaction->paid, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kembali</td>
                <td style="text-align:right;">Rp {{ number_format($order->transaction->change, 0, ',', '.') }}</td>
            </tr>
        @endif
    </table>

    <div class="line"></div>

    <p class="center" style="font-size:11px;margin:6px 0 0;">
        Terima kasih telah berbelanja.<br>
        Warisan Batik Tulis Pacitan.
    </p>

    <div class="center no-print" style="margin-top:24px;display:flex;gap:8px;justify-content:center;">
        <button onclick="window.print()" class="btn" style="background:#e7e5e4;color:#1c1917;">Cetak Struk</button>
        <a href="{{ route('kasir.index') }}" class="btn" style="background:#5C2E11;color:#fff;">Transaksi Baru</a>
    </div>
</body>
</html>
