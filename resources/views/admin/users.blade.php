@extends('layouts.app')

@section('title', 'Kelola Staf & Pelanggan - EcoSmart Laundry')

@section('content')
<div class="space-y-8">
    <div>
        <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">Panel Administrator</span>
        <h1 class="text-2xl font-bold text-slate-900">Kelola Staf & Pelanggan</h1>
    </div>

    <!-- 1. Akun Admin (Terkunci) -->
    <section class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            <h2 class="text-lg font-bold text-slate-900">Administrator (Terkunci)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="py-2">Nama</th>
                        <th class="py-2">Username</th>
                        <th class="py-2">Role</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($admins as $a)
                        <tr>
                            <td class="py-2.5 font-semibold">{{ $a->name }}</td>
                            <td class="py-2.5">{{ $a->username }}</td>
                            <td class="py-2.5 uppercase text-xs font-bold text-cyan-700">{{ $a->role }}</td>
                            <td class="py-2.5">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700" title="Akun Admin terkunci dan tidak dapat dinonaktifkan">
                                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    Terkunci
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- 2. Kelola Staf / Kasir -->
    <section class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Staf & Kasir</h2>
        <form action="{{ route('admin.staff.store') }}" method="POST" class="grid sm:grid-cols-5 gap-3">
            @csrf
            <input type="text" name="name" placeholder="Nama Staf (min 4 huruf)" required minlength="4" pattern="[A-Za-z\s]+" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="text" name="username" placeholder="Username (min 4)" required minlength="4" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <select name="role" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="kasir">Kasir</option>
                <option value="admin">Admin</option>
            </select>
            <input type="password" name="password" placeholder="Password (min 8, huruf+angka)" required minlength="8" pattern="(?=.*[A-Za-z])(?=.*\d).+" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-xl px-4 py-2 text-sm cursor-pointer">
                + Tambah Staf
            </button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="py-2">Nama</th>
                        <th class="py-2">Username</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($kasirs as $k)
                        <tr>
                            <td class="py-2.5 font-semibold">{{ $k->name }}</td>
                            <td class="py-2.5">{{ $k->username }}</td>
                            <td class="py-2.5">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $k->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $k->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-2.5">
                                <form action="{{ route('admin.users.toggle', $k) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-cyan-600 hover:underline text-xs font-semibold cursor-pointer">
                                        {{ $k->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- 3. Data Pelanggan / Member -->
    <section class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Pelanggan / Member</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="py-2">Nama</th>
                        <th class="py-2">Username</th>
                        <th class="py-2">No. HP</th>
                        <th class="py-2">Poin</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($customers as $c)
                        <tr>
                            <td class="py-2.5 font-semibold">{{ $c->name }}</td>
                            <td class="py-2.5">{{ $c->username }}</td>
                            <td class="py-2.5">{{ $c->phone }}</td>
                            <td class="py-2.5 font-semibold text-amber-600">{{ $c->points }}</td>
                            <td class="py-2.5">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $c->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $c->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-2.5">
                                <form action="{{ route('admin.users.toggle', $c) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-cyan-600 hover:underline text-xs font-semibold cursor-pointer">
                                        {{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
