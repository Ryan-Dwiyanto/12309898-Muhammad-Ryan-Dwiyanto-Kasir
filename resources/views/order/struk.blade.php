<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Penjualan #{{ $order->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            body { font-size: 12pt; }
        }
        .struk { max-width: 400px; margin: auto; }
        .logo { font-size: 24pt; font-weight: bold; }
    </style>
</head>
<body class="py-4">
    <div class="container struk">
        <div class="text-center border-bottom pb-3 mb-4">
            <div class="logo">🛍 IndoApril</div>
            <div>Kasir Modern</div>
            <small>Jl. Contoh No.123</small>
        </div>

        <div class="row mb-3">
            <div class="col-6"><strong>No. Struk:</strong></div>
            <div class="col-6 text-end">#{{ $order->id }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-6"><strong>Tanggal:</strong></div>
            <div class="col-6 text-end">{{ $order->sale_date }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-6"><strong>Pelanggan:</strong></div>
            <div class="col-6 text-end">{{ $order->costumer->name}}</div>
        </div>
        @if($order->costumer->id != 1)
        <div class="row mb-2">
            <div class="col-6"><small>Telp:</small></div>
            <div class="col-6 text-end">{{ $order->costumer->phone_number}}</div>
        </div>
        @endif

        @if($order->costumer->id != 1)
        <div class="row mb-2">
            <div class="col-6"><small>Poin Used:</small></div>
            <div class="col-6 text-end">{{ $order->points_used }} pts</div>
        </div>
        <div class="row mb-2">
            <div class="col-6"><small>Poin Earned:</small></div>
            <div class="col-6 text-end">{{ $order->points_earned }} pts</div>
        </div>
        @endif

        <table class="table table-sm table-borderless mb-4">
            <thead>
                <tr>
                    <th class="border-0">Produk</th>
                    <th class="border-0 text-end">Harga</th>
                    <th class="border-0 text-end">Qty</th>
                    <th class="border-0 text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->details as $detail)
                <tr>
                    <td>{{ $detail->produk->nama }}</td>
                    <td class="text-end">Rp {{ number_format($detail->produk->harga,0,',','.') }}</td>
                    <td class="text-end">{{ $detail->amount }}</td>
                    <td class="text-end fw-bold">Rp {{ number_format($detail->sub_total,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-top pt-3 mb-3">
            <div class="row">
                <div class="col-6"><strong>Total</strong></div>
                <div class="col-6 text-end"><h4>Rp {{ number_format($order->total_price,0,',','.') }}</h4></div>
            </div>
        </div>

        <div class="text-center text-muted small">
            Terima kasih atas kunjungannya!<br>
            {{ $order->user->name ?? "tamu"}} - {{ $order->created_at->format('d/m/Y') }}
        </div>

        <div class="no-print mt-4 text-center">
            <button onclick="window.print()" class="btn btn-success">Cetak Struk</button>
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary ms-2">Selesai</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>