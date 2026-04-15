<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Produk;
use App\Models\PembelianDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelians = Pembelian::with('user', 'details.produk')->latest()->paginate(10);
        return view('pembelian.index', compact('pembelians'));
    }

    public function create()
    {
        $produks = Produk::where('stok', '>', 0)->get();
        return view('pembelian.create', compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produks,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $total = 0;
            $pembelian = Pembelian::create([
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'total' => 0, // temp
            ]);

            foreach ($request->items as $item) {
                $produk = Produk::findOrFail($item['produk_id']);
                $subtotal = $produk->harga * $item['qty'];
                $total += $subtotal;

                PembelianDetail::create([
                    'pembelian_id' => $pembelian->id,
                    'produk_id' => $produk->id,
                    'qty' => $item['qty'],
                    'price' => $produk->harga,
                    'subtotal' => $subtotal,
                ]);

                $produk->decrement('stok', $item['qty']);
            }

            $pembelian->update(['total' => $total]);
        });

        return redirect()->route('pembelian.index')->with('success', 'Pembelian berhasil disimpan!');
    }
}

