@extends('layouts.admin')

@section('title', 'Edit Akun Admin')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:underline text-sm flex items-center gap-1">
            ← Kembali ke Kelola Akun Admin
        </a>
    </div>

    <div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <div class="mb-6 pb-4 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-900">Edit Akun: {{ $user->display_name }}</h2>
            <p class="text-xs text-gray-500 mt-1">Perbarui nama, email, hak akses, atau ubah kata sandi.</p>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       placeholder="Contoh: Bulu"
                       class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                <p class="text-[11px] text-gray-400 mt-1">Ditampilkan sebagai: <strong>{{ $user->name }} ({{ $user->role_label }})</strong></p>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Role Selection -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tingkatan Hak Akses (Role) <span class="text-red-500">*</span></label>
                @if($currentUser->isKepala())
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="flex flex-col p-3.5 border rounded-xl cursor-pointer hover:border-purple-400 transition-all {{ old('role', $user->role) === 'kepala' ? 'border-purple-600 bg-purple-50/50 ring-1 ring-purple-600' : 'border-gray-200' }}">
                            <div class="flex items-center gap-2 mb-1">
                                <input type="radio" name="role" value="kepala" {{ old('role', $user->role) === 'kepala' ? 'checked' : '' }} required class="text-purple-600 focus:ring-purple-500">
                                <span class="text-xs font-bold text-gray-900">👑 Kepala Admin</span>
                            </div>
                            <span class="text-[11px] text-gray-500">Hak akses penuh (kelola akun, apartemen, pemesanan, kontak).</span>
                        </label>

                        <label class="flex flex-col p-3.5 border rounded-xl cursor-pointer hover:border-blue-400 transition-all {{ old('role', $user->role) === 'admin' ? 'border-blue-600 bg-blue-50/50 ring-1 ring-blue-600' : 'border-gray-200' }}">
                            <div class="flex items-center gap-2 mb-1">
                                <input type="radio" name="role" value="admin" {{ old('role', $user->role) === 'admin' ? 'checked' : '' }} required class="text-blue-600 focus:ring-blue-500">
                                <span class="text-xs font-bold text-gray-900">🛡️ Admin Biasa</span>
                            </div>
                            <span class="text-[11px] text-gray-500">Kelola apartemen, pemesanan, kontak, & user Staff.</span>
                        </label>

                        <label class="flex flex-col p-3.5 border rounded-xl cursor-pointer hover:border-emerald-400 transition-all {{ old('role', $user->role) === 'staff' ? 'border-emerald-600 bg-emerald-50/50 ring-1 ring-emerald-600' : 'border-gray-200' }}">
                            <div class="flex items-center gap-2 mb-1">
                                <input type="radio" name="role" value="staff" {{ old('role', $user->role) === 'staff' ? 'checked' : '' }} required class="text-emerald-600 focus:ring-emerald-500">
                                <span class="text-xs font-bold text-gray-900">📋 Staff / Operator</span>
                            </div>
                            <span class="text-[11px] text-gray-500">Pemrosesan operasional pemesanan.</span>
                        </label>
                    </div>
                @else
                    <input type="hidden" name="role" value="staff">
                    <div class="p-3.5 border border-emerald-200 bg-emerald-50/60 rounded-xl flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-900">Role: Staff / Operator</span>
                        <span class="bg-emerald-200 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full">Tetap</span>
                    </div>
                @endif
                @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-2 border-t border-gray-100">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Ubah Kata Sandi (Opsional)</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kata Sandi Baru</label>
                        <input type="password" name="password"
                               placeholder="Kosongkan jika tidak ingin mengubah sandi"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Ulangi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation"
                               placeholder="Ulangi kata sandi baru"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 text-white px-7 py-2.5 rounded-xl font-semibold text-sm hover:bg-blue-700 transition-colors shadow-sm">
                    Perbarui Akun
                </button>
                <a href="{{ route('admin.users.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl font-medium text-sm hover:bg-gray-200 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
