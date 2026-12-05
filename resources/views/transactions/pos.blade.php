@extends('layouts.app')

@section('title', 'POS Outlet - RAVF EcoSmart Laundry')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
    <div class="mb-6">
        <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">Kasir Walk-In Outlet</span>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">POS Pemesanan Langsung di Tempat</h1>
        <p class="text-sm text-slate-500">Khusus pelanggan yang datang langsung ke outlet (pembayaran Cash atau QRIS).</p>
    </div>

    <form action="{{ route('transactions.store') }}" method="POST" class="space-y-5">
        @csrf
        <input type="hidden" name="delivery_type" value="drop_point">

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Nama Pelanggan</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required minlength="4" pattern="[A-Za-z\s]+"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                    placeholder="Masukan Nama Pelanggan">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">No. HP / WhatsApp</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required minlength="10" maxlength="15" pattern="[0-9]+"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                    placeholder="Masukan No. HP / WhatsApp">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Jenis Layanan</label>
                <select name="service_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    @foreach($services as $service)
                        <option value="{{ $service->id }}">
                            {{ $service->name }} - Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}/{{ $service->unit }}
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
                    <option value="reguler">Reguler (2-3 Hari)</option>
                    <option value="express">Express Kilat (1 Hari) - +Rp 2.000/Kg</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Metode Pembayaran (Outlet)</label>
                <select name="payment_method" id="pos_payment_method" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="cash">Cash di Outlet</option>
                    <option value="qris">QRIS</option>
                </select>
            </div>
        </div>

        <div id="pos_qris_box" class="hidden p-4 rounded-xl bg-slate-50 border border-slate-200 text-center space-y-2">
            <p class="text-xs font-bold uppercase text-slate-700">Scan QRIS - RAVF EcoSmart Laundry</p>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=RAVF-LAUNDRY-QRIS-PAYMENT" alt="QRIS Code" class="mx-auto w-36 h-36 rounded-lg border border-slate-300 bg-white p-1">
            <p class="text-xs text-slate-500">Tunjukkan bukti pembayaran QRIS kepada kasir.</p>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Status Pembayaran</label>
                <select name="payment_status" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="Lunas">Lunas</option>
                    <option value="Belum Lunas">Belum Lunas</option>
                </select>
            </div>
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
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Catatan (Opsional)</label>
            <textarea name="notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Catatan tambahan..."></textarea>
        </div>

        <div class="p-4 rounded-xl bg-slate-900 text-white space-y-2 text-sm">
            <div class="flex justify-between text-slate-300">
                <span>Subtotal Layanan</span>
                <span id="pos-subtotal">Rp 0</span>
            </div>
            <div id="pos-row-express" class="hidden flex justify-between text-slate-300">
                <span>Biaya Express Kilat</span>
                <span id="pos-express">Rp 0</span>
            </div>
            <div id="pos-row-voucher" class="hidden flex justify-between text-emerald-400">
                <span>Diskon Voucher</span>
                <span id="pos-voucher">-Rp 0</span>
            </div>
            <div class="pt-2 border-t border-slate-700 flex items-center justify-between">
                <span class="font-semibold text-slate-200">Total Bayar</span>
                <span id="pos-total" class="text-xl font-extrabold text-cyan-400">Rp 0</span>
            </div>
        </div>

        <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-semibold py-3 rounded-xl transition cursor-pointer">
            Simpan Transaksi POS
        </button>
    </form>
</div>

<script>
    (function () {
        const prices = @json($services->pluck('price_per_kg', 'id'));
        const vouchers = @json($vouchers->keyBy('code'));
        const serviceEl = document.querySelector('select[name="service_id"]');
        const weightEl = document.querySelector('input[name="weight"]');
        const speedEl = document.querySelector('select[name="speed"]');
        const voucherEl = document.querySelector('select[name="voucher_code"]');

        function fmt(n) {
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
        }

        function calcTotal() {
            const price = Number(prices[serviceEl.value] || 0);
            const weight = Math.max(0, Number(weightEl.value || 0));
            const subtotal = Math.round(weight * price);
            const express = speedEl.value === 'express' ? Math.round(weight * 2000) : 0;
            const beforeVoucher = subtotal + express;

            let voucherDisc = 0;
            const vCode = voucherEl ? voucherEl.value : '';
            if (vCode && vouchers[vCode] && beforeVoucher >= vouchers[vCode].min_transaction) {
                voucherDisc = Math.round(beforeVoucher * (vouchers[vCode].discount_percent / 100));
            }

            const total = Math.max(0, beforeVoucher - voucherDisc);

            document.getElementById('pos-subtotal').textContent = fmt(subtotal);
            document.getElementById('pos-row-express').classList.toggle('hidden', express === 0);
            document.getElementById('pos-express').textContent = fmt(express);
            document.getElementById('pos-row-voucher').classList.toggle('hidden', voucherDisc === 0);
            document.getElementById('pos-voucher').textContent = '-' + fmt(voucherDisc);
            document.getElementById('pos-total').textContent = fmt(total);
        }

        [serviceEl, weightEl, speedEl, voucherEl].forEach(el => {
            if (el) {
                el.addEventListener('input', calcTotal);
                el.addEventListener('change', calcTotal);
            }
        });
        calcTotal();

        const pmEl = document.getElementById('pos_payment_method');
        const qrisBox = document.getElementById('pos_qris_box');
        if (pmEl && qrisBox) {
            pmEl.addEventListener('change', () => {
                qrisBox.classList.toggle('hidden', pmEl.value !== 'qris');
            });
        }
    })();
</script>
@endsection
