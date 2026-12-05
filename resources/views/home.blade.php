@extends('layouts.app')

@section('title', 'RAVF EcoSmart Laundry - Beranda')

@section('content')
<div class="space-y-10">
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-slate-900 via-slate-800 to-cyan-950 text-white rounded-2xl p-6 sm:p-10 shadow-lg">
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <span class="inline-block bg-cyan-500/20 text-cyan-300 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                    Layanan Laundry Terpercaya & Antar-Jemput
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight">
                    Laundry Rapi, Poin Melimpah.
                </h1>
                <p class="text-slate-300 text-sm sm:text-base">
                    Pesan laundry online dari rumah dengan layanan Antar-Jemput atau Drop-Point.
                    Kumpulkan 10 poin untuk dapatkan Gratis 1 Kg!
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    @auth
                        <a href="{{ route('transactions.create') }}" class="bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-semibold px-5 py-2.5 rounded-xl transition">
                            Booking Laundry Sekarang
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-semibold px-5 py-2.5 rounded-xl transition">
                            Masuk / Booking Sekarang
                        </a>
                    @endauth
                    <a href="#layanan" class="bg-white/10 hover:bg-white/20 text-white font-medium px-5 py-2.5 rounded-xl transition">
                        Lihat Tarif Paket
                    </a>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-5 space-y-3">
                <h2 class="font-bold text-lg text-cyan-300">Keuntungan Member EcoSmart Laundry</h2>
                <ul class="space-y-2.5 text-sm text-slate-200">
                    <li class="flex items-start gap-2">
                        <span class="text-cyan-400 font-bold">1.</span>
                        <span><strong>Dapatkan Poin:</strong> Setiap transaksi kelipatan Rp 5.000 mendapatkan +1 Poin Member.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-cyan-400 font-bold">2.</span>
                        <span><strong>Free 1 Kg Cucian:</strong> Setiap 10 Poin dapat ditukar dengan Gratis 1 Kg saat checkout.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-cyan-400 font-bold">3.</span>
                        <span><strong>Antar-Jemput Praktis:</strong> Bebas pilih jadwal pickup tanpa ribet keluar rumah.</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Pelacakan Pesanan -->
    <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <h2 class="text-xl font-bold text-slate-900 mb-1">Lacak Status Cucian Anda</h2>
        <p class="text-sm text-slate-500 mb-4">Cari berdasarkan kode nota (contoh: RAVF-20261205-001), nama pelanggan, atau nomor HP.</p>

        <form action="{{ auth()->check() ? route('home') : route('login') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <input
                type="text"
                name="q"
                value="{{ $trackingQuery }}"
                placeholder="Masukkan kode nota, nama, atau no HP..."
                class="flex-1 rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
            >
            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold px-6 py-2.5 rounded-xl text-sm transition cursor-pointer">
                {{ auth()->check() ? 'Lacak Pesanan' : 'Masuk untuk Lacak Pesanan' }}
            </button>
        </form>

        @if($trackingQuery !== '')
            <div class="mt-5">
                @if($trackedOrders->isEmpty())
                    <p class="text-sm text-rose-600 bg-rose-50 border border-rose-200 rounded-xl p-3">
                        Pesanan dengan kata kunci "<strong>{{ $trackingQuery }}</strong>" tidak ditemukan.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="py-2 pr-4">Kode Nota</th>
                                    <th class="py-2 pr-4">Pelanggan</th>
                                    <th class="py-2 pr-4">Layanan</th>
                                    <th class="py-2 pr-4">Berat</th>
                                    <th class="py-2 pr-4">Total</th>
                                    <th class="py-2 pr-4">Status Cucian</th>
                                    <th class="py-2">Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($trackedOrders as $order)
                                    <tr>
                                        <td class="py-2.5 pr-4 font-semibold text-cyan-700">{{ $order->invoice_code }}</td>
                                        <td class="py-2.5 pr-4">{{ $order->customer_name }}</td>
                                        <td class="py-2.5 pr-4">{{ $order->service?->name }}</td>
                                        <td class="py-2.5 pr-4">{{ $order->weight }} Kg</td>
                                        <td class="py-2.5 pr-4">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td class="py-2.5 pr-4">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-cyan-100 text-cyan-800">
                                                {{ $order->laundry_status }}
                                            </span>
                                        </td>
                                        <td class="py-2.5">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $order->payment_status === 'Lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                {{ $order->payment_status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif
    </section>

    <!-- Daftar Layanan -->
    <section id="layanan" class="space-y-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">Tarif Transparan</span>
            <h2 class="text-2xl font-bold text-slate-900">Pilihan Layanan Laundry Kami</h2>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($services as $service)
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-lg text-slate-900">{{ $service->name }}</h3>
                        <p class="text-2xl font-extrabold text-cyan-600 mt-1">
                            Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}
                            <span class="text-xs font-normal text-slate-500">/ {{ $service->unit }}</span>
                        </p>
                        <p class="text-sm text-slate-600 mt-2">{{ $service->description }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
                        Estimasi: <strong>{{ $service->estimated_duration }}</strong>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Ulasan Pelanggan -->
    <section class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">Ulasan Aktual</span>
                <h2 class="text-xl font-bold text-slate-900">Apa Kata Pelanggan Kami?</h2>
            </div>
            <div class="text-right">
                <span class="text-2xl font-extrabold text-amber-500">{{ number_format($avgRating, 1) }}</span>
                <span class="text-sm text-slate-500">/ 5.0</span>
            </div>
        </div>

        @if($reviews->isEmpty())
            <p class="text-sm text-slate-500">Belum ada ulasan. Jadilah yang pertama memberikan rating!</p>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($reviews as $review)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-sm text-slate-900">{{ $review->user?->name ?? 'Pelanggan' }}</span>
                            <span class="text-amber-500 text-xs font-bold">{{ $review->rating }} / 5</span>
                        </div>
                        <p class="text-sm text-slate-600">"{{ $review->comment }}"</p>
                        @if($review->photo)
                            <img src="{{ asset($review->photo) }}" alt="Foto Ulasan" class="w-full h-36 object-cover rounded-lg border border-slate-200 mt-2">
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
