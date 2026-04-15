@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <!-- Header -->
        <div class="mb-4">
            <div>
                <small class="text-muted">Home / Produk / Edit Produk / Produk {{ $produk->index }}</small>
                <h4 class="mb-0">Edit Produk</h4>
            </div>
            <small class="text-muted">Ubah data produk</small>
        </div>

        <form action="{{ route('produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Nama Produk -->
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input 
                    type="text" 
                    name="nama"
                    class="form-control @error('nama') is-invalid @enderror" 
                    value="{{ old('nama', $produk->nama) }}"
                    required>
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Harga -->
            <div class="mb-3">
                <label class="form-label">Harga <small>(Rp)</small></label>
                <input 
                    type="text" 
                    id="harga_input"
                    class="form-control @error('harga') is-invalid @enderror" 
                    value="{{ $produk->harga_rupiah }}"
                    required>
                <input type="hidden" name="harga" id="harga" value="{{ $produk->harga }}">
                @error('harga')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Stok (READONLY) -->
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input 
                    type="number" 
                    class="form-control" 
                    value="{{ $produk->stok }}"
                    readonly>
                <small class="text-muted">
                    Stok hanya bisa diubah melalui menu "Update Stok"
                </small>
            </div>

            <!-- Gambar -->
            <div class="mb-3">
                <label class="form-label">Gambar Produk</label>
                @if($produk->gambar)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $produk->gambar) }}" class="img-thumbnail" width="150">
                </div>
                @endif
                <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Preview Gambar -->
            <div class="mb-3 text-center">
                <img 
                    id="preview" 
                    src="https://via.placeholder.com/150" 
                    class="img-thumbnail" 
                    width="150"
                    style="display:none;">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Produk
                </button>
            </div>
        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Rp format for harga
    const hargaInput = document.getElementById('harga_input');
    const hargaHidden = document.getElementById('harga');
    
    hargaInput.addEventListener('input', function() {
        let value = this.value.replace(/[^0-9]/g, '');
        this.value = 'Rp ' + parseInt(value).toLocaleString('id-ID');
        hargaHidden.value = value || 0;
    });

    // Image preview
    const fileInput = document.querySelector('input[name="gambar"]');
    const preview = document.getElementById('preview');
    
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>

@endsection
