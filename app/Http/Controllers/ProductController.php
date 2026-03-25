<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Display product list with search/filter
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->search, function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%');
            })
            ->when($request->min_qty, function($q) use ($request) {
                $q->where('quantity', '>=', $request->min_qty);
            })
            ->when($request->max_qty, function($q) use ($request) {
                $q->where('quantity', '<=', $request->max_qty);
            })
            ->paginate(10); // Pagination

        return view('products.index', compact('products'));
    }

    // Show form to create product
    public function create()
    {
        return view('products.create');
    }

    // Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        Product::create($request->all());
        return redirect()->route('products.index')->with('success', 'Product added successfully');
    }

    // Show form to edit product
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }

    // Delete product
    public function destroy($id)
    {
        Product::destroy($id);
        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }

    // Reports page (Phase 1 summary)
    public function reports()
    {
        $totalProducts = Product::count();
        $totalQuantity = Product::sum('quantity');
        $totalValue = Product::sum('price');

        return view('products.reports', compact('totalProducts', 'totalQuantity', 'totalValue'));
    }
}