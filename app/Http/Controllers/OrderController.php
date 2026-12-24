<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->withCount('items')->latest()->paginate(15);

        return view('orders.index', compact('orders'));
    }

    // Printable receipt
    public function show(Order $order)
    {
        $order->load(['items', 'user']);

        return view('orders.show', compact('order'));
    }

    public function export()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            $write = fn (array $row) => fputcsv($out, $row, ',', '"', '');

            $write(['Order', 'Date', 'Cashier', 'Subtotal', 'VAT', 'Total']);

            foreach (Order::with('user')->lazyById() as $o) {
                $write([$o->order_number, $o->created_at->format('Y-m-d H:i'), $o->user->name, $o->subtotal, $o->vat_amount, $o->total]);
            }

            fclose($out);
        }, 'orders.csv', ['Content-Type' => 'text/csv']);
    }
}
