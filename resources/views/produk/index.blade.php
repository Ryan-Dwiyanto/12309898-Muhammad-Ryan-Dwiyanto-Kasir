@extends('layouts.app')
@section('title', 'Produk')

@section("content")
<div class="card shadow-sm border-0">
    <div class="card-body">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <small class="text-muted">Home / Produk</small>
                <h4 class="mb-0">Produk</h4>
            </div>

            @if (Auth::user()->role == "admin")
            <a href="{{ route('produk.create') }}" class="btn btn-primary">
                Tambah Produk
            </a>
            @endif

        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        @if (Auth::user()->role == "admin")
                        <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $produk)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" width="50" class="me-2 rounded">
                            @endif
                            {{ $produk->nama }}
                        </td>
                        <td>{{ $produk->harga_rupiah }}</td>
                        <td>
                            <span class="badge {{ $produk->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $produk->stok }}
                            </span>
                        </td>
                        @if (Auth::user()->role == "admin")
                        <td class="text-end">
                            <button class="btn btn-sm btn-warning update-stok" data-id="{{ $produk->id }}" data-nama="{{ $produk->nama }}" data-stok="{{ $produk->stok }}">
                                Update Stok
                            </button>
                            <a href="{{ route('produk.edit', $produk) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('produk.destroy', $produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">Belum ada produk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Modal Update Stok -->
            <div class="modal fade" id="stokModal" tabindex="-1">
                <div class="modal-dialog">
                    <form id="stokForm" method="POST" action="/produk/0/stok">

                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Update Stok</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                @csrf

                                <input type="hidden" name="produk_id" id="produk_id">

                                <div class="mb-3">
                                    <label class="form-label">Nama Produk</label>
                                    <input type="text" id="produk_nama" class="form-control" readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Stok Sekarang</label>
                                    <input type="text" id="stok_lama" class="form-control" readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Stok Baru</label>
                                    <input type="number" name="stok" id="new_stok" class="form-control" min="0" required>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const updateButtons = document.querySelectorAll('.update-stok');
                const modal = new bootstrap.Modal(document.getElementById('stokModal'));
                const form = document.getElementById('stokForm');

                updateButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const id = this.dataset.id;
                        const nama = this.dataset.nama;
                        const stok = this.dataset.stok;

                        document.getElementById('produk_id').value = id;
                        document.getElementById('produk_nama').value = nama;
                        document.getElementById('stok_lama').value = stok;
                        document.getElementById('new_stok').value = stok;

                        modal.show();
                    });
                });

                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);

                    
                    const url = this.action.replace('/0/stok', `/${document.getElementById('produk_id').value}/stok`);
                    fetch(url, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        }
                    })

                    .then(response => {
                        if (!response.ok) {
                            return response.text().then(text => {
                                throw new Error(`HTTP ${response.status}: ${text}`);
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Update stok error:', error);
                        alert('Error updating stok: ' + error.message);
                    });

                });
            });
        </script>
    </div>
</div>
@endsection
