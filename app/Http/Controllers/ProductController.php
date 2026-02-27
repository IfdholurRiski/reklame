<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('type', 'product')->get();
        $query = Product::where('is_active', true)->orderBy('order');

        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        $products = $query->with('category')->get();
        return view('products.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('products.show', compact('product'));
    }

    public function requestQuote(Request $request, Product $product)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
        ]);

        QuoteRequest::create([
            'product_id' => $product->id,
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'company'    => $request->company,
            'notes'      => $request->notes,
        ]);

        return back()->with('success', 'Permintaan quote berhasil dikirim! Kami akan menghubungi Anda segera.');
    }
}