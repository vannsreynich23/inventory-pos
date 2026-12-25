<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Mini-POS</title>
    <script>
        // Applied before anything is drawn. Light is the default.
        try { if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}
    </script>
    <style>html { background: #F6FAFD; } html.dark { background: #121212; }</style>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: {
                fontFamily: { sans: ['Nunito', 'Arial', 'sans-serif'] },
                // "blue" and "slate" are remapped so your other pages pick up the new palette
                colors: {
                    blue: { 100: '#D0F1E6', 300: '#84B8A7', 700: '#265166', 800: '#1E3745' },
                    slate: { 100: '#F6FAFD', 200: '#E3ECF2', 300: '#C4CED3', 400: '#9FB0BA', 600: '#547C90',
                             700: '#2D4A5A', 800: '#27343B', 900: '#1B2327', 950: '#121212' },
                },
            } },
        };
    </script>
    <style type="text/tailwindcss">
        .btn { @apply inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2 font-bold text-white hover:bg-blue-800 disabled:opacity-40 dark:bg-[#2D6079] dark:hover:bg-[#193A4A]; }
        .btn-plain { @apply inline-flex items-center gap-1.5 rounded-xl border border-slate-300 px-3 py-1.5 font-semibold hover:bg-slate-200 dark:border-slate-700 dark:hover:bg-slate-800; }
        .input { @apply w-full rounded-xl border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950; }
        .card { @apply rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900; }
        table { @apply w-full text-left tabular-nums; }
        th, td { @apply border-b border-slate-200 px-4 py-3 dark:border-slate-800; }
        th { @apply bg-slate-100 text-sm font-bold text-slate-600 dark:bg-slate-800 dark:text-slate-300; }
        label { @apply mb-1 block font-bold; }
        h1 { @apply mb-4 text-2xl font-bold; }
        /* The header bar already shows the title */
        main > h1, main > div.flex > h1 { @apply sr-only; }
        main > div.flex > .btn { @apply ml-auto; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-[#1E3745] dark:bg-slate-950 dark:text-slate-300">
@auth
    @php
        $role = auth()->user()->isAdmin() ? 'Admin' : 'Staff';
        // [route, active pattern, label, SVG path]
        $nav = [
            ['pos.index', 'pos.*', 'Sell / POS', 'M3 3h2l2.4 12h10.2L20 7H6M9 20h.01M17 20h.01'],
            ['products.index', 'products.*', 'Products', 'M21 8 12 3 3 8v8l9 5 9-5V8ZM3 8l9 5 9-5M12 13v8'],
            ['stock.create', 'stock.create', 'Stock In', 'M12 3v12m-5-5 5 5 5-5M4 21h16'],
            ['stock.history', 'stock.history', 'Movements', 'M7 4 3 8l4 4M3 8h14M17 12l4 4-4 4M21 16H7'],
            ['orders.index', 'orders.*', 'Orders', 'M6 3h12v18l-3-2-3 2-3-2-3 2V3Zm3 5h6m-6 4h6'],
            ['users.index', 'users.*', 'Users', 'M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM2 21v-2a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v2M16 3.5a4 4 0 0 1 0 7.5M18 14a5 5 0 0 1 4 5v2'],

        ];
        if (auth()->user()->isAdmin()) {
            $nav[] = ['categories.index', 'categories.*', 'Categories', 'M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z'];
            $nav[] = ['settings.index', 'settings.*', 'Settings', 'M10.3 3h3.4l.5 2.4 1.6.9 2.3-.8 1.7 3-1.8 1.6v1.8l1.8 1.6-1.7 3-2.3-.8-1.6.9-.5 2.4h-3.4l-.5-2.4-1.6-.9-2.3.8-1.7-3 1.8-1.6v-1.8L4.2 8.5l1.7-3 2.3.8 1.6-.9.5-2.4ZM15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z'];
            }   

    @endphp
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-20 flex w-60 -translate-x-full flex-col overflow-y-auto bg-[#265166] p-4 text-white transition-transform lg:translate-x-0 dark:bg-[#193A4A] print:hidden">
        <p class="px-2 text-2xl font-bold">Mini-POS</p>
        <div class="my-5 flex items-center gap-3 rounded-2xl bg-white/10 p-3">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-[#D0F1E6] font-bold text-[#1E3745]">{{ $role === 'Admin' ? 'AD' : 'ST' }}</span>
            <span class="font-bold">{{ $role }}</span>
        </div>
        <nav class="space-y-1">
            @foreach ($nav as [$route, $pattern, $text, $path])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                   class="flex items-center gap-3 rounded-full px-4 py-2.5 font-semibold {{ $active ? 'bg-[#F6FAFD] text-[#265166]' : 'hover:bg-white/10' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $path }}"/></svg>
                    {{ $text }}
                </a>
            @endforeach
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-4">
            @csrf
            <button class="w-full rounded-full border border-white/30 px-4 py-2 font-bold hover:bg-white/10">Log out</button>
        </form>
    </aside>
@endauth

<div class="@auth lg:ml-60 print:ml-0 @endauth">
    <header class="flex flex-wrap items-center gap-3 border-b border-slate-200 bg-white px-5 py-3 dark:border-slate-800 dark:bg-slate-900 print:hidden">
        @auth <button type="button" class="btn-plain lg:hidden" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')">Menu</button> @endauth
        <p class="text-xl font-bold">@yield('title')</p>
        <span id="today" class="ml-auto hidden text-sm font-semibold text-slate-600 sm:inline dark:text-slate-400"></span>
        <button type="button" id="theme" class="btn-plain ml-auto sm:ml-0"></button>
    </header>

    <main class="mx-auto max-w-7xl p-5">
        @if (session('success'))
            <p class="mb-4 rounded-xl bg-[#D0F1E6] p-3 font-semibold text-[#1E3745] print:hidden">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-[#CA4C44] bg-[#F1DCD0] p-3 font-semibold text-[#1E3745]">
                @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif
        @yield('content')
    </main>
</div>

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
