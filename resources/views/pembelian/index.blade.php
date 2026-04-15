@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Pembelian</h4>

            <button class="btn btn-primary">
                Export Pembelian (.xlsx)
            </button>

            <a href="pembelian/create" class="btn btn-primary">
                Buat Pembelian
            </a>
        </div>

        <!-- Top Control -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                Tampilkan 
                <select class="form-select d-inline-block w-auto">
                    <option>10</option>
                    <option>25</option>
                    <option>50</option>
                </select>
                entri
            </div>

            <div>
                Cari:
                <input type="text" class="form-control d-inline-block w-auto">
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Pembelian</th>
                        <th>Total Harga</th>
                        <th>Dibuat Oleh</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembelians as $pembelian)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pembelian->customer_name }}</td>
                        <td>{{ $pembelian->created_at->format('d, F Y') }}</td>
                        <td>Rp. {{ number_format($pembelian->total, 0, ',', '.') }}</td>
                        <td>{{ $pembelian->user->name }}</td>
                        <td class="text-end">
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $pembelian->id }}">Lihat</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada pembelian.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
@foreach($pembelians as $pembelian)
            <!-- Modal Detail Pembelian {{ $pembelian->id }} -->
            <div class="modal fade" id="detailModal{{ $pembelian->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <!-- Header -->
                        <div class="modal-header">
                            <h5 class="modal-title">Detail Pembelian #{{ $pembelian->id }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <!-- Body -->
                        <div class="modal-body">

                            <!-- Info -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Nama Pelanggan:</strong><br>
                                    {{ $pembelian->customer_name }}
                                    @if($pembelian->customer_phone)
                                    <br><small>{{ $pembelian->customer_phone }}</small>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <strong>Tanggal:</strong><br>
                                    {{ $pembelian->created_at->format('d, F Y H:i') }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <strong>Dibuat Oleh:</strong><br>
                                {{ $pembelian->user->name }}
                            </div>

                            <!-- Table Produk -->
                            <div class="table-responsive">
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
                                        @foreach($pembelian->details as $detail)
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
                            <div class="text-end mt-3">
                                <h5>Total: <strong>Rp. {{ number_format($pembelian->total, 0, ',', '.') }}</strong></h5>
                            </div>

                        </div>

                        <!-- Footer -->
                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>

                    </div>
                </div>
            </div>
@endforeach
        </div>

        <!-- Footer -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Menampilkan {{ $pembelians->firstItem() }} hingga {{ $pembelians->lastItem() }} dari {{ $pembelians->total() }} entri
            </small>

            <div>
                {{ $pembelians->links() }}
            </div>
        </div>

    </div>
</div>
@endsection