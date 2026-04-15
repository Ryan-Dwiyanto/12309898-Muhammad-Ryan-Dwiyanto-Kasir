@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Penjualan</h4>
            @if (Auth::user()->role == "kasir")
            <a href="{{ route('penjualan.create') }}" class="btn btn-primary">
                Buat Penjualan
            </a>           
            @endif
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Penjualan</th>
                        <th>Total Harga</th>
                        <th>Total Bayar</th>
                        <th>Kembalian</th>
                        <th>Dibuat Oleh</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}</td>
                        <td>{{ $order->costumer->name}}</td>
                        <td>{{ $order->sale_date}}</td>
                        <td>Rp. {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>Rp. {{ number_format($order->total_pay, 0, ',', '.') }} </td>
                        <td>Rp. {{ number_format($order->total_return, 0, ',', '.')}} </td>
                        <td>{{ $order->user->name }}</td>
                        <td class="text-end">
                            <a href="{{ route('penjualan.struk', $order) }}" class="btn btn-info btn-sm">Struk</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada penjualan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-end mt-3">
            {{ $orders->links() }}
        </div>

    </div>
</div>
@endsection