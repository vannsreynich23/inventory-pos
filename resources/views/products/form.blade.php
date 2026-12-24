@extends('layouts.app')
@section('title', $product->exists ? 'Edit product' : 'Add product')
@section('content')
<h1>{{ $product->exists ? 'Edit product' : 'Add product' }}</h1>
<form method="POST" enctype="multipart/form-data" class="card max-w-xl space-y-3"
      action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
    @csrf
    @if ($product->exists) @method('PUT') @endif
    <div><label>SKU</label><input class="input" name="sku" value="{{ old('sku', $product->sku) }}" required></div>
    <div><label>Name</label><input class="input" name="name" value="{{ old('name', $product->name) }}" required></div>
    <div><label>Category</label>
        <select class="input" name="category_id" required>
            @foreach ($categories as $c) <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option> @endforeach
        </select>
    </div>
    <div><label>Unit price ($)</label><input class="input" type="number" step="0.01" min="0" name="unit_price" value="{{ old('unit_price', $product->unit_price) }}" required></div>
    <div><label>Low-stock alert at</label><input class="input" type="number" min="0" name="min_stock" value="{{ old('min_stock', $product->min_stock ?? 5) }}" required></div>
    <div><label>Image (max 2 MB)</label><input type="file" name="image" accept="image/*"></div>
    <button class="btn">Save product</button>
    <a class="btn-plain" href="{{ route('products.index') }}">Cancel</a>
</form>
@endsection
