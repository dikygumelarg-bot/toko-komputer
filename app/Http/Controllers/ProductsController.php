<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 
    

    
    public function index(Request $request)
    {
//        $produk = Cache::remember('menu_products', 60, function () {
//     return Products::with('category')->get();
// });

// $total = $produk->count();

// $category = Cache::remember('categories', 60, function () {
//     return Category::all();
// });

// return view('products', compact('produk','total','category'));
$query = Products::with('category');

    if ($request->keyword) {
        $query->where('nama', 'like', '%' . $request->keyword . '%');
    }

    if ($request->category_id) {
        $query->where('category_id', $request->category_id);
    }

    if ($request->sort == 'terbaru') {
        $query->latest();
    } elseif ($request->sort == 'harga_tertinggi') {
        $query->orderBy('harga', 'desc');
    } elseif ($request->sort == 'harga_terendah') {
        $query->orderBy('harga', 'asc');
    }

    $produks = $query->get();
    $category = Category::all();
    $total = $produks->count();
    return view('products', compact('produks','category','total')); 
    }

   
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('products');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $produk = $request->validate([
        'nama' => 'required|max:50|string',
        'category_id' => 'required|',
        'harga' => 'required|numeric|',
        'deskripsi' => 'required|max:255|string'
        ]);

        Products::create($produk);
        
        return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Products::with('category')->findOrFail($id);
        $relatedProducts = Products::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();
        return view('show', compact('product', 'relatedProducts'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Products::findorfail($id);
        $category = Category::all();
        return view('update', compact('product', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = Products::findorfail($id);

        $data = $request->validate([
        'nama' => 'required|max:50|string', 
        'category_id' => 'required|',
        'harga' => 'required|numeric|',
        'deskripsi' => 'required|max:255|string'
        ]);

        $produk->update($data);

        return redirect()->route('products.index');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $produk = Products::findorfail($id);
       
       $produk->delete();
       
       return redirect()->route('products.index');
    }
}
