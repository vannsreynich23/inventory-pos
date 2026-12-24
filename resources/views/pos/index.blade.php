@extends('layouts.app')
@section('title', 'Sell')
@section('content')
@php
    $items = $products->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'sku' => $p->sku, 'price' => (float) $p->unit_price, 'stock' => $p->stock_qty])->values();
    $oldCart = old('items', []);
@endphp
<div class="grid gap-4 lg:grid-cols-2">
    <form method="POST" action="{{ route('pos.store') }}" id="sale" class="card self-start">
        @csrf
        <h1>Cart</h1>
        <div id="cart"></div>
        <dl class="my-4 grid grid-cols-2 gap-1 tabular-nums">
            <dt>Subtotal</dt><dd id="subtotal" class="text-right"></dd>
            <dt>VAT ({{ $vatRate }}%)</dt><dd id="vat" class="text-right"></dd>
            <dt class="text-2xl font-bold">Total</dt><dd id="total" class="text-right text-2xl font-bold"></dd>
        </dl>
        <button class="btn w-full text-lg" id="pay" disabled>Complete sale</button>
    </form>
    <section class="card">
        <input class="input mb-3" id="search" placeholder="Search name or SKU" autofocus>
        <div id="list"></div>
    </section>
</div>
<script>
const products = @js($items), vatRate = {{ $vatRate }}, cart = new Map();
const $ = id => document.getElementById(id);
const money = cents => '$' + (cents / 100).toFixed(2);

// Creates an element. textContent keeps product names safe from HTML injection.
function el(tag, text = '', cls = '') {
    const e = document.createElement(tag);
    e.textContent = text; e.className = cls;
    return e;
}
function setQty(p, qty) {
    qty = Math.min(qty, p.stock); // cannot exceed stock
    qty > 0 ? cart.set(p.id, qty) : cart.delete(p.id);
    render();
}
function button(text, action, cls = 'btn-plain') {
    const b = el('button', text, cls);
    b.type = 'button'; b.onclick = action;
    return b;
}
function render() {
    $('cart').replaceChildren();
    let subtotal = 0, i = 0;
    cart.forEach((qty, id) => {
        const p = products.find(x => x.id === id), line = Math.round(p.price * 100) * qty;
        subtotal += line;
        const row = el('div', '', 'flex items-center gap-2 border-b border-slate-200 py-2 dark:border-slate-800');
        row.append(el('span', p.name, 'flex-1'), button('-', () => setQty(p, qty - 1)), el('strong', qty),
            button('+', () => setQty(p, qty + 1)), el('span', money(line), 'w-20 text-right'));
        // Hidden fields are what Laravel receives
        for (const [key, value] of [['product_id', id], ['qty', qty]]) {
            const input = el('input');
            input.type = 'hidden'; input.name = `items[${i}][${key}]`; input.value = value;
            row.append(input);
        }
        $('cart').append(row); i++;
    });
    if (!cart.size) $('cart').append(el('p', 'Cart is empty. Add a product to start a sale.'));
    const vat = Math.round(subtotal * vatRate / 100);
    $('subtotal').textContent = money(subtotal);
    $('vat').textContent = money(vat);
    $('total').textContent = money(subtotal + vat);
    $('pay').disabled = !cart.size;
}
function renderList() {
    const term = $('search').value.toLowerCase();
    $('list').replaceChildren(...products.filter(p => (p.name + ' ' + p.sku).toLowerCase().includes(term)).map(p => {
        const row = el('div', '', 'flex items-center gap-2 border-b border-slate-200 py-2 dark:border-slate-800');
        const add = button(p.stock ? 'Add' : 'Out of stock', () => setQty(p, (cart.get(p.id) || 0) + 1), 'btn');
        add.disabled = !p.stock;
        row.append(el('span', `${p.name} (${p.stock} left)`, 'flex-1'), el('strong', money(Math.round(p.price * 100))), add);
        return row;
    }));
}
// Restore the cart if the server rejected the sale
Object.values(@js($oldCart)).forEach(line => {
    const p = products.find(x => x.id === Number(line.product_id));
    if (p && p.stock) cart.set(p.id, Math.min(Number(line.qty), p.stock));
});
$('search').oninput = renderList;
$('sale').onsubmit = () => $('pay').disabled = true; // stops double clicks
renderList(); render();
</script>
@endsection
