@extends('layouts.app')

@section('title', 'Kelola Voucher - EcoSmart Laundry')

@section('content')
<div class="space-y-6">
    <div>
        <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">Panel Administrator</span>
        <h1 class="text-2xl font-bold text-slate-900">Kelola Voucher & Promo</h1>
    </div>

    <section class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-5">
        <h2 class="text-sm font-bold uppercase text-slate-700">Buat Voucher Baru</h2>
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

        <div class="overflow-x-auto pt-2">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="py-2 pr-2">Kode Voucher</th>
                        <th class="py-2 pr-2">Diskon (%)</th>
                        <th class="py-2 pr-2">Min. Transaksi (Rp)</th>
                        <th class="py-2 pr-2">Kuota</th>
                        <th class="py-2 pr-2">Status</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($vouchers as $v)
                        <tr>
                            <form action="{{ route('admin.vouchers.update', $v) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <td class="py-2.5 pr-2">
                                    <input type="text" name="code" value="{{ $v->code }}" required class="w-32 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm font-bold text-cyan-700 uppercase">
                                </td>
                                <td class="py-2.5 pr-2">
                                    <input type="number" name="discount_percent" value="{{ $v->discount_percent }}" min="1" max="90" required class="w-20 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                                </td>
                                <td class="py-2.5 pr-2">
                                    <input type="number" name="min_transaction" value="{{ $v->min_transaction }}" min="0" required class="w-32 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                                </td>
                                <td class="py-2.5 pr-2">
                                    <input type="number" name="quota" value="{{ $v->quota }}" min="1" required class="w-20 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                                </td>
                                <td class="py-2.5 pr-2">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $v->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $v->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-2.5">
                                    <div class="flex items-center gap-2">
                                        <button type="submit" class="bg-cyan-600 hover:bg-cyan-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer">
                                            Simpan
                                        </button>
                            </form>
                                        <form action="{{ route('admin.vouchers.toggle', $v) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer">
                                                {{ $v->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.vouchers.delete', $v) }}" method="POST" onsubmit="return confirm('Hapus voucher ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-600 px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
