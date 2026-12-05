@extends('layouts.app')

@section('title', 'Profil Saya - RAVF EcoSmart Laundry')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">Pengaturan Akun</span>
        <h1 class="text-2xl font-bold text-slate-900">Profil Saya</h1>
        <p class="text-sm text-slate-500">Kelola foto profil, informasi akun, dan keamanan password Anda.</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-6">
        <!-- Foto Profil & Ringkasan -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div class="flex items-center gap-4">
                @if($user->avatar)
                    <img src="{{ asset($user->avatar) }}" alt="Foto Profil" class="w-16 h-16 rounded-full object-cover border border-slate-200">
                @else
                    <div class="w-16 h-16 rounded-full bg-cyan-600 text-white flex items-center justify-center text-2xl font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h2 class="font-bold text-lg text-slate-900">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-500 uppercase font-semibold">{{ $user->role }} &bull; {{ $totalTransactions }} Transaksi</p>
                </div>
            </div>

            @if($user->avatar)
                <form action="{{ route('profile.avatar.delete') }}" method="POST" onsubmit="return confirm('Hapus foto profil?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">
                        Hapus Foto Profil
                    </button>
                </form>
            @endif
        </div>

        <!-- Form Update Profil -->
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Ganti / Tambah Foto Profil (Opsional)</label>
                <input type="file" name="avatar" accept="image/*" class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required minlength="4" pattern="[A-Za-z\s]+"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                        placeholder="Masukan Nama Lengkap">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Username</label>
                    <input type="text" value="{{ $user->username }}" disabled
                        class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">No. HP / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required minlength="10" maxlength="15" pattern="[0-9]+"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                    placeholder="Masukan No. HP / WhatsApp">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="2" minlength="5"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                    placeholder="Masukan Alamat Lengkap">{{ old('address', $user->address) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Password Baru (Kosongkan jika tidak ingin mengganti)</label>
                <input type="password" name="password" minlength="8" pattern="(?=.*[A-Za-z])(?=.*\d).+"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500"
                    placeholder="Masukan Password Baru (min 8, huruf & angka)">
            </div>

            <button type="submit" class="bg-cyan-600 hover:bg-cyan-500 text-white font-semibold px-6 py-2.5 rounded-xl text-sm transition cursor-pointer">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <!-- Hapus Akun -->
    <div class="bg-white rounded-2xl p-6 border border-rose-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-bold text-rose-700 text-sm">Hapus Akun</h3>
            <p class="text-xs text-slate-500">Menghapus akun akan menghilangkan akses Anda secara permanen.</p>
        </div>
        <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun Anda secara permanen?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white font-semibold px-4 py-2 rounded-xl text-xs transition cursor-pointer">
                Hapus Akun Saya
            </button>
        </form>
    </div>
</div>
@endsection
