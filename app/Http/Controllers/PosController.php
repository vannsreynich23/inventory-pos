<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PosController extends Controller
{
    public function index()
    {
        return view('pos.index', [
            'products' => Product::with('category')->orderBy('name')->get(),
            'vatRate'  => config('shop.vat_rate'),
        ]);
    }

    public function store(Request $request)
    {
        // The browser sends only ids and quantities. Prices come from the database.
        $data = $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1|max:100000',
        ]);

        // Merge duplicate lines: [product_id => total qty]
        $cart = collect($data['items'])
            ->groupBy('product_id')
            ->map(fn ($lines) => (int) $lines->sum('qty'))
            ->sortKeys(); // always lock rows in the same order

        // If anything throws inside, every change below is rolled back
        $order = DB::transaction(function () use ($cart, $request) {
            $lines = [];
            $subtotal = 0;

            foreach ($cart as $productId => $qty) {
                // Lock the row so two cashiers cannot sell the same last item
                $product = Product::lockForUpdate()->find($productId);

                if (! $product || $product->stock_qty < $qty) {
                    throw ValidationException::withMessages([
                        'items' => $product
                            ? "Not enough stock for {$product->name} (only {$product->stock_qty} left)."
                            : 'A product in the cart is no longer available.',
                    ]);
                }

                $lineTotal = round($product->unit_price * $qty, 2);
                $subtotal += $lineTotal;
                $lines[] = [$product, $qty, $lineTotal];
            }

            $vatRate = config('shop.vat_rate');
            $vat = round($subtotal * $vatRate / 100, 2);

            $order = Order::create([
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'user_id'      => $request->user()->id,
                'subtotal'     => $subtotal,
                'vat_rate'     => $vatRate,
                'vat_amount'   => $vat,
                'total'        => $subtotal + $vat,
            ]);

            foreach ($lines as [$product, $qty, $lineTotal]) {
                $order->items()->create([
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'unit_price'   => $product->unit_price,
                    'qty'          => $qty,
                    'line_total'   => $lineTotal,
                ]);

                $product->stock_qty -= $qty;
                $product->save();

                $product->stockMovements()->create([
                    'user_id'     => $request->user()->id,
                    'order_id'    => $order->id,
                    'type'        => 'out',
                    'qty'         => -$qty,
                    'stock_after' => $product->stock_qty,
                    'note'        => "Sale {$order->order_number}",
                ]);
            }

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Sale completed.');
    }
}
