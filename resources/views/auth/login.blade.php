@extends('layouts.app')

@section('title', 'Masuk - RAVF EcoSmart Laundry')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm mt-6">
    <div class="text-center mb-6">
        <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">EcoSmart Laundry System</span>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">Selamat Datang Kembali</h1>
        <p class="text-sm text-slate-500">Masuk sebagai Admin, Kasir, atau Member Pelanggan</p>
    </div>

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" required autofocus
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                placeholder="Masukan Username">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Password</label>
            <input type="password" name="password" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                placeholder="••••••••">
        </div>

        <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-semibold py-2.5 rounded-xl transition cursor-pointer">
            Masuk ke Sistem
        </button>
    </form>

    <p class="text-center text-sm text-slate-500 mt-6">
        Belum punya akun? <a href="{{ route('register') }}" class="text-cyan-600 font-semibold hover:underline">Daftar Akun Member</a>
    </p>
</div>
@endsection
