@extends('layouts.app')
@section('title', 'Settings')
@section('content')
<p class="mb-4 text-sm text-slate-600 dark:text-slate-400">Demo settings: saved until you log out. They do not change sales or stock behaviour yet.</p>

<form method="POST" action="{{ route('settings.update') }}" class="grid items-start gap-4 lg:grid-cols-2">
    @csrf @method('PUT')

    <section class="card grid gap-3 sm:grid-cols-2">
        <h2 class="text-lg font-bold sm:col-span-2">Store and POS</h2>
        @foreach ([
            'store_name' => ['Store name', 'text'], 'currency' => ['Currency label', 'text'],
            'vat_rate' => ['VAT rate (%)', 'number'], 'low_stock' => ['Low-stock threshold', 'number'],
            'receipt_header' => ['Receipt header', 'text'], 'receipt_footer' => ['Receipt footer', 'text'],
        ] as $name => [$text, $type])
            <div class="{{ str_starts_with($name, 'receipt') ? 'sm:col-span-2' : '' }}">
                <label for="{{ $name }}">{{ $text }}</label>
                <input class="input" id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $settings[$name]) }}"
                       @if ($type === 'number') min="0" step="{{ $name === 'vat_rate' ? '0.01' : '1' }}" @endif>
            </div>
        @endforeach
    </section>

    <div class="space-y-4">
        <section class="card space-y-3">
            <h2 class="text-lg font-bold">Stock and movement rules</h2>
            @foreach (['block_negative' => 'Block negative checkout', 'flag_low' => 'Auto-flag low stock'] as $name => $text)
                <label class="!mb-0 flex cursor-pointer items-center justify-between gap-3">
                    <span>{{ $text }}</span>
                    <input type="checkbox" name="{{ $name }}" value="1" class="peer sr-only" @checked($settings[$name])>
                    <span class="relative h-6 w-11 shrink-0 rounded-full bg-slate-300 after:absolute after:left-1 after:top-1 after:h-4 after:w-4 after:rounded-full after:bg-white after:transition-transform peer-checked:bg-[#265166] peer-checked:after:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-[#547C90] dark:bg-slate-700 dark:peer-checked:bg-[#84B8A7]"></span>
                </label>
            @endforeach
        </section>

        <section class="card !p-0 overflow-x-auto">
            <h2 class="p-4 text-lg font-bold">Roles and permissions (demo)</h2>
            <table>
                <thead><tr><th>Action</th><th>Admin</th><th>Staff</th></tr></thead>
                <tbody>
                    @foreach (['Sell and view orders' => 'Yes', 'Receive stock' => 'Yes', 'Adjust stock counts' => 'No', 'Manage products and categories' => 'No', 'Open settings' => 'No'] as $action => $staff)
                        <tr><td>{{ $action }}</td><td>Yes</td><td>{{ $staff }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>

    <div class="flex gap-2 lg:col-span-2">
        <button class="btn">Save settings</button>
        <button class="btn-plain" form="reset-form">Reset to defaults</button>
    </div>
</form>

<form id="reset-form" method="POST" action="{{ route('settings.reset') }}">@csrf @method('DELETE')</form>

<details class="card mt-4">
    <summary class="cursor-pointer font-bold">Design tokens (developer reference)</summary>
    <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
        @foreach (['Primary' => '#265166', 'Secondary' => '#547C90', 'Page background' => '#F6FAFD', 'Danger' => '#CA4C44', 'Dark surface' => '#121212', 'Dark teal' => '#193A4A', 'Font' => 'Nunito'] as $token => $value)
            <div class="flex justify-between"><dt>{{ $token }}</dt><dd><code>{{ $value }}</code></dd></div>
        @endforeach
    </dl>
</details>
@endsection
