<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Mini-POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { fontFamily: { sans: ['"Atkinson Hyperlegible"', 'Arial', 'sans-serif'] } } } };
        // Runs before the page is drawn, so there is no flash. Light is the default.
        try { if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}
    </script>
    <style type="text/tailwindcss">
        .btn { @apply inline-block rounded-md bg-blue-700 px-4 py-2 font-bold text-white hover:bg-blue-800 disabled:opacity-40; }
        .btn-plain { @apply inline-block rounded-md border border-slate-400 px-3 py-1.5 hover:bg-slate-200 dark:border-slate-600 dark:hover:bg-slate-800; }
        .input { @apply w-full rounded-md border border-slate-400 bg-white px-3 py-2 dark:border-slate-600 dark:bg-slate-900; }
        .card { @apply rounded-lg border border-slate-300 bg-white p-4 dark:border-slate-700 dark:bg-slate-900; }
        table { @apply w-full text-left tabular-nums; }
        th, td { @apply border-b border-slate-200 px-3 py-2 dark:border-slate-800; }
        h1 { @apply mb-4 text-2xl font-bold; }
        label { @apply mb-1 block font-bold; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <nav class="border-b-4 border-blue-700 bg-white dark:bg-slate-900 print:hidden">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-4 p-3">
            <strong class="text-lg">Mini-POS</strong>
            @auth
                @foreach (['pos.index' => 'Sell', 'products.index' => 'Products', 'stock.create' => 'Stock In', 'stock.history' => 'Movements', 'orders.index' => 'Orders'] as $route => $label)
                    <a href="{{ route($route) }}" class="{{ request()->routeIs($route) ? 'font-bold text-blue-700 underline dark:text-blue-300' : '' }}">{{ $label }}</a>
                @endforeach
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'font-bold underline' : '' }}">Categories</a>
                @endif
            @endauth
            <div class="ml-auto flex items-center gap-3">
                <button type="button" id="theme" class="btn-plain"></button>
                @auth
                    <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-plain">Log out</button></form>
                @endauth
            </div>
        </div>
    </nav>
    <main class="mx-auto max-w-6xl p-4">
        @if (session('success'))
            <p class="mb-4 rounded-md border border-green-700 bg-green-100 p-3 text-green-900 dark:bg-green-950 dark:text-green-200 print:hidden">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-md border border-red-700 bg-red-100 p-3 text-red-900 dark:bg-red-950 dark:text-red-200">
                @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif
        @yield('content')
    </main>
    <script>
        const root = document.documentElement, themeBtn = document.getElementById('theme');
        const label = () => themeBtn.textContent = root.classList.contains('dark') ? 'Light mode' : 'Dark mode';
        themeBtn.onclick = () => {
            const dark = root.classList.toggle('dark');
            try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
            label();
        };
        label();
        // Always print in light colours
        let wasDark = false;
        onbeforeprint = () => { wasDark = root.classList.contains('dark'); root.classList.remove('dark'); };
        onafterprint = () => root.classList.toggle('dark', wasDark);
    </script>
</body>
</html>
