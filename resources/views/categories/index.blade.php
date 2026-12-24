@extends('layouts.app')
@section('title', 'Categories')
@section('content')
<h1>Categories</h1>
<form method="POST" action="{{ route('categories.store') }}" class="mb-4 flex max-w-xl gap-2">
    @csrf <input class="input" name="name" placeholder="New category name" required><button class="btn whitespace-nowrap">Add category</button>
</form>
<div class="card max-w-xl space-y-2">
    @foreach ($categories as $c)
        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('categories.update', $c) }}" class="flex flex-1 gap-2">
                @csrf @method('PUT') <input class="input" name="name" value="{{ $c->name }}" required><button class="btn-plain">Save</button>
            </form>
            <span>{{ $c->products_count }} items</span>
            <form method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button class="btn-plain">Delete</button></form>
        </div>
    @endforeach
</div>
@endsection
