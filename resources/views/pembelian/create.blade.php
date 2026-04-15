@extends('layouts.app')
@section('title', 'Pembelian')
@section('content')
<div class="container mt-4">
    <div class="row">
        <!-- LIST PRODUK -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="table-responsive">
                    <h5 class="mb-3">Daftar Produk</h5>
                    <form method="POST" action="{{ route('pembelian.store') }}" id="pembelianForm" class="table-responsive">
                        @csrf
                        <table class="table align-middle ">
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
                                    <td>{{ $produk->hargaRupiah }}</td>
                                    <td>{{ $produk->stok }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button" class="btn btn-sm btn-danger btn-minus" onclick="updateQty({{ $produk->id }}, -1)">-</button>
                                            <span class="qty" id="qty-{{ $produk->id }}">0</span>
                                            <button type="button" class="btn btn-sm btn-success btn-plus" onclick="updateQty({{ $produk->id }}, 1)">+</button>
                                        </div>
                                        <input type="hidden" name="items[{{ $loop->index }}][produk_id]" value="{{ $produk->id }}">
                                        <input type="hidden" name="items[{{ $loop->index }}][qty]" id="qty-input-{{ $produk->id }}" value="0">
                                    </td>
                                <td class="subtotal fw-bold" id="subtotal-{{ $produk->id }}" data-subtotal="0">Rp. 0</td>

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada produk tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- SUMMARY -->
        <div class="col-md-4 mt-2">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Ringkasan</h5>
                    <div class="flex-grow-1"></div>
                    <h3 class="text-primary mb-3" id="grand-total">Rp. 0</h3>
                    <button type="submit" form="pembelianForm" class="btn btn-primary w-100">
                        Proses Pembelian
                    </button>
                    <a href="{{ route('pembelian.index') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
let grandTotal = 0;

function updateQty(id, delta) {
    const qtySpan = document.getElementById('qty-' + id);
    const qtyInput = document.getElementById('qty-input-' + id);
    const subtotalTd = document.getElementById('subtotal-' + id);
    const row = subtotalTd.closest('tr');
    const harga = parseFloat(row.dataset.harga) || 0;
    const stok = parseInt(row.dataset.stok);
    
    let qty = parseInt(qtySpan.textContent) || 0;
    qty = Math.max(0, Math.min(stok, qty + delta));
    
    qtySpan.textContent = qty;
    qtyInput.value = qty;
    
    const subtotal = harga * qty;
    subtotalTd.dataset.subtotal = subtotal.toString();
    subtotalTd.textContent = 'Rp. ' + subtotal.toLocaleString('id-ID');
    
    updateGrandTotal();
}


function updateGrandTotal() {
    grandTotal = 0;
    document.querySelectorAll('.subtotal').forEach(td => {
        const val = parseFloat(td.dataset.subtotal) || 0;
        grandTotal += val;
    });
    document.getElementById('grand-total').textContent = 'Rp. ' + grandTotal.toLocaleString('id-ID');
}


// Init grand total
updateGrandTotal();

// Filter items with qty > 0 on submit (existing logic fine, just prepend init)
document.getElementById('pembelianForm').addEventListener('submit', function(e) {
    const formData = new FormData(this);
    const items = [];
    let hasItems = false;
    
    formData.forEach((value, key) => {
        if (key.startsWith('items[') && key.endsWith('[qty]')) {
            const index = key.match(/items\[(\d+)\]/)[1];
            const qtyKey = `items[${index}][qty]`;
            const qty = parseInt(formData.get(qtyKey));
            if (qty > 0) {
                items.push({
                    produk_id: formData.get(`items[${index}][produk_id]`),
                    qty: qty
                });
                hasItems = true;
            }
        }
    });
    
    if (!hasItems) {
        e.preventDefault();
        alert('Pilih minimal 1 produk!');
        return false;
    }
});

</script>
@endsection