@extends('layouts.app')

@section('title', 'Detail Penjualan')
@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h4>Detail Penjualan #{{ $penjualan->id }}</h4>
                            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary mt-2">Kembali</a>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <strong>Nama Pelanggan:</strong><br>
                            {{ $penjualan->customer_name }}
                            @if($penjualan->customer_phone)
                            <br><small>Telp: {{ $penjualan->customer_phone }}</small>
                            @endif
                            @if($penjualan->customer && $penjualan->customer->email)
                            <br><small>Email: {{ $penjualan->customer->email }}</small>
                            @endif
                        </div>
                        <div class="col-md-2">
                            <strong>Poin Digunakan:</strong><br>
                            {{ $penjualan->points_used }} pts
                        </div>
                        <div class="col-md-2">
                            <strong>Poin Didapat:</strong><br>
                            {{ $penjualan->points_earned }} pts
                        </div>
                        <div class="col-md-2">
                            <strong>Tanggal:</strong><br>
                            {{ $penjualan->created_at->format('d F Y H:i') }}
                        </div>
                        <div class="col-md-2">
                            <strong>Kasir:</strong><br>
                            {{ $penjualan->user->name }}
                        </div>
                    </div>

                    <!-- Table Details -->
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($penjualan->details as $detail)
                                <tr>
                                    <td>{{ $detail->produk->nama }}</td>
                                    <td>Rp. {{ number_format($detail->price, 0, ',', '.') }}</td>
                                    <td>{{ $detail->qty }}</td>
                                    <td>Rp. {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Total -->
                    <div class="text-end">
                        <h4>Total: <strong>Rp. {{ number_format($penjualan->total, 0, ',', '.') }}</strong></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
