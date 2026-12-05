@extends('layouts.app')

@section('title', 'Daftar Member - RAVF EcoSmart Laundry')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm mt-4">
    <div class="text-center mb-6">
        <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">EcoSmart Laundry</span>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">Daftar Akun Member</h1>
        <p class="text-sm text-slate-500">Kumpulkan poin setiap transaksi laundry Anda</p>
    </div>

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required minlength="4" pattern="[A-Za-z\s]+" title="Minimal 4 huruf, hanya huruf dan spasi"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                placeholder="Masukan Nama Lengkap">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">No. HP / WhatsApp</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required minlength="10" maxlength="15" pattern="[0-9]+" title="Nomor HP hanya angka, 10-15 digit"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                placeholder="Masukan No. HP / WhatsApp">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="2" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                placeholder="Masukan Alamat Lengkap">{{ old('address') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Username Login</label>
            <input type="text" name="username" value="{{ old('username') }}" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                placeholder="Masukan Username">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Password</label>
            <input type="password" name="password" required minlength="8" pattern="(?=.*[A-Za-z])(?=.*\d).+" title="Minimal 8 karakter, kombinasi huruf dan angka"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                placeholder="Masukan Password (min 8, huruf & angka)">
        </div>

        <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-semibold py-2.5 rounded-xl transition cursor-pointer">
            Daftar Akun Member
        </button>
    </form>

    <p class="text-center text-sm text-slate-500 mt-4">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-cyan-600 font-semibold hover:underline">Masuk di sini</a>
    </p>
</div>
@endsection
