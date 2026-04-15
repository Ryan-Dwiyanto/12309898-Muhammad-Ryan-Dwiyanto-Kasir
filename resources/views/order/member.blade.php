@extends('layouts.app')

@section('title', 'Input Member')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-person-plus"></i> Data Member</h4>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('penjualan.member') }}">
                        @csrf
                        @if($sessionKey)
                            <input type="hidden" name="sessionKey" value="{{ $sessionKey }}">
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Member <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $customer['name'] ?? '') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $customer['email'] ?? '') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Telp</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $customer['phone'] ?? '') }}" placeholder="Opsional">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div id="points-section" style="display: none;">
                            <div class="alert alert-info">
                                <strong>Poin Tersedia:</strong> <span id="available-points">0</span> pts (Rp <span id="points-value">0</span>)
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Poin yang digunakan:</label>
                                <input type="range" name="poin_used" id="poin_used" class="form-range" min="0" max="0" value="0" oninput="updatePoinValue()">
                                <div class="input-group">
                                    <input type="number" name="poin_used_num" id="poin_used_num" class="form-control" min="0" max="0" value="0">
                                    <span class="input-group-text">pts (Rp <span id="poin-value-display">0</span>)</span>
                                </div>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="use_points" id="use_points" checked>
                                <label class="form-check-label" for="use_points">
                                    Gunakan poin untuk diskon (1 pt = Rp 1.000)
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary me-md-2">Batal</a>
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-check-lg"></i> Simpan & Lanjut Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentCustomer = {{ $customer ? json_encode($customer) : 'null' }};

document.addEventListener('DOMContentLoaded', function() {
    const usePointsCheckbox = document.getElementById('use_points');
    const pointsSection = document.getElementById('points-section');
    const poinUsedInput = document.getElementById('poin_used');
    const poinUsedNum = document.getElementById('poin_used_num');
    const availablePoints = document.getElementById('available-points');
    const pointsValue = document.getElementById('points-value');
    const poinValueDisplay = document.getElementById('poin-value-display');

    // Load existing customer data
    if (currentCustomer && currentCustomer.points > 0) {
        pointsSection.style.display = 'block';
        poinUsedInput.max = currentCustomer.points;
        poinUsedNum.max = currentCustomer.points;
        poinUsedInput.value = currentCustomer.poin_used || 0;
        poinUsedNum.value = currentCustomer.poin_used || 0;
        availablePoints.textContent = currentCustomer.points;
        pointsValue.textContent = currentCustomer.points * 1000;
        updatePoinValue();
    }

    usePointsCheckbox.addEventListener('change', function() {
        if (this.checked) {
            pointsSection.style.display = 'block';
        } else {
            pointsSection.style.display = 'none';
            poinUsedInput.value = 0;
            poinUsedNum.value = 0;
            updatePoinValue();
        }
    });

    function updatePoinValue() {
        const value = parseInt(poinUsedInput.value) || 0;
        poinUsedNum.value = value;
        poinValueDisplay.textContent = (value * 1000).toLocaleString('id-ID');
    }

    poinUsedInput.addEventListener('input', updatePoinValue);
    poinUsedNum.addEventListener('input', function() {
        const value = parseInt(this.value) || 0;
        poinUsedInput.value = value;
        updatePoinValue();
    });

    // Auto-search if phone or email filled
    const phoneInput = document.querySelector('input[name="phone"]');
    const emailInput = document.querySelector('input[name="email"]');
    phoneInput.addEventListener('blur', searchMember);
    emailInput.addEventListener('blur', searchMember);

    function searchMember() {
        const phone = phoneInput.value;
        const email = emailInput.value;
        if ((phone || email) && !currentCustomer) {
            fetch(`{{ route('penjualan.searchCustomer') }}?q=${encodeURIComponent(phone || email)}`)
                .then(res => res.json())
                .then(customers => {
                    if (customers.length > 0) {
                        const customer = customers[0];
                        document.querySelector('input[name="name"]').value = customer.name;
                        currentCustomer = customer;
                        pointsSection.style.display = 'block';
                        poinUsedInput.max = customer.points;
                        poinUsedNum.max = customer.points;
                        availablePoints.textContent = customer.points;
                        pointsValue.textContent = customer.points * 1000;
                    }
                });
        }
    }
});
</script>
@endsection

