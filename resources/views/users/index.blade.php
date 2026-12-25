@extends('layouts.app')
@section('title', 'Users')
@section('content')
@php $adding = ! old('_method'); // refill this form only after a failed "add" @endphp

<details class="card mb-4" @if ($errors->any() && $adding) open @endif>
    <summary class="cursor-pointer text-lg font-bold">Add user</summary>
    <form method="POST" action="{{ route('users.store') }}" class="mt-4 grid gap-3 md:grid-cols-2">
        @csrf
        <div><label>Name</label><input class="input" name="name" value="{{ $adding ? old('name') : '' }}" required></div>
        <div><label>Email</label><input class="input" type="email" name="email" value="{{ $adding ? old('email') : '' }}" required></div>
        <div><label>Password (at least 8 characters)</label><input class="input" type="password" name="password" minlength="8" autocomplete="new-password" required></div>
        <div><label>Role</label>
            <select class="input" name="role">
                <option value="staff">Staff</option>
                <option value="admin" @selected($adding && old('role') === 'admin')>Admin</option>
            </select>
        </div>
        <div><button class="btn">Create user</button></div>
    </form>
</details>

<div class="card overflow-x-auto !p-0">
    <table>
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr class="align-top">
                <td>
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#D0F1E6] font-bold text-[#1E3745]">{{ mb_strtoupper(mb_substr($u->name, 0, 2)) }}</span>
                        <span class="font-bold">{{ $u->name }}</span>
                    </div>
                </td>
                <td>{{ $u->email }}</td>
                <td><span class="rounded-full px-3 py-1 text-sm font-bold {{ $u->isAdmin() ? 'bg-[#265166] text-white' : 'bg-[#BACFDA] text-[#1E3745]' }}">{{ ucfirst($u->role) }}</span></td>
                <td>
                    <details>
                        <summary class="btn-plain cursor-pointer">Edit</summary>
                        <form method="POST" action="{{ route('users.update', $u) }}" class="mt-3 w-64 space-y-2">
                            @csrf @method('PUT')
                            <input class="input" name="name" value="{{ $u->name }}" aria-label="Name" required>
                            <input class="input" type="email" name="email" value="{{ $u->email }}" aria-label="Email" required>
                            <select class="input" name="role" aria-label="Role">
                                <option value="staff">Staff</option>
                                <option value="admin" @selected($u->isAdmin())>Admin</option>
                            </select>
                            <input class="input" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="New password (optional)" aria-label="New password">
                            <button class="btn">Save changes</button>
                        </form>
                    </details>
                    @if ($u->is(auth()->user()))
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Your account</p>
                    @else
                        <form method="POST" action="{{ route('users.destroy', $u) }}" class="mt-2" onsubmit="return confirm('Delete this user?')">
                            @csrf @method('DELETE')
                            <button class="btn-plain text-[#CA4C44]">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
