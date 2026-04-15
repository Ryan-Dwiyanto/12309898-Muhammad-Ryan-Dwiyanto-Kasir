@extends('layouts.app')


@section('content')
<div class="row justify-content-between">

    <div class="col-md-4">
        <div class="card p-3 shadow-sm">
            <h6>Total Produk</h6>
            <h3>{{ \App\Models\Produk::count() }}</h3>
        </div>
    </div>

        <div class="col-md-4">
        <div class="card p-3 shadow-sm">
            <h6>Total Pembelian</h6>
            <h3>{{ \App\Models\Pembelian::count() }}</h3>
        </div>
    </div>


</div>
@endsection