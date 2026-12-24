@extends('layouts.app')
@section('title', 'Orders')
@section('content')
<div class="flex justify-between"><h1>Orders</h1><a class="btn mb-4" href="{{ route('orders.export') }}">Export CSV</a></div>
<div class="card overflow-x-auto">
<table>
    <tr><th>Order</th><th>Date</th><th>Cashier</th><th>Lines</th><th>Total</th><th></th></tr>
    @forelse ($orders as $o)
        <tr><td>{{ $o->order_number }}</td><td>{{ $o->created_at->format('Y-m-d H:i') }}</td><td>{{ $o->user->name }}</td>
            <td>{{ $o->items_count }}</td><td>${{ number_format($o->total, 2) }}</td><td><a class="btn-plain" href="{{ route('orders.show', $o) }}">Receipt</a></td></tr>
    @empty
        <tr><td colspan="6">No sales yet. Completed sales appear here.</td></tr>
    @endforelse
</table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
