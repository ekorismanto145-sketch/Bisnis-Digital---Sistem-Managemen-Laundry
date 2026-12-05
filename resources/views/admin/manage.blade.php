@extends('layouts.app')

@section('title', 'Kelola Layanan, Voucher & Staf - RAVF EcoSmart Laundry')

@section('content')
<div class="space-y-8">
    <div>
        <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">Panel Administrator</span>
        <h1 class="text-2xl font-bold text-slate-900">Kelola Layanan, Voucher & Staf</h1>
    </div>

    <!-- Kelola Layanan -->
    <section class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-slate-900">1. Paket Layanan Laundry</h2>
        <form action="{{ route('admin.services.store') }}" method="POST" class="grid sm:grid-cols-5 gap-3">
            @csrf
            <input type="text" name="name" placeholder="Nama Layanan" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="number" name="price_per_kg" placeholder="Harga/Kg" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="text" name="unit" value="Kg" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="text" name="estimated_duration" placeholder="Estimasi (2 Hari)" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="bg-cyan-600 hover:bg-cyan-500 text-white font-semibold rounded-xl px-4 py-2 text-sm cursor-pointer">
                + Tambah
            </button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="py-2">Layanan</th>
                        <th class="py-2">Tarif</th>
                        <th class="py-2">Estimasi</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($services as $s)
                        <tr>
                            <td class="py-2.5 font-semibold">{{ $s->name }}</td>
                            <td class="py-2.5">Rp {{ number_format($s->price_per_kg, 0, ',', '.') }} / {{ $s->unit }}</td>
                            <td class="py-2.5">{{ $s->estimated_duration }}</td>
                            <td class="py-2.5">
                                <form action="{{ route('admin.services.delete', $s) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline text-xs font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- Kelola Voucher -->
    <section class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-slate-900">2. Kelola Voucher & Promo</h2>
        <form action="{{ route('admin.vouchers.store') }}" method="POST" class="grid sm:grid-cols-5 gap-3">
            @csrf
            <input type="text" name="code" placeholder="Kode (HEMAT10)" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm uppercase">
            <input type="number" name="discount_percent" placeholder="Diskon (%)" min="1" max="90" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="number" name="min_transaction" placeholder="Min Transaksi (Rp)" min="0" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="number" name="quota" placeholder="Kuota" min="1" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="bg-cyan-600 hover:bg-cyan-500 text-white font-semibold rounded-xl px-4 py-2 text-sm cursor-pointer">
                + Simpan Voucher
            </button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="py-2">Kode</th>
                        <th class="py-2">Diskon</th>
                        <th class="py-2">Min. Transaksi</th>
                        <th class="py-2">Kuota</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($vouchers as $v)
                        <tr>
                            <td class="py-2.5 font-bold text-cyan-700">{{ $v->code }}</td>
                            <td class="py-2.5">{{ $v->discount_percent }}%</td>
                            <td class="py-2.5">Rp {{ number_format($v->min_transaction, 0, ',', '.') }}</td>
                            <td class="py-2.5">{{ $v->quota }}x</td>
                            <td class="py-2.5">
                                <form action="{{ route('admin.vouchers.delete', $v) }}" method="POST" onsubmit="return confirm('Hapus voucher ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline text-xs font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- Kelola Staf & Pelanggan -->
    <section class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-slate-900">3. Kelola Staf & Pelanggan</h2>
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
                        <th class="py-2">Role</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($staffs->merge($customers) as $u)
                        <tr>
                            <td class="py-2.5 font-semibold">{{ $u->name }}</td>
                            <td class="py-2.5">{{ $u->username }}</td>
                            <td class="py-2.5 uppercase text-xs font-bold">{{ $u->role }}</td>
                            <td class="py-2.5">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $u->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-2.5">
                                <form action="{{ route('admin.users.toggle', $u) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-cyan-600 hover:underline text-xs font-semibold cursor-pointer">
                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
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
