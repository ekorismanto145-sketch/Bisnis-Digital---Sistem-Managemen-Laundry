@extends('layouts.app')

@section('title', 'Booking & Transaksi Laundry - RAVF EcoSmart Laundry')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
    <div class="mb-6">
        <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">
            {{ $user->isStaff() ? 'Kasir POS System' : 'Portal Booking Pelanggan' }}
        </span>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">
            {{ $user->isStaff() ? 'Input Transaksi & Timbangan Cucian' : 'Booking Layanan Laundry' }}
        </h1>
    </div>

    <form action="{{ route('transactions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        @if($user->isStaff())
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                <h2 class="font-semibold text-sm text-slate-800">Pilih Data Pelanggan (Otomatis dari Data Customer)</h2>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Member Terdaftar</label>
                    <select name="customer_id" id="customer_select" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}"
                                data-name="{{ $cust->name }}"
                                data-phone="{{ $cust->phone }}"
                                data-address="{{ $cust->address }}"
                                data-points="{{ $cust->points }}">
                                {{ $cust->name }} ({{ $cust->phone }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div id="customer_preview" class="hidden grid sm:grid-cols-3 gap-3 pt-2 border-t border-slate-200 text-xs">
                    <div>
                        <span class="text-slate-500 block">Nama Pelanggan</span>
                        <strong id="prev_name" class="text-slate-900"></strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block">No. HP / WhatsApp</span>
                        <strong id="prev_phone" class="text-slate-900"></strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Alamat</span>
                        <strong id="prev_address" class="text-slate-900"></strong>
                    </div>
                </div>
            </div>
        @else
            <div class="p-4 rounded-xl bg-cyan-50 border border-cyan-200 flex items-center justify-between">
                <div>
                    <p class="text-xs text-cyan-700 font-semibold uppercase">Pemesan (Akun Anda)</p>
                    <p class="font-bold text-slate-900">{{ $user->name }} ({{ $user->phone }})</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-cyan-700 font-semibold">Saldo Poin Member</p>
                    <p class="font-extrabold text-amber-600 text-lg">{{ $user->points }} Poin</p>
                </div>
            </div>
        @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Jenis Layanan</label>
                <select name="service_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    @foreach($services as $service)
                        <option value="{{ $service->id }}">
                            {{ $service->name }} - Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}/{{ $service->unit }} ({{ $service->estimated_duration }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Berat Cucian (Kg)</label>
                <input type="number" name="weight" step="0.5" min="0.5" value="1" required
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Kecepatan Proses</label>
                <select name="speed" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="reguler">Reguler (2-3 Hari) - Tanpa Biaya Tambahan</option>
                    <option value="express">Express Kilat (1 Hari) - +Rp 2.000/Kg</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Pengiriman & Antar-Jemput</label>
                <select name="delivery_type" id="delivery_type" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="drop_point">Drop Point Outlet (Antar ke Toko - Rp 0)</option>
                    <option value="antar_jemput">Antar-Jemput Kurir (Hitung Jarak dari UTM)</option>
                </select>
            </div>
        </div>

        <!-- Alamat & Peta Antar-Jemput -->
        <div id="delivery_map_section" class="hidden p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-semibold text-sm text-slate-800">Lokasi Penjemputan / Pengiriman</h3>
                    <p class="text-xs text-slate-500">Klik pada peta atau gunakan GPS untuk menentukan jarak dari UTM (Rp 5.000, +Rp 1.000 per km jika > 1 km).</p>
                </div>
                <button type="button" id="btn_my_location" class="bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg cursor-pointer shrink-0">
                    Gunakan Lokasi Saya
                </button>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat Lengkap</label>
                <textarea name="delivery_address" id="delivery_address" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Masukan Alamat Lengkap">{{ old('delivery_address', $user->address) }}</textarea>
            </div>

            <input type="hidden" name="distance_km" id="distance_km" value="0">
            <div id="laundry_map" class="w-full h-64 rounded-xl border border-slate-300 z-10"></div>
            <p class="text-xs text-slate-600">
                Jarak dari UTM: <strong id="distance_label">0 km</strong> &bull; Ongkir: <strong id="delivery_fee_label" class="text-cyan-700">Rp 5.000</strong>
            </p>
        </div>

        @if(!$user->isStaff() && $user->points >= 10)
            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 flex items-center gap-3">
                <input type="checkbox" name="use_points" value="1" id="use_points" class="rounded border-amber-400">
                <label for="use_points" class="text-sm text-amber-900">
                    <strong>Tukar 10 Poin Member</strong> untuk Gratis 1 Kg cucian!
                </label>
            </div>
        @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Pilih Voucher Promo (Opsional)</label>
                <select name="voucher_code" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">-- Tidak Pakai Voucher --</option>
                    @foreach($vouchers as $v)
                        <option value="{{ $v->code }}">
                            {{ $v->code }} - Diskon {{ $v->discount_percent }}% (Min. Rp {{ number_format($v->min_transaction, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Metode Pembayaran</label>
                <select name="payment_method" id="create_payment_method" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="cash">Cash di Outlet / Toko</option>
                    <option value="qris">QRIS</option>
                    <option value="transfer">Transfer Bank</option>
                </select>
            </div>
        </div>

        <div id="create_qris_box" class="hidden p-4 rounded-xl bg-slate-50 border border-slate-200 text-center space-y-2">
            <p class="text-xs font-bold uppercase text-slate-700">Scan QRIS - EcoSmart Laundry</p>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=ECOSMART-LAUNDRY-QRIS" alt="QRIS Code" class="mx-auto w-36 h-36 rounded-lg border border-slate-300 bg-white p-1">
            <p class="text-xs text-slate-500">Silakan scan kode QRIS di atas untuk melakukan pembayaran.</p>
        </div>

        <div id="create_transfer_box" class="hidden p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
            <p class="text-xs font-bold uppercase text-slate-700">Nomor Virtual Account (a.n. EcoSmart Laundry)</p>
            <div class="grid sm:grid-cols-2 gap-2 text-xs">
                <div class="p-2.5 rounded-lg bg-white border border-slate-200 flex justify-between">
                    <span class="font-bold text-blue-700">BCA VA</span>
                    <span class="font-mono font-semibold">8801 0812 3456 789</span>
                </div>
                <div class="p-2.5 rounded-lg bg-white border border-slate-200 flex justify-between">
                    <span class="font-bold text-indigo-700">BRI VA</span>
                    <span class="font-mono font-semibold">7702 0812 3456 789</span>
                </div>
                <div class="p-2.5 rounded-lg bg-white border border-slate-200 flex justify-between">
                    <span class="font-bold text-amber-600">Mandiri VA</span>
                    <span class="font-mono font-semibold">8903 0812 3456 789</span>
                </div>
                <div class="p-2.5 rounded-lg bg-white border border-slate-200 flex justify-between">
                    <span class="font-bold text-orange-600">BNI VA</span>
                    <span class="font-mono font-semibold">8810 0812 3456 789</span>
                </div>
            </div>
        </div>

        <div id="create_proof_box" class="hidden p-4 rounded-xl bg-emerald-50 border border-emerald-200 space-y-2">
            <label class="block text-xs font-bold uppercase text-emerald-800">Upload Foto / Bukti Pembayaran (Otomatis Lunas)</label>
            <input type="file" name="payment_proof" id="create_payment_proof" accept="image/*"
                class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500">
            <p class="text-xs text-emerald-700">Pembayaran non-cash otomatis berstatus <strong>Lunas</strong> setelah bukti diunggah.</p>
        </div>

        @if($user->isStaff())
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Status Pembayaran</label>
                <select name="payment_status" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="Belum Lunas">Belum Lunas</option>
                    <option value="Lunas">Lunas (Otomatis tambah poin member)</option>
                </select>
            </div>
        @endif

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Catatan Pesanan (Opsional)</label>
            <textarea name="notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Contoh: Pisahkan baju putih, jangan pakai pewangi menyengat"></textarea>
        </div>

        <div class="p-4 rounded-xl bg-slate-900 text-white space-y-2 text-sm">
            <div class="flex justify-between text-slate-300">
                <span>Subtotal Layanan</span>
                <span id="live-subtotal">Rp 0</span>
            </div>
            <div id="live-row-express" class="hidden flex justify-between text-slate-300">
                <span>Biaya Express Kilat</span>
                <span id="live-express">Rp 0</span>
            </div>
            <div id="live-row-delivery" class="hidden flex justify-between text-slate-300">
                <span>Biaya Antar-Jemput</span>
                <span id="live-delivery">Rp 0</span>
            </div>
            <div id="live-row-points" class="hidden flex justify-between text-emerald-400">
                <span>Diskon Poin Member (Gratis 1 Kg)</span>
                <span id="live-points">-Rp 0</span>
            </div>
            <div id="live-row-voucher" class="hidden flex justify-between text-emerald-400">
                <span>Diskon Voucher</span>
                <span id="live-voucher">-Rp 0</span>
            </div>
            <div class="pt-2 border-t border-slate-700 flex items-center justify-between">
                <span class="font-semibold text-slate-200">Total Bayar</span>
                <span id="live-total" class="text-xl font-extrabold text-cyan-400">Rp 0</span>
            </div>
        </div>

        <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-semibold py-3 rounded-xl transition cursor-pointer">
            Proses Booking & Simpan Transaksi
        </button>
    </form>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (function () {
        const prices = @json($services->pluck('price_per_kg', 'id'));
        const vouchers = @json($vouchers->keyBy('code'));
        const serviceEl = document.querySelector('select[name="service_id"]');
        const weightEl = document.querySelector('input[name="weight"]');
        const speedEl = document.querySelector('select[name="speed"]');
        const deliveryEl = document.getElementById('delivery_type');
        const distanceKmEl = document.getElementById('distance_km');
        const pointsEl = document.getElementById('use_points');
        const voucherEl = document.querySelector('select[name="voucher_code"]');

        function fmt(n) {
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
        }

        function getDeliveryFee() {
            if (deliveryEl.value !== 'antar_jemput') return 0;
            const km = Number(distanceKmEl.value || 0);
            const extraKm = km > 1 ? Math.ceil(km - 1) : 0;
            return 5000 + (extraKm * 1000);
        }

        function calcTotal() {
            const price = Number(prices[serviceEl.value] || 0);
            const weight = Math.max(0, Number(weightEl.value || 0));
            const subtotal = Math.round(weight * price);
            const express = speedEl.value === 'express' ? Math.round(weight * 2000) : 0;
            const delivery = getDeliveryFee();
            const pointsDisc = (pointsEl && pointsEl.checked) ? price : 0;
            const beforeVoucher = Math.max(0, (subtotal + express + delivery) - pointsDisc);

            let voucherDisc = 0;
            const vCode = voucherEl ? voucherEl.value : '';
            if (vCode && vouchers[vCode] && beforeVoucher >= vouchers[vCode].min_transaction) {
                voucherDisc = Math.round(beforeVoucher * (vouchers[vCode].discount_percent / 100));
            }

            const total = Math.max(0, beforeVoucher - voucherDisc);

            document.getElementById('live-subtotal').textContent = fmt(subtotal);
            document.getElementById('live-row-express').classList.toggle('hidden', express === 0);
            document.getElementById('live-express').textContent = fmt(express);
            document.getElementById('live-row-delivery').classList.toggle('hidden', delivery === 0);
            document.getElementById('live-delivery').textContent = fmt(delivery);
            document.getElementById('live-row-points').classList.toggle('hidden', pointsDisc === 0);
            document.getElementById('live-points').textContent = '-' + fmt(pointsDisc);
            document.getElementById('live-row-voucher').classList.toggle('hidden', voucherDisc === 0);
            document.getElementById('live-voucher').textContent = '-' + fmt(voucherDisc);
            document.getElementById('live-total').textContent = fmt(total);
        }

        // Leaflet Map centered at UTM (Universitas Trunojoyo Madura)
        const utmLat = -7.1277, utmLng = 112.7229;
        let map = null, custMarker = null;

        function haversineKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) ** 2 +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) ** 2;
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }

        function setCustomerPin(lat, lng) {
            if (!map) return;
            if (custMarker) map.removeLayer(custMarker);
            custMarker = L.marker([lat, lng]).addTo(map).bindPopup('Lokasi Anda').openPopup();
            const km = Math.round(haversineKm(utmLat, utmLng, lat, lng) * 10) / 10;
            distanceKmEl.value = km;
            document.getElementById('distance_label').textContent = km + ' km';
            document.getElementById('delivery_fee_label').textContent = fmt(getDeliveryFee());
            calcTotal();
        }

        function initMap() {
            if (map) {
                setTimeout(() => map.invalidateSize(), 150);
                return;
            }
            map = L.map('laundry_map').setView([utmLat, utmLng], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);
            L.marker([utmLat, utmLng]).addTo(map).bindPopup('<b>EcoSmart Laundry</b><br>Lokasi Utama (UTM)').openPopup();
            map.on('click', e => setCustomerPin(e.latlng.lat, e.latlng.lng));
        }

        const mapSection = document.getElementById('delivery_map_section');
        deliveryEl.addEventListener('change', function () {
            const isAntar = this.value === 'antar_jemput';
            mapSection.classList.toggle('hidden', !isAntar);
            if (isAntar) initMap();
            calcTotal();
        });

        const btnLoc = document.getElementById('btn_my_location');
        if (btnLoc) {
            btnLoc.addEventListener('click', function () {
                if (!navigator.geolocation) {
                    alert('Browser Anda tidak mendukung GPS.');
                    return;
                }
                navigator.geolocation.getCurrentPosition(pos => {
                    const { latitude, longitude } = pos.coords;
                    map.setView([latitude, longitude], 15);
                    setCustomerPin(latitude, longitude);
                }, () => alert('Gagal mengambil lokasi GPS. Silakan klik langsung di peta.'));
            });
        }

        [serviceEl, weightEl, speedEl, deliveryEl, pointsEl, voucherEl].forEach(el => {
            if (el) {
                el.addEventListener('input', calcTotal);
                el.addEventListener('change', calcTotal);
            }
        });
        calcTotal();

        const custSelect = document.getElementById('customer_select');
        const custPreview = document.getElementById('customer_preview');
        if (custSelect && custPreview) {
            custSelect.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                if (this.value) {
                    document.getElementById('prev_name').textContent = opt.dataset.name || '-';
                    document.getElementById('prev_phone').textContent = opt.dataset.phone || '-';
                    document.getElementById('prev_address').textContent = opt.dataset.address || '-';
                    custPreview.classList.remove('hidden');
                } else {
                    custPreview.classList.add('hidden');
                }
            });
        }
        const pmCreateEl = document.getElementById('create_payment_method');
        const qrisCreateBox = document.getElementById('create_qris_box');
        const transferCreateBox = document.getElementById('create_transfer_box');
        const proofCreateBox = document.getElementById('create_proof_box');
        const proofInputEl = document.getElementById('create_payment_proof');
        if (pmCreateEl) {
            pmCreateEl.addEventListener('change', () => {
                const val = pmCreateEl.value;
                qrisCreateBox.classList.toggle('hidden', val !== 'qris');
                transferCreateBox.classList.toggle('hidden', val !== 'transfer');
                const isNonCash = val !== 'cash';
                proofCreateBox.classList.toggle('hidden', !isNonCash);
                if (proofInputEl) proofInputEl.required = isNonCash;
            });
        }
    })();
</script>
@endsection
