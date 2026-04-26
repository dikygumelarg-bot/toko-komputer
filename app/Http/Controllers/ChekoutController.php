<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChekoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
          return view('chekout');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'       => 'required|exists:products,id',
            'customer_nama'    => 'required|string|max:100',
            'customer_nomor'   => 'required|string|max:20',
            'customer_email'   => 'required|email|max:100',
            'customer_alamat'  => 'required|string|max:255',
            'qty'              => 'required|integer|min:1',
        ]);

        $product = Products::findOrFail($validated['product_id']);
        $qty = (int) $validated['qty'];
        $price = (int) $product->harga;
        $total = $price * $qty;

        $order = Order::create([
            'user_id'          => Auth::id(),
            'customer_nama'    => $validated['customer_nama'],
            'customer_nomor'   => $validated['customer_nomor'],
            'customer_email'   => $validated['customer_email'],
            'customer_alamat'  => $validated['customer_alamat'],
            'total_harga'      => $total,
            'status'           => 'pending',
        ]);

        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
            'qty'        => $qty,
            'price'      => $price,
        ]);

        return redirect()->route('chekout.show', $product->id)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $produk = Products::with('category')->findOrFail($id);

         return view('chekout', compact('produk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
