<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // List with search and filters
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->search, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")
                ->orWhere('sku', 'like', "%{$term}%")))
            ->when($request->category, fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->status === 'out', fn ($q) => $q->where('stock_qty', 0))
            ->when($request->status === 'low', fn ($q) => $q->where('stock_qty', '>', 0)->whereColumn('stock_qty', '<=', 'min_stock'))
            ->when($request->status === 'in', fn ($q) => $q->whereColumn('stock_qty', '>', 'min_stock'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString(); // keep filters when changing page

        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        return view('products.form', ['product' => new Product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        // New products start at 0 stock; add stock on the Stock-In page
        Product::create($this->validated($request, new Product));

        return redirect()->route('products.index')->with('success', 'Product added.');
    }

    public function edit(Product $product)
    {
        return view('products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete(); // soft delete

        return back()->with('success', 'Product deleted.');
    }

    private function validated(Request $request, Product $product): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku'         => 'required|max:50|unique:products,sku,' . ($product->id ?? 'NULL'),
            'name'        => 'required|max:255',
            'unit_price'  => 'required|numeric|min:0|max:999999',
            'min_stock'   => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        return $data;
    }
}
