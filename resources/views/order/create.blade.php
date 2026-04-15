@extends('layouts.app')
@section('title', 'Buat Penjualan')
@section('content')
<div class="container mt-4">
    <div class="row">
        <!-- LIST PRODUK -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">Daftar Produk</h5>

                    <form id="penjualanForm" method="POST" action="{{ route('penjualan.store') }}">
                        @csrf
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($produks as $produk)
                                    <tr data-id="{{ $produk->id }}" data-harga="{{ $produk->harga }}" data-stok="{{ $produk->stok }}">
                                        <td>{{ $produk->nama }}</td>
                                        <td>Rp. {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                        <td>{{ $produk->stok }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <button type="button" class="btn btn-sm btn-danger btn-minus" onclick="updateQty({{ $produk->id }}, -1)">-</button>
                                                <span class="qty fw-bold" id="qty-{{ $produk->id }}">0</span>
                                                <button type="button" class="btn btn-sm btn-success btn-plus" onclick="updateQty({{ $produk->id }}, 1)">+</button>
                                            </div>
                                            <input type="hidden" name="items[{{ $loop->index }}][produk_id]" value="{{ $produk->id }}">
                                            <input type="hidden" name="items[{{ $loop->index }}][qty]" id="qty-input-{{ $produk->id }}" value="0">
                                        </td>
                                        <td class="fw-bold subtotal" id="subtotal-{{ $produk->id }}">Rp. 0</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada produk tersedia.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- SUMMARY -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Ringkasan</h5>
                    <div class="flex-grow-1"></div>
                    <h3 class="text-primary mb-3" id="grand-total">Rp. 0</h3>
                    <button type="submit" form="penjualanForm" class="btn btn-success w-100 btn-lg">
                        Proses Penjualan
                    </button>
                    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let grandTotal = 0;

function updateQty(id, delta) {
    const qtySpan = document.getElementById('qty-' + id);
    const qtyInput = document.getElementById('qty-input-' + id);
    const subtotalTd = document.getElementById('subtotal-' + id);
    const row = subtotalTd.closest('tr');
    const harga = parseFloat(row.dataset.harga) || 0;
    const stok = parseInt(row.dataset.stok) || 0;
    
    let qty = parseInt(qtySpan.textContent) || 0;
    qty = Math.max(0, Math.min(stok, qty + delta)); // pastikan qty antara 0 dan stok
    
    qtySpan.textContent = qty;
    qtyInput.value = qty;
    
    const subtotal = harga * qty;
    subtotalTd.textContent = 'Rp. ' + subtotal.toLocaleString('id-ID');
    
    updateGrandTotal();
}

function updateGrandTotal() {
    grandTotal = 0;
    document.querySelectorAll('.subtotal').forEach(td => {
        const subtotalText = td.textContent.replace(/Rp\.\s*/, '').replace(/\./g, '');
        const subtotal = parseFloat(subtotalText) || 0;
        grandTotal += subtotal;
    });
    document.getElementById('grand-total').textContent = 'Rp. ' + grandTotal.toLocaleString('id-ID');
}

// Init
updateGrandTotal();

// Form validation: minimal 1 produk qty > 0
document.getElementById('penjualanForm').addEventListener('submit', function(e) {
    let hasItems = false;
    document.querySelectorAll('[name*="[qty]"]').forEach(input => {
        if (parseInt(input.value) > 0) hasItems = true;
    });
    if (!hasItems) {
        e.preventDefault();
        alert('Pilih minimal 1 produk!');
    }
});
</script>
@endsection