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
     public function store(Request $request, Products $product)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:100',
            'customer_email'   => 'required|email|max:100',
            'customer_phone'   => 'required|string|max:20',
            'customer_address' => 'required|string|max:255',
            'qty'              => 'required|integer|min:1',
            'notes'            => 'nullable|string|max:500',
        ]);

        $qty = (int) $validated['qty'];
        $price = (int) $product->harga;
        $total = $price * $qty;

        $order = Order::create([
            'user_id'          => Auth::id(),
            'customer_name'    => $validated['customer_name'],
            'customer_email'   => $validated['customer_email'],
            'customer_phone'   => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'total_price'      => $total,
            'status'           => 'pending',
           
        ]);

        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
            'qty'        => $qty,
            'price'      => $price,
        ]);

        return redirect()->route('checkout.show', $product->id)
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
