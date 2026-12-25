@extends('layouts.app')
@section('title', 'Products')
@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();
    // Totals for ALL products (the table below is paginated and filtered)
    $box = 'M21 8 12 3 3 8v8l9 5 9-5V8ZM3 8l9 5 9-5M12 13v8';
    $kpis = [
        ['Total Products', \App\Models\Product::count(), 'bg-[#BACFDA]', $box],
        ['Total Stock', \App\Models\Product::sum('stock_qty'), 'bg-[#D0F1E6]', 'M12 3 2 8l10 5 10-5-10-5ZM2 13l10 5 10-5'],
        ['Low Stock', \App\Models\Product::where('stock_qty', '>', 0)->whereColumn('stock_qty', '<=', 'min_stock')->count(), 'bg-[#F1DCD0]', 'M12 3 2 20h20L12 3Zm0 6v5m0 3h.01'],
        ['Out of Stock', \App\Models\Product::where('stock_qty', 0)->count(), 'bg-[#F1DCD0] !text-[#CA4C44]', 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18ZM6 6l12 12'],
    ];
    $pills = ['In Stock' => 'bg-[#D0F1E6] text-[#1E3745]', 'Low Stock' => 'bg-[#F1DCD0] text-[#1E3745]', 'Out of Stock' => 'bg-[#CA4C44] text-white'];
@endphp

<div class="mb-5 grid grid-cols-2 gap-4 xl:grid-cols-4">
    @foreach ($kpis as [$title, $value, $color, $path])
        <div class="card flex items-center gap-4">
            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl text-[#1E3745] {{ $color }}">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $path }}"/></svg>
            </span>
            <div>
                <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">{{ $title }}</p>
                <p class="text-2xl font-bold tabular-nums">{{ number_format($value) }}</p>
            </div>
        </div>
    @endforeach
</div>

<form class="card mb-5 grid gap-3 md:grid-cols-[2fr_1fr_1fr_auto]">
    <input class="input" name="search" value="{{ request('search') }}" placeholder="Search name or SKU" aria-label="Search">
    <select class="input" name="category" aria-label="Category">
        <option value="">All categories</option>
        @foreach ($categories as $c) <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option> @endforeach
    </select>
    <select class="input" name="status" aria-label="Status">
        <option value="">Any status</option>
        @foreach (['in' => 'In Stock', 'low' => 'Low Stock', 'out' => 'Out of Stock'] as $value => $text)
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $text }}</option>
        @endforeach
    </select>
    <button class="btn">Filter</button>
</form>

<div class="card !p-0 overflow-hidden">
    <div class="flex items-center justify-between p-4">
        <h2 class="text-lg font-bold">Product list</h2>
        @if ($isAdmin) <a class="btn" href="{{ route('products.create') }}">Add product</a> @endif
    </div>
    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr><th>Image</th><th>Product</th><th>Category</th><th class="!text-right">Price</th><th class="!text-right">Stock</th><th>Status</th>
                    @if ($isAdmin) <th class="!text-right">Actions</th> @endif</tr>
            </thead>
            <tbody>
            @forelse ($products as $p)
                <tr class="hover:bg-slate-100 dark:hover:bg-slate-800/50">
                    <td class="!py-4">
                        @if ($p->image)
                            <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}" class="h-12 w-12 rounded-lg object-cover">
                        @else
                            <span class="grid h-12 w-12 place-items-center rounded-lg bg-slate-200 text-slate-600 dark:bg-slate-800 dark:text-slate-400" title="No image">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-label="No image"><path d="M4 4h16v16H4zM4 17l5-5 4 4 3-3 4 4M15 8h.01"/></svg>
                            </span>
                        @endif
                    </td>
                    <td><p class="font-bold">{{ $p->name }}</p><p class="text-sm text-slate-600 dark:text-slate-400">{{ $p->sku }}</p></td>
                    <td>{{ $p->category->name }}</td>
                    <td class="text-right">${{ number_format($p->unit_price, 2) }}</td>
                    <td class="text-right"><p class="font-bold">{{ $p->stock_qty }}</p><p class="text-sm text-slate-600 dark:text-slate-400">min {{ $p->min_stock }}</p></td>
                    <td><span class="whitespace-nowrap rounded-full px-3 py-1 text-sm font-bold {{ $pills[$p->status] }}">{{ $p->status }}</span></td>
                    @if ($isAdmin)
                        <td class="whitespace-nowrap text-right">
                            <a class="btn-plain" href="{{ route('products.edit', $p) }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 20h4L20 8l-4-4L4 16v4Z"/></svg>Edit
                            </a>
                            <form class="inline" method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="btn-plain text-[#CA4C44]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3m-9 0 1 13h10l1-13"/></svg>Delete
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="7">No products match. Clear the filters and try again.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
