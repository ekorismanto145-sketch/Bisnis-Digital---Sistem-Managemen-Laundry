@extends('layouts.app')

@section('title', 'Laporan Keuangan - RAVF EcoSmart Laundry')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 no-print">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">Rekapitulasi Keuangan</span>
            <h1 class="text-2xl font-bold text-slate-900">Laporan Keuangan & Pendapatan</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.laporan.csv') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-4 py-2 rounded-xl text-sm transition">
                Export Excel (CSV)
            </a>
            <button onclick="window.print()" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold px-4 py-2 rounded-xl text-sm transition cursor-pointer">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <div class="flex gap-2 no-print">
        @foreach(['mingguan' => 'Rekap Mingguan', 'bulanan' => 'Rekap Bulanan', 'tahunan' => 'Rekap Tahunan'] as $key => $label)
            <a href="{{ route('admin.laporan', ['periode' => $key]) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ $periode === $key ? 'bg-cyan-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500">Total Transaksi</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalTransaksi }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500">Total Omset</p>
            <p class="text-2xl font-extrabold text-cyan-600 mt-1">Rp {{ number_format($totalOmset, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500">Terbayar Lunas</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($terbayarLunas, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500">Piutang (Belum Lunas)</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">Rp {{ number_format($piutang, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm overflow-x-auto">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Rincian Transaksi ({{ ucfirst($periode) }})</h2>
        @if($transactions->isEmpty())
            <p class="text-sm text-slate-500">Belum ada transaksi pada periode ini.</p>
        @else
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="py-2 pr-3">Tanggal</th>
                        <th class="py-2 pr-3">Kode Nota</th>
                        <th class="py-2 pr-3">Pelanggan</th>
                        <th class="py-2 pr-3">Layanan</th>
                        <th class="py-2 pr-3">Status Bayar</th>
                        <th class="py-2">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($transactions as $t)
                        <tr>
                            <td class="py-2.5 pr-3 text-slate-500">{{ $t->created_at->format('d/m/Y') }}</td>
                            <td class="py-2.5 pr-3 font-semibold text-cyan-700">{{ $t->invoice_code }}</td>
                            <td class="py-2.5 pr-3">{{ $t->customer_name }}</td>
                            <td class="py-2.5 pr-3">{{ $t->service?->name }} ({{ $t->weight }} Kg)</td>
                            <td class="py-2.5 pr-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $t->payment_status === 'Lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $t->payment_status }}
                                </span>
                            </td>
                            <td class="py-2.5 font-semibold">Rp {{ number_format($t->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
