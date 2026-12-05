@extends('layouts.app')

@section('title', 'Riwayat Transaksi - RAVF EcoSmart Laundry')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Riwayat Transaksi Cucian</h1>
            <p class="text-sm text-slate-500">Daftar transaksi, status pengerjaan, dan akses cetak nota.</p>
        </div>
        <a href="{{ route('transactions.create') }}" class="bg-cyan-600 hover:bg-cyan-500 text-white font-semibold px-4 py-2 rounded-xl text-sm transition">
            + Transaksi Baru
        </a>
    </div>

    <form action="{{ route('transactions.history') }}" method="GET" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm grid sm:grid-cols-4 gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Dari Tanggal</label>
            <input type="date" name="dari" value="{{ request('dari') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Nota / Nama</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="RAVF-... atau nama" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2 px-4 rounded-xl text-sm cursor-pointer">
                Filter
            </button>
            <a href="{{ route('transactions.history') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold py-2 px-4 rounded-xl text-sm">
                Reset
            </a>
        </div>
    </form>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm overflow-x-auto">
        @if($transactions->isEmpty())
            <p class="text-sm text-slate-500">Belum ada data transaksi.</p>
        @else
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="py-2 pr-3">Kode Nota</th>
                        <th class="py-2 pr-3">Tanggal</th>
                        <th class="py-2 pr-3">Pelanggan</th>
                        <th class="py-2 pr-3">Layanan</th>
                        <th class="py-2 pr-3">Total & Bayar</th>
                        <th class="py-2 pr-3">Status Cucian</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($transactions as $trx)
                        <tr>
                            <td class="py-3 pr-3 font-semibold text-cyan-700">{{ $trx->invoice_code }}</td>
                            <td class="py-3 pr-3 text-slate-500">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 pr-3">{{ $trx->customer_name }}</td>
                            <td class="py-3 pr-3">{{ $trx->service?->name }} ({{ $trx->weight }} Kg)</td>
                            <td class="py-3 pr-3">
                                <div class="font-semibold">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</div>
                                <span class="text-xs {{ $trx->payment_status === 'Lunas' ? 'text-emerald-600' : 'text-amber-600' }}">
                                    {{ $trx->payment_status }} ({{ strtoupper($trx->payment_method) }})
                                </span>
                            </td>
                            <td class="py-3 pr-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-cyan-100 text-cyan-800">
                                    {{ $trx->laundry_status }}
                                </span>
                            </td>
                            <td class="py-3">
                                <a href="{{ route('transactions.nota', $trx) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-800 px-3 py-1 rounded-lg text-xs font-semibold">
                                    Nota
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
