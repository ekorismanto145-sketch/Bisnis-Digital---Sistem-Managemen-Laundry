@extends('layouts.app')

@section('title', 'Dashboard - RAVF EcoSmart Laundry')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-slate-900 text-white rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-xs uppercase tracking-wider text-cyan-400 font-semibold">
                {{ $user->isStaff() ? 'Dashboard Operasional' : 'Portal Pelanggan' }}
            </span>
            <h1 class="text-2xl font-bold mt-1">Selamat Datang, {{ $user->name }}!</h1>
            <p class="text-sm text-slate-300">
                @if($user->isStaff())
                    Pantau antrean cucian aktif dan perbarui status pengerjaan secara real-time.
                @else
                    Pantau progres cucian Anda dan kumpulkan poin member.
                @endif
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if(!$user->isAdmin())
                <a href="{{ route('transactions.create') }}" class="bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-semibold px-4 py-2 rounded-xl text-sm transition">
                    + {{ $user->isKasir() ? 'Transaksi Baru' : 'Booking Layanan Baru' }}
                </a>
            @endif
            @if(!$user->isStaff())
                <span class="bg-amber-500/20 border border-amber-400/30 text-amber-300 font-semibold px-4 py-2 rounded-xl text-sm">
                    {{ $user->points }} Poin Member
                </span>
            @endif
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500">Menunggu</p>
            <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $waitingCount }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500">Dalam Proses</p>
            <p class="text-3xl font-extrabold text-cyan-600 mt-1">{{ $processCount }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500">Selesai / Siap Ambil</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $doneCount }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            @if($user->isStaff())
                <p class="text-xs font-semibold uppercase text-slate-500">Omset Hari Ini</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            @else
                <p class="text-xs font-semibold uppercase text-slate-500">Total Pesanan</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalOrders }}</p>
            @endif
        </div>
    </div>

    @if($user->isStaff())
        @if($user->isAdmin() && !empty($chartData))
            <!-- Grafik Penghasilan Admin -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Grafik Penghasilan (Lunas)</h2>
                        <p class="text-xs text-slate-500">Pantau tren pendapatan per hari, minggu, bulan, dan tahun.</p>
                    </div>
                    <div class="flex flex-wrap gap-2" id="chart-tabs">
                        <button type="button" onclick="switchChart('harian', this)" class="chart-tab px-3 py-1.5 rounded-xl text-xs font-semibold bg-cyan-600 text-white cursor-pointer">Per Hari</button>
                        <button type="button" onclick="switchChart('mingguan', this)" class="chart-tab px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">Per Minggu</button>
                        <button type="button" onclick="switchChart('bulanan', this)" class="chart-tab px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">Per Bulan</button>
                        <button type="button" onclick="switchChart('tahunan', this)" class="chart-tab px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">Per Tahun</button>
                    </div>
                </div>
                <div class="h-72">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const allChartData = @json($chartData);
                const ctx = document.getElementById('revenueChart').getContext('2d');
                let revenueChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: allChartData.harian.labels,
                        datasets: [{
                            label: 'Penghasilan (Rp)',
                            data: allChartData.harian.values,
                            backgroundColor: 'rgba(8, 145, 178, 0.8)',
                            borderColor: 'rgb(8, 145, 178)',
                            borderWidth: 1,
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: value => 'Rp ' + value.toLocaleString('id-ID')
                                }
                            }
                        }
                    }
                });

                function switchChart(period, btn) {
                    document.querySelectorAll('.chart-tab').forEach(b => {
                        b.classList.remove('bg-cyan-600', 'text-white');
                        b.classList.add('bg-slate-100', 'text-slate-700');
                    });
                    btn.classList.remove('bg-slate-100', 'text-slate-700');
                    btn.classList.add('bg-cyan-600', 'text-white');

                    revenueChart.data.labels = allChartData[period].labels;
                    revenueChart.data.datasets[0].data = allChartData[period].values;
                    revenueChart.update();
                }
            </script>
        @endif

        <!-- Antrean Aktif Staff / Admin -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900">Antrean Transaksi Aktif</h2>
                <a href="{{ route('transactions.history') }}" class="text-sm text-cyan-600 font-semibold hover:underline">Lihat Semua Riwayat</a>
            </div>

            @if($activeOrders->isEmpty())
                <p class="text-sm text-slate-500">Tidak ada antrean aktif saat ini.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500">
                                <th class="py-2 pr-3">Kode Nota</th>
                                <th class="py-2 pr-3">Pelanggan</th>
                                <th class="py-2 pr-3">Layanan</th>
                                <th class="py-2 pr-3">Total</th>
                                <th class="py-2 pr-3">Update Status & Bayar</th>
                                <th class="py-2">Nota</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($activeOrders as $order)
                                <tr>
                                    <td class="py-3 pr-3 font-semibold text-cyan-700">{{ $order->invoice_code }}</td>
                                    <td class="py-3 pr-3">{{ $order->customer_name }}</td>
                                    <td class="py-3 pr-3">{{ $order->service?->name }} ({{ $order->weight }} Kg)</td>
                                    <td class="py-3 pr-3 font-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td class="py-3 pr-3">
                                        <form action="{{ route('transactions.updateStatus', $order) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="laundry_status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                                @foreach(['Diterima', 'Dicuci', 'Disetrika', 'Selesai', 'Diambil'] as $st)
                                                    <option value="{{ $st }}" @selected($order->laundry_status === $st)>{{ $st }}</option>
                                                @endforeach
                                            </select>
                                            <select name="payment_status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                                <option value="Belum Lunas" @selected($order->payment_status === 'Belum Lunas')>Belum Lunas</option>
                                                <option value="Lunas" @selected($order->payment_status === 'Lunas')>Lunas</option>
                                            </select>
                                            <button type="submit" class="bg-slate-900 hover:bg-slate-700 text-white px-2.5 py-1 rounded-lg text-xs cursor-pointer">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-3">
                                        <a href="{{ route('transactions.nota', $order) }}" class="text-cyan-600 hover:underline font-medium text-xs">Lihat Nota</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @else
        <!-- Pelanggan: Ringkasan Pesanan & Form Ulasan -->
        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Ringkasan Pesanan Cucian Anda</h2>
                    <a href="{{ route('transactions.history') }}" class="text-sm text-cyan-600 font-semibold hover:underline">Lihat Semua</a>
                </div>

                @if($recentOrders->isEmpty())
                    <p class="text-sm text-slate-500">Anda belum memiliki pesanan. Yuk booking laundry sekarang!</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="py-2 pr-3">Kode Nota</th>
                                    <th class="py-2 pr-3">Layanan</th>
                                    <th class="py-2 pr-3">Total</th>
                                    <th class="py-2 pr-3">Status</th>
                                    <th class="py-2">Nota</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td class="py-2.5 pr-3 font-semibold text-cyan-700">{{ $order->invoice_code }}</td>
                                        <td class="py-2.5 pr-3">{{ $order->service?->name }} ({{ $order->weight }} Kg)</td>
                                        <td class="py-2.5 pr-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td class="py-2.5 pr-3">
                                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-cyan-100 text-cyan-800">
                                                {{ $order->laundry_status }}
                                            </span>
                                        </td>
                                        <td class="py-2.5">
                                            <a href="{{ route('transactions.nota', $order) }}" class="text-cyan-600 hover:underline text-xs font-semibold">Lihat</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900 mb-1">Beri Rating & Ulasan</h2>
                <p class="text-xs text-slate-500 mb-4">Ulasan Anda membantu kami meningkatkan kualitas layanan.</p>

                <form action="{{ route('reviews.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Pilih Rating</label>
                        <select name="rating" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <option value="5">5 - Sangat Puas</option>
                            <option value="4">4 - Puas</option>
                            <option value="3">3 - Cukup</option>
                            <option value="2">2 - Kurang</option>
                            <option value="1">1 - Kecewa</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Ulasan Anda</label>
                        <textarea name="comment" rows="3" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Tuliskan pengalaman Anda..."></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Foto Cucian (Opsional)</label>
                        <input type="file" name="photo" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100">
                    </div>
                    <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-semibold py-2 rounded-xl text-sm transition cursor-pointer">
                        Kirim Ulasan
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
