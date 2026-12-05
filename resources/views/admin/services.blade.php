@extends('layouts.app')

@section('title', 'Kelola Layanan - EcoSmart Laundry')

@section('content')
<div class="space-y-6">
    <div>
        <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">Panel Administrator</span>
        <h1 class="text-2xl font-bold text-slate-900">Kelola Paket Layanan Laundry</h1>
    </div>

    <section class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-5">
        <h2 class="text-sm font-bold uppercase text-slate-700">Tambah Layanan Baru</h2>
        <form action="{{ route('admin.services.store') }}" method="POST" class="grid sm:grid-cols-5 gap-3">
            @csrf
            <input type="text" name="name" placeholder="Nama Layanan" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="number" name="price_per_kg" placeholder="Harga/Kg" min="1000" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="text" name="unit" value="Kg" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="text" name="estimated_duration" placeholder="Estimasi (2 Hari)" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="bg-cyan-600 hover:bg-cyan-500 text-white font-semibold rounded-xl px-4 py-2 text-sm cursor-pointer">
                + Tambah
            </button>
        </form>

        <div class="overflow-x-auto pt-2">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="py-2 pr-2">Nama Layanan</th>
                        <th class="py-2 pr-2">Tarif (Rp)</th>
                        <th class="py-2 pr-2">Satuan</th>
                        <th class="py-2 pr-2">Estimasi</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($services as $s)
                        <tr>
                            <form action="{{ route('admin.services.update', $s) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <td class="py-2.5 pr-2">
                                    <input type="text" name="name" value="{{ $s->name }}" required class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm font-semibold">
                                </td>
                                <td class="py-2.5 pr-2">
                                    <input type="number" name="price_per_kg" value="{{ $s->price_per_kg }}" min="1000" required class="w-28 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                                </td>
                                <td class="py-2.5 pr-2">
                                    <input type="text" name="unit" value="{{ $s->unit }}" required class="w-20 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                                </td>
                                <td class="py-2.5 pr-2">
                                    <input type="text" name="estimated_duration" value="{{ $s->estimated_duration }}" required class="w-28 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                                </td>
                                <td class="py-2.5">
                                    <div class="flex items-center gap-2">
                                        <button type="submit" class="bg-cyan-600 hover:bg-cyan-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer">
                                            Simpan
                                        </button>
                            </form>
                                        <form action="{{ route('admin.services.delete', $s) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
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
