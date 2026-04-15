<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\DetailOrder;
use App\Models\Costumer;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function index()
    {
        // Ambil order dengan relasi employee dan customer
        $orders = Order::with('user', 'costumer')->latest()->paginate(10);

        // Tambahkan default points dan user
        $orders->getCollection()->transform(function ($order) {
            $order->costumer = $order->costumer ;
            $order->pay = $order->total_pay;
            $order->return = $order->total_return;
            $order->user = $order->user;
            return $order;
        });

        return view('order.index', compact('orders'));
    }

    public function create()
    {
        // Ambil produk yang stoknya masih tersedia
        $produks = Produk::where('stok', '>', 0)->get();
        return view('order.create', compact('produks'));
    }

    public function store(Request $request)
{
    $request->validate([
        'items' => 'required|array',
        'items.*.produk_id' => 'required|exists:produks,id',
        'items.*.qty' => 'required|integer|min:0', // boleh 0, nanti filter
    ]);

    $sessionKey = Str::random(12);
    $items = [];

    foreach ($request->items as $index => $item) {
        // Hanya simpan produk yang qty > 0
        if (isset($item['qty']) && $item['qty'] > 0) {
            $items[$index] = [
                'produk_id' => $item['produk_id'],
                'qty' => $item['qty'],
                'harga' => 0,
                'subtotal' => 0,
            ];
        }
    }

    // Validasi: minimal ada satu produk yang dibeli
    if (empty($items)) {
        return back()->with('error', 'Pilih minimal 1 produk!');
    }

    Session::put("cart.{$sessionKey}", $items);
    Session::put('selected_customer', null);

    return redirect()->route('penjualan.pembayaran', $sessionKey);
}

    public function searchCustomer(Request $request)
    {
        $q = $request->q;
        $customers = Costumer::where('name', 'like', "%{$q}%")
            ->orWhere('phone_number', 'like', "%{$q}%")
            ->limit(5)
            ->get(['id', 'name', 'phone_number as phone', 'total_point as points']);

        return response()->json($customers);
    }

    public function pembayaran($sessionKey)
    {
        $items = Session::get("cart.{$sessionKey}", []);
        $cartItems = [];
        $total = 0;

        foreach ($items as $item) {
            $produk = Produk::find($item['produk_id']);
            if ($produk) {
                $subtotal = $produk->harga * $item['qty'];
                $cartItems[] = [
                    'produk' => $produk,
                    'qty' => $item['qty'],
                    'harga' => $produk->harga,
                    'subtotal' => $subtotal,
                ];
                $total += $subtotal;
            }
        }

        // Buat variabel $items untuk view
        $items = $cartItems;

        return view('order.pembayaran', compact('sessionKey', 'items', 'total'));
    }

    public function bayar(Request $request)
    {
        $request->validate([
            'sessionKey' => 'required',
            'uang_bayar' => 'required|numeric|min:0',
            'customer_id' => 'nullable|exists:costumers,id',
            'poin_used' => 'nullable|integer|min:0',
        ]);

        $sessionKey = $request->sessionKey;
        $items = Session::get("cart.{$sessionKey}", []);

        if (empty($items)) {
            return back()->with('error', 'Keranjang kosong');
        }

        $customerId = $request->customer_id;
        $poinUsed = $request->poin_used ?? 0;

        // Ambil data customer jika ada
        $customer = $customerId ? Costumer::find($customerId) : null;

        // Validasi poin customer
        if ($customer && $poinUsed > $customer->total_point) {
            return back()->with('error', 'Poin yang digunakan melebihi poin yang dimiliki');
        }

        $totalPrice = 0;
        $cartDetails = [];

        // Validasi stok dan hitung total
        foreach ($items as $item) {
            $produk = Produk::find($item['produk_id']);
            if (!$produk) continue;

            if ($item['qty'] > $produk->stok) {
                return back()->with('error', "Stok {$produk->name} tidak mencukupi");
            }

            $subtotal = $produk->harga * $item['qty'];
            $cartDetails[] = [
                'produk' => $produk,
                'qty' => $item['qty'],
                'subtotal' => $subtotal,
            ];

            $totalPrice += $subtotal;
        }

        $totalDiscount = $poinUsed * 1000;
        $netTotal = $totalPrice - $totalDiscount;
        $uangBayar = $request->uang_bayar;
        $totalReturn = $uangBayar - $netTotal;

        if ($totalReturn < 0) {
            return back()->with('error', 'Uang bayar tidak mencukupi');
        }

        $order = null; // supaya bisa diakses di luar closure

        DB::transaction(function () use ($cartDetails, $customer, $poinUsed, $netTotal, $uangBayar, $totalReturn, &$order) {
            $poinEarned = floor($netTotal / 10000);

            // Buat order
            $order = Order::create([
                'user_id' => Auth::user()->id,
                'costumer_id' => 1,
                'sale_date' => now(),
                'total_price' => $netTotal,
                'total_pay' => $uangBayar,
                'total_return' => $totalReturn,
                'points_earned' => $poinEarned,
                'points_used' => $poinUsed,
            ]);

            // Buat detail order dan update stok
            foreach ($cartDetails as $detail) {
                $produk = $detail['produk'];
                $qty = $detail['qty'];
                $subtotal = $detail['subtotal'];

                DetailOrder::create([
                    'order_id' => $order->id,
                    'produk_id' => $produk->id,
                    'amount' => $qty,
                    'sub_total' => $subtotal,
                ]);

                $produk->decrement('stok', $qty);
            }

            // Update poin customer
            if ($customer) {
                $customer->increment('total_point', $poinEarned - $poinUsed);
            }
        });

        Session::forget("cart.{$sessionKey}");

        return redirect()->route('penjualan.struk', $order->id)->with('success', 'Penjualan berhasil');
    }

    public function member($sessionKey)
    {
        $selected = Session::get('selected_customer');
        return view('order.member', compact('sessionKey', 'selected'));
    }

    public function struk(Order $order)
    {
        $order->load('details.produk', 'costumer', 'user');
        return view('order.struk', compact('order'));
    }
}