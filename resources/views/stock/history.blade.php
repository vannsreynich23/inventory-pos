@extends('layouts.app')
@section('title', 'Movements')
@section('content')
<h1>Stock movements</h1>
<div class="card overflow-x-auto">
<table>
    <tr><th>Time</th><th>Product</th><th>Type</th><th>Qty</th><th>Balance</th><th>User</th><th>Supplier / note</th></tr>
    @foreach ($movements as $m)
        <tr><td>{{ $m->created_at->format('Y-m-d H:i') }}</td><td>{{ $m->product->name }}</td><td>{{ $m->type }}</td>
            <td>{{ $m->qty > 0 ? '+' : '' }}{{ $m->qty }}</td><td>{{ $m->stock_after }}</td><td>{{ $m->user->name }}</td>
            <td>{{ $m->supplier }} {{ $m->note }}</td></tr>
    @endforeach
</table>
</div>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection
