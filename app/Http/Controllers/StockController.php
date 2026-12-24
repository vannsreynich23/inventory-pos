<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function create()
    {
        return view('stock.create', ['products' => Product::orderBy('name')->get()]);
    }

    // mode "in": qty is added. mode "adjust": qty is the new counted total.
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'mode'       => 'required|in:in,adjust',
            'qty'        => 'required|integer|min:0|max:100000',
            'supplier'   => 'nullable|max:255',
            'note'       => 'required_if:mode,adjust|nullable|max:255',
        ]);

        abort_if($data['mode'] === 'adjust' && ! $request->user()->isAdmin(), 403, 'Only admins can adjust counts.');

        if ($data['mode'] === 'in' && $data['qty'] < 1) {
            return back()->withErrors(['qty' => 'Enter at least 1.'])->withInput();
        }

        // Both the new quantity and the log are saved, or neither is
        DB::transaction(function () use ($data, $request) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            $change = $data['mode'] === 'in' ? $data['qty'] : $data['qty'] - $product->stock_qty;
            $product->stock_qty += $change;
            $product->save();

            $product->stockMovements()->create([
                'user_id'     => $request->user()->id,
                'type'        => $data['mode'],
                'qty'         => $change,
                'stock_after' => $product->stock_qty,
                'supplier'    => $data['mode'] === 'in' ? ($data['supplier'] ?? null) : null,
                'note'        => $data['note'] ?? null,
            ]);
        });

        return redirect()->route('stock.create')->with('success', 'Stock updated.');
    }

    public function history()
    {
        $movements = StockMovement::with(['product', 'user'])->latest()->orderByDesc('id')->paginate(20);

        return view('stock.history', compact('movements'));
    }
}
