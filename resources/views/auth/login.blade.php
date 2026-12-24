@extends('layouts.app')
@section('title', 'Log in')
@section('content')
<form method="POST" action="{{ route('login') }}" class="card mx-auto mt-10 max-w-sm space-y-4">
    @csrf
    <h1>Log in</h1>
    <div><label for="email">Email</label><input class="input" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus></div>
    <div><label for="password">Password</label><input class="input" type="password" id="password" name="password" required></div>
    <button class="btn w-full">Log in</button>
</form>@extends('layouts.app')
@section('title', 'Log in')
@section('content')
@php
    // [title, description, SVG path] for each feature card
    $features = [
        ['Quick sales', 'Build a cart, add VAT and print a receipt.',
            'M3 3h2l2.4 12h10.2L20 7H6M9 20h.01M17 20h.01'],
        ['Stock alerts', 'See low and out-of-stock products clearly.',
            'M12 3 2 20h20L12 3Zm0 6v5m0 3h.01'],
        ['Movement history', 'Track who changed stock, and when.',
            'M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
    ];
@endphp

<div class="grid items-stretch gap-6 lg:min-h-[calc(100vh-8rem)] lg:grid-cols-2">
    {{-- Left: system introduction --}}
    <section class="flex flex-col justify-center rounded-lg bg-blue-700 p-6 text-white sm:p-10">
        <h1 class="!mb-3 !text-3xl sm:!text-4xl">Inventory and Mini-POS</h1>
        <p class="mb-8 max-w-md text-lg text-blue-100">
            Manage products, receive stock and record sales in one place.
        </p>

        <ul class="space-y-3">
            @foreach ($features as [$title, $text, $icon])
                <li class="flex items-center gap-4 rounded-md bg-white p-3 text-slate-900 dark:bg-slate-900 dark:text-slate-100">
                    <svg class="h-7 w-7 shrink-0 text-blue-700 dark:text-blue-300" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="{{ $icon }}" />
                    </svg>
                    <div>
                        <h2 class="font-bold">{{ $title }}</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300">{{ $text }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Right: login card (same action and field names as before) --}}
    <section class="flex items-center justify-center py-4">
        <form method="POST" action="{{ route('login') }}" class="card w-full max-w-sm space-y-4 !p-8">
            @csrf
            <h2 class="text-2xl font-bold">Log in</h2>
            <p class="text-slate-600 dark:text-slate-300">Use your admin or staff account.</p>

            <div>
                <label for="email">Email</label>
                <input class="input" type="email" id="email" name="email" value="{{ old('email') }}"
                       autocomplete="username" required autofocus>
            </div>
            <div>
                <label for="password">Password</label>
                <input class="input" type="password" id="password" name="password"
                       autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn w-full">Log in</button>
        </form>
    </section>
</div>
@endsection

@endsection
