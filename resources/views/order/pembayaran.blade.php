@extends('layouts.app')

@section('title', 'Pembayaran Penjualan Baru')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Card Pembayaran -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-credit-card"></i> Selesaikan Pembayaran</h4>
                </div>
                <div class="card-body">

                    <!-- Summary -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <strong>ID Transaksi:</strong> <span class="badge bg-secondary">{{ $sessionKey ?? 'Temporary' }}</span><br>
                            <strong>Tanggal:</strong> {{ now()->format('d M Y H:i') }}<br>
                            <strong>Kasir:</strong> {{ Auth::user()->name }}
                        </div>
                        <div class="col-md-6 text-end">
                            <h3 class="text-primary" id="total-display">Rp {{ number_format($total ?? 0, 0, ',', '.') }}</h3>
                            <span class="badge bg-info">Draft</span>
                        </div>
                    </div>

                    <!-- Tabs Member / Non-Member -->
                    <ul class="nav nav-tabs mb-4" id="customerTabs">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#nonmember">Non-Member</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#member">Member</button>
                        </li>
                    </ul>

                    <form method="POST" action="{{ route('penjualan.bayar') }}">
                        @csrf
                        <input type="hidden" name="sessionKey" value="{{ $sessionKey }}">
                        <input type="hidden" name="customer_phone" id="customer_phone_hidden" value="">

                        <div class="tab-content">
                            <!-- Non-Member Tab -->
                            <div class="tab-pane fade show active" id="nonmember">
                                <div class="alert alert-info">
                                    <h6><i class="bi bi-info-circle"></i> Non-Member (Pelanggan Umum)</h6>
                                    <p class="mb-0">Pembayaran langsung tanpa data pelanggan/member.</p>
                                </div>
                            </div>
                            <!-- Member Tab -->
                            <div class="tab-pane fade" id="member">
                                <div class="mb-3">
                                    <label class="form-label">No. Telp</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="customer_phone" placeholder="Input no telp">
                                    </div>
                                </div>
                                <div id="customer-suggestions" class="position-relative"></div>
                            </div>
                        </div>
                        
                        <!-- Payment -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-primary fs-5">Total: Rp <span id="net-total-display">{{ number_format($total ?? 0, 0, ',', '.') }}</span></label>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Uang Bayar *</label>
                                        <input type="number" name="uang_bayar" id="uang-bayar" class="form-control form-control-lg" step="1000" required>
                                    </div>
                                </div>
                                <input type="hidden" id="total-php" value="{{ $total ?? 0 }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-success">Kembalian</label>
                                <input type="text" class="form-control form-control-lg bg-light fs-4 fw-bold text-success text-end" id="kembalian" value="Rp 0" readonly>
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" id="submit-bayar" class="btn btn-success btn-lg px-5">
                                <i class="bi bi-check-lg"></i> Bayar Sekarang
                            </button>
                            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-lg ms-2">Batal</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Detail Items -->
            <div class="card mt-4 shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Rincian Barang</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($items) && count(array_filter($items, fn($i) => (int)$i['qty'] > 0)) > 0)
                                    @foreach($items as $item)
                                        @if(isset($item['produk']) && $item['produk'] && (int)$item['qty'] > 0)
                                            <tr>
                                                <td>{{ $item['produk']->nama }}</td>
                                                <td class="text-end">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                                <td class="text-end">{{ $item['qty'] }}</td>
                                                <td class="text-end fw-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Keranjang kosong. Tambahkan produk terlebih dahulu.</td>
                                    </tr>
                                @endif
                                <tr class="table-success">
                                    <td colspan="3" class="text-end fw-bold">TOTAL</td>
                                    <td class="text-end fs-5 fw-bold text-primary">Rp {{ number_format($total ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const uangBayarInput = document.getElementById('uang-bayar');
    const kembalianInput = document.getElementById('kembalian');
    const submitButton = document.getElementById('submit-bayar');
    const totalPhp = parseFloat(document.getElementById('total-php').value);
    const customerPhoneInput = document.getElementById('customer_phone');
    const customerPhoneHidden = document.getElementById('customer_phone_hidden');

    function updateKembalian() {
        const bayar = parseFloat(uangBayarInput.value) || 0;
        const kembalian = bayar - totalPhp;
        kembalianInput.value = 'Rp ' + kembalian.toLocaleString('id-ID');
        kembalianInput.classList.toggle('text-danger', kembalian < 0);
        kembalianInput.classList.toggle('text-success', kembalian >= 0);
        submitButton.disabled = kembalian < 0;
    }

    // Sync hidden input for member phone
    customerPhoneInput.addEventListener('input', function() {
        customerPhoneHidden.value = customerPhoneInput.value.trim();
    });

    uangBayarInput.addEventListener('input', updateKembalian);

    // Form submit validation for member tab
    document.querySelector('form').addEventListener('submit', function(e) {
        const memberTabActive = document.querySelector('#member.show');
        if (memberTabActive && !customerPhoneInput.value.trim()) {
            alert('Lengkapi No. Telp member');
            e.preventDefault();
        }
    });

    // Initial calculation
    updateKembalian();

    const tabs = document.querySelectorAll('[data-bs-toggle="tab"]');
    const form = document.getElementById('paymentForm');

tabs.forEach(tab => {
    tab.addEventListener('tab-pane', function (event) {
        const targetId = event.target.getAttribute('href'); // #member atau #nonmember

        if(targetId === '#member') {
            form.action = "{{ route('penjualan.member', $sessionKey) }}";
            form.method = "GET";
        } else {
            form.action = "{{ route('penjualan.bayar') }}";
            form.method = "POST";

            // Remove seasonkey input if it exists
            const existingInput = form.querySelector('input[name="seasonkey"]');
            if (existingInput) {
                existingInput.remove();
            }
        }
    });
});
});
</script>
@endsection