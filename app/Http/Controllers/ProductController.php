<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\TransactionDetail;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $products = Product::with('category', 'supplier')->when($search, function($query) use($search){
            $query->where('name', 'like', '%'.$search.'%');
        })->orWhereHas('category', function($query) use($search){
            $query->where('name', 'like', '%'.$search.'%');
        })->get();

        // Tambahkan URL image ke setiap produk
        foreach ($products as $product) {
            $product->image_url = $product->image 
                ? asset('storage/products/' . $product->image)
                : asset('images/default.png'); // fallback jika tidak ada gambar
        }

        return view('landing.product.index', compact('products', 'search'));
    }

    /**
     * Display the specified resource.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();

        // Tambahkan URL image
        $product->image_url = $product->image 
            ? asset('storage/products/' . $product->image)
            : asset('images/default.png');

        $products = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(5)
            ->inRandomOrder()
            ->get();

        // Tambahkan URL image ke produk terkait
        foreach ($products as $related) {
            $related->image_url = $related->image 
                ? asset('storage/products/' . $related->image)
                : asset('images/default.png');
        }

        $transaction = TransactionDetail::with('transaction', 'product')
            ->where('product_id', $product->id)
            ->get();

        return view('landing.product.show', compact('product', 'products', 'transaction'));
    }
}