@extends('layouts.app')
@section('title', 'Stock In')
@section('content')
<h1>Stock In / Adjustment</h1>
<form method="POST" action="{{ route('stock.store') }}" class="card max-w-xl space-y-3">
    @csrf
    <div><label>Product</label>
        <select class="input" name="product_id" required>
            <option value="">Choose a product</option>
            @foreach ($products as $p) <option value="{{ $p->id }}" @selected(old('product_id') == $p->id)>{{ $p->sku }} - {{ $p->name }} (now {{ $p->stock_qty }})</option> @endforeach
        </select>
    </div>
    <div><label>Action</label>
        <select class="input" name="mode">
            <option value="in">Receive stock (adds the quantity)</option>
            @if (auth()->user()->isAdmin()) <option value="adjust" @selected(old('mode') === 'adjust')>Adjust count (sets the new total)</option> @endif
        </select>
    </div>
    <div><label>Quantity</label><input class="input" type="number" min="0" name="qty" value="{{ old('qty') }}" required></div>
    <div><label>Supplier</label><input class="input" name="supplier" value="{{ old('supplier') }}"></div>
    <div><label>Note (required for adjustments)</label><input class="input" name="note" value="{{ old('note') }}"></div>
    <button class="btn">Update stock</button>
</form>
@endsection
