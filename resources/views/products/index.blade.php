@extends('layouts.app')
@section('title', 'Products')
@section('content')
<div class="flex justify-between">
    <h1>Products</h1>
    @if (auth()->user()->isAdmin()) <a class="btn mb-4" href="{{ route('products.create') }}">Add product</a> @endif
</div>
<form class="mb-4 grid gap-2 sm:grid-cols-4">
    <input class="input" name="search" value="{{ request('search') }}" placeholder="Search name or SKU">
    <select class="input" name="category">
        <option value="">All categories</option>
        @foreach ($categories as $c) <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option> @endforeach
    </select>
    <select class="input" name="status">
        <option value="">Any status</option>
        @foreach (['in' => 'In Stock', 'low' => 'Low Stock', 'out' => 'Out of Stock'] as $value => $text)
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $text }}</option>
        @endforeach
    </select>
    <button class="btn">Filter</button>
</form>
<div class="card overflow-x-auto">
<table>
    <tr><th>Image</th><th>SKU</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr>
    @forelse ($products as $p)
        <tr>
            <td>@if ($p->image)<img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}" class="h-10 w-10 rounded object-cover">@else<span class="text-slate-500">None</span>@endif</td>
            <td>{{ $p->sku }}</td><td>{{ $p->name }}</td><td>{{ $p->category->name }}</td>
            <td>${{ $p->unit_price }}</td><td>{{ $p->stock_qty }} (min {{ $p->min_stock }})</td>
            <td><span class="whitespace-nowrap rounded px-2 py-1 text-sm font-bold {{ ['In Stock' => 'bg-green-200 text-green-900', 'Low Stock' => 'bg-amber-200 text-amber-900', 'Out of Stock' => 'bg-red-200 text-red-900'][$p->status] }}">{{ $p->status }}</span></td>
            <td class="whitespace-nowrap">
                @if (auth()->user()->isAdmin())
                    <a class="btn-plain" href="{{ route('products.edit', $p) }}">Edit</a>
                    <form class="inline" method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="btn-plain">Delete</button></form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="8">No products match. Clear the filters and try again.</td></tr>
    @endforelse
</table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
