@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <!-- Header -->
        <div class="mb-4">
            <div>
                <small class="text-muted">Home / Produk / Tambah Produk</small>
                <h4 class="mb-0">Tambah Produk</h4>
            </div>
            <small class="text-muted">Isi data produk baru</small>
        </div>

        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Nama Produk -->
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Contoh: Es Krim Walls">
                @error('nama')
                    <div class="invalid-feedback">Nama Tidak Boleh Kosong</div>
                @enderror
            </div>

            <!-- Harga -->
            <div class="mb-3">
                <label class="form-label">Harga <small>(Rp)</small></label>
                <input type="text" name="harga_input" id="harga_input" class="form-control @error('harga') is-invalid @enderror" placeholder="10000">
                <input type="hidden" name="harga" id="harga" value="{{ old('harga') }}">
                @error('harga')
                    <div class="invalid-feedback">Harga Harus Diisi</div>
                @enderror
            </div>

            <!-- Stok -->
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', 0) }}">
                @error('stok')
                    <div class="invalid-feedback">Stock Tidak Boleh Kosong</div>
                @enderror
            </div>

            <!-- Gambar -->
            <div class="mb-3">
                <label class="form-label">Gambar Produk</label>
                <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                @error('gambar')
                    <div class="invalid-feedback">Format Gambar JPEG</div>
                @enderror
            </div>

            <!-- Preview Gambar -->
            <div class="mb-3 text-center">
                <img id="preview" src="https://via.placeholder.com/150" 
                     class="img-thumbnail" width="150" style="display:none;">
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-between">
                <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Produk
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
