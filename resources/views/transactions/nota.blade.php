@extends('layouts.app')

@section('title', 'Nota ' . $transaction->invoice_code . ' - RAVF EcoSmart Laundry')

@section('content')
<div class="max-w-lg mx-auto space-y-4">
    <div class="flex items-center justify-between no-print">
        <a href="{{ route('dashboard') }}" class="text-sm text-slate-600 hover:text-slate-900 font-medium">&larr; Kembali ke Dashboard</a>
        <button onclick="window.print()" class="bg-cyan-600 hover:bg-cyan-500 text-white font-semibold px-4 py-2 rounded-xl text-sm cursor-pointer">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-5">
        <div class="text-center border-b border-dashed border-slate-300 pb-4">
            <h1 class="text-xl font-extrabold tracking-wide text-slate-900">ECOSMART LAUNDRY</h1>
            <p class="text-xs text-slate-500">Clean, Fresh & Professional Laundry Service</p>
            <p class="text-xs text-slate-500">Jl. Raya Telang, Universitas Trunojoyo Madura</p>
        </div>

        <div class="text-sm space-y-1.5 border-b border-dashed border-slate-300 pb-4">
            <div class="flex justify-between">
                <span class="text-slate-500">No. Nota</span>
                <span class="font-bold text-slate-900">{{ $transaction->invoice_code }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Tanggal Order</span>
                <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Pelanggan</span>
                <span class="font-semibold">{{ $transaction->customer_name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">No. HP</span>
                <span>{{ $transaction->customer_phone }}</span>
            </div>
        </div>

        <div class="text-sm space-y-1.5 border-b border-dashed border-slate-300 pb-4">
            <div class="flex justify-between font-semibold">
                <span>{{ $transaction->service?->name }} ({{ $transaction->weight }} Kg)</span>
                <span>Rp {{ number_format($transaction->weight * ($transaction->service?->price_per_kg ?? 0), 0, ',', '.') }}</span>
            </div>
            @if($transaction->express_fee > 0)
                <div class="flex justify-between text-slate-600">
                    <span>Biaya Express Kilat</span>
                    <span>Rp {{ number_format($transaction->express_fee, 0, ',', '.') }}</span>
                </div>
            @endif
            @if($transaction->delivery_fee > 0)
                <div class="flex justify-between text-slate-600">
                    <span>Biaya Antar-Jemput</span>
                    <span>Rp {{ number_format($transaction->delivery_fee, 0, ',', '.') }}</span>
                </div>
            @endif
            @if($transaction->points_discount > 0)
                <div class="flex justify-between text-emerald-600">
                    <span>Diskon Poin ({{ $transaction->points_used }} Poin)</span>
                    <span>-Rp {{ number_format($transaction->points_discount, 0, ',', '.') }}</span>
                </div>
            @endif
            @if($transaction->voucher_discount > 0)
                <div class="flex justify-between text-emerald-600">
                    <span>Voucher ({{ $transaction->voucher_code }})</span>
                    <span>-Rp {{ number_format($transaction->voucher_discount, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <div class="space-y-1.5 text-sm">
            <div class="flex justify-between text-lg font-extrabold text-slate-900">
                <span>TOTAL HARGA</span>
                <span>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Metode Bayar</span>
                <span class="uppercase font-semibold">{{ $transaction->payment_method }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Status Pembayaran</span>
                <span class="font-bold {{ $transaction->payment_status === 'Lunas' ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ $transaction->payment_status }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Status Cucian</span>
                <span class="font-bold text-cyan-700">{{ $transaction->laundry_status }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Estimasi Selesai</span>
                <span>{{ $transaction->estimated_finish?->format('d M Y') ?? '-' }}</span>
            </div>
            @if($transaction->payment_proof)
                <div class="pt-3 border-t border-dashed border-slate-300">
                    <span class="text-slate-500 block mb-1.5">Bukti Pembayaran</span>
                    <img src="{{ asset($transaction->payment_proof) }}" alt="Bukti Pembayaran" class="w-40 rounded-lg border border-slate-200">
                </div>
            @endif
        </div>

        <div class="text-center pt-4 border-t border-dashed border-slate-300 text-xs text-slate-500">
            Terima kasih atas kepercayaan Anda!
        </div>
    </div>
</div>
@endsection
