@extends('layouts.app')
@section('title', 'Receipt')
@section('content')
<div class="card mx-auto max-w-md">
    <h1 class="text-center">Mini-POS receipt</h1>
    <p>{{ $order->order_number }}</p>
    <p>{{ $order->created_at->format('Y-m-d H:i') }}, served by {{ $order->user->name }}</p>
    <table class="my-3">
        <tr><th>Item</th><th>Qty</th><th>Price</th><th>Amount</th></tr>
        @foreach ($order->items as $item)
            <tr><td>{{ $item->product_name }}</td><td>{{ $item->qty }}</td><td>{{ number_format($item->unit_price, 2) }}</td><td>{{ number_format($item->line_total, 2) }}</td></tr>
        @endforeach
    </table>
    <p class="text-right">Subtotal: ${{ number_format($order->subtotal, 2) }}</p>
    <p class="text-right">VAT ({{ (float) $order->vat_rate }}%): ${{ number_format($order->vat_amount, 2) }}</p>
    <p class="text-right text-xl font-bold">Total: ${{ number_format($order->total, 2) }}</p>
    <div class="mt-4 flex gap-2 print:hidden"><button class="btn" onclick="window.print()">Print receipt</button><a class="btn-plain" href="{{ route('pos.index') }}">New sale</a></div>
</div>
@endsection
