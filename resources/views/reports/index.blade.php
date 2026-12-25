@extends('layouts.app')
@section('title', 'Reports')
@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();
    $query = ['preset' => 'custom', 'from' => $filters['from']->format('Y-m-d'), 'to' => $filters['to']->format('Y-m-d'), 'category' => $filters['category']];
    $max = max(1, ...array_values($daily));
    $kpis = [
        [$filters['category'] ? 'Gross Revenue (before VAT)' : 'Gross Revenue (with VAT)', '$' . number_format($revenue, 2)],
        ['Orders', number_format($orderCount)],
        ['Units Sold', number_format($units)],
        $isAdmin ? ['Inventory Retail Value', '$' . number_format($valuation->sum('value'), 2)] : ['Low / Out of Stock', $watchlist->count()],
    ];
@endphp

@if ($failed)
    <p class="mb-4 rounded-xl bg-[#F1DCD0] p-3 font-semibold text-[#1E3745]">Some report data could not be loaded. Check storage/logs/laravel.log.</p>
@endif
<p class="mb-3 hidden font-bold print:block">Report: {{ $query['from'] }} to {{ $query['to'] }}</p>

<form class="card mb-4 flex flex-wrap items-end gap-2 print:hidden">
    <button name="preset" value="custom" class="sr-only" tabindex="-1">Apply</button>
    @foreach (['today' => 'Today', '7' => 'Last 7 days', '30' => 'Last 30 days'] as $value => $text)
        <button name="preset" value="{{ $value }}" class="{{ $filters['preset'] === (string) $value ? 'btn' : 'btn-plain' }}">{{ $text }}</button>
    @endforeach
    <div><label>From</label><input class="input" type="date" name="from" value="{{ $query['from'] }}"></div>
    <div><label>To</label><input class="input" type="date" name="to" value="{{ $query['to'] }}"></div>
    <div><label>Category</label>
        <select class="input" name="category">
            <option value="">All categories</option>
            @foreach ($categories as $c) <option value="{{ $c->id }}" @selected($filters['category'] == $c->id)>{{ $c->name }}</option> @endforeach
        </select>
    </div>
    <button class="btn" name="preset" value="custom">Apply</button>
    <a class="btn-plain" href="{{ route('reports.index') }}">Reset</a>
    <button type="button" class="btn-plain" onclick="window.print()">Print</button>
    @if ($isAdmin) <a class="btn-plain" href="{{ route('reports.export', $query) }}">Export CSV</a> @endif
</form>

<div class="mb-4 grid grid-cols-2 gap-4 lg:grid-cols-4 print:grid-cols-4">
    @foreach ($kpis as [$title, $value])
        <div class="card"><p class="text-sm font-semibold text-slate-600 dark:text-slate-400">{{ $title }}</p><p class="text-2xl font-bold tabular-nums">{{ $value }}</p></div>
    @endforeach
</div>

<div class="mb-4 grid gap-4 lg:grid-cols-3">
    <section class="card lg:col-span-2">
        <h2 class="mb-3 text-lg font-bold">Daily revenue</h2>
        @if ($orderCount)
            <p class="text-sm">Highest day: ${{ number_format($max, 2) }}</p>
            <svg viewBox="0 0 {{ count($daily) * 10 }} 100" preserveAspectRatio="none" class="h-48 w-full border-b border-slate-300" role="img" aria-label="Daily revenue chart">
                @foreach (array_values($daily) as $i => $amount)
                    <rect x="{{ $i * 10 + 1 }}" y="{{ 100 - $amount / $max * 100 }}" width="8" height="{{ $amount / $max * 100 }}" class="fill-[#265166] dark:fill-[#84B8A7]"><title>{{ array_keys($daily)[$i] }}: ${{ number_format($amount, 2) }}</title></rect>
                @endforeach
            </svg>
            <div class="flex justify-between text-sm"><span>{{ $query['from'] }}</span><span>{{ $query['to'] }}</span></div>
        @else
            <p>No sales in this date range.</p>
        @endif
    </section>
    <section class="card">
        <h2 class="mb-3 text-lg font-bold">Top selling products</h2>
        @forelse ($top as $item)
            <div class="flex justify-between gap-3 border-b border-slate-200 py-2 dark:border-slate-800">
                <span>{{ $item['name'] }}</span><span class="whitespace-nowrap text-right tabular-nums">{{ $item['units'] }} sold<br>${{ number_format($item['amount'], 2) }}</span>
            </div>
        @empty
            <p>No sales in this date range.</p>
        @endforelse
        <a class="btn-plain mt-3 print:hidden" href="{{ route('orders.index') }}">View orders</a>
    </section>
</div>

<div class="grid items-start gap-4 lg:grid-cols-3">
    <section class="card overflow-x-auto !p-0 {{ $isAdmin ? 'lg:col-span-2' : 'lg:col-span-3' }}">
        <h2 class="p-4 text-lg font-bold">Low and out-of-stock watchlist (current)</h2>
        <table>
            <thead><tr><th>Product</th><th class="!text-right">Stock</th><th class="!text-right">Minimum</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($watchlist as $p)
                <tr><td><a class="font-bold underline" href="{{ route('products.index', ['search' => $p->sku]) }}">{{ $p->name }}</a></td>
                    <td class="text-right">{{ $p->stock_qty }}</td><td class="text-right">{{ $p->min_stock }}</td>
                    <td><span class="whitespace-nowrap rounded-full px-3 py-1 text-sm font-bold {{ $p->stock_qty === 0 ? 'bg-[#CA4C44] text-white' : 'bg-[#F1DCD0] text-[#1E3745]' }} [print-color-adjust:exact]">{{ $p->status }}</span></td></tr>
            @empty
                <tr><td colspan="4">All products are above their minimum stock.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
    @if ($isAdmin)
        <section class="card overflow-x-auto !p-0">
            <h2 class="p-4 text-lg font-bold">Stock valuation (current)</h2>
            <table>
                <thead><tr><th>Category</th><th class="!text-right">Units</th><th class="!text-right">Retail value</th></tr></thead>
                <tbody>
                @forelse ($valuation as $name => $row)
                    <tr><td>{{ $name }}</td><td class="text-right">{{ $row['units'] }}</td><td class="text-right">${{ number_format($row['value'], 2) }}</td></tr>
                @empty
                    <tr><td colspan="3">No products found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </section>
    @endif
</div>
@endsection
