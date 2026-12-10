@extends('layouts.app')

@section('title', 'Registrasi Mahasiswa')

@section('content')
<div class="max-w-lg mx-auto my-6 sm:my-10">
    <div data-motion="hero-item" class="ws-panel overflow-hidden shadow-[6px_6px_0_#3C1950]">
        <div class="bg-[#3C1950] text-[#FCFBF7] px-6 sm:px-8 py-5 border-b border-[#3C1950]">
            <span class="inline-block px-2.5 py-0.5 rounded-md bg-[#FFEB55] text-[#3C1950] font-mono text-[10px] font-extrabold uppercase mb-2">Registrasi</span>
            <h1 class="font-display text-2xl font-bold text-[#FCFBF7]">Buat Akun Mahasiswa</h1>
            <p class="text-xs text-[#FCFBF7]/75 mt-1">Bikin akun dulu biar bisa daftar beasiswa dan <em>upload</em> berkas.</p>
        </div>

        <div class="p-6 sm:p-8">
            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="reg-name" class="block text-xs font-bold text-[#3C1950] mb-1.5">Nama Lengkap</label>
                    <input id="reg-name" type="text" name="name" value="{{ old('name') }}" required placeholder="Nama sesuai KTM ya" class="ws-input px-3.5 py-2.5 text-sm">
                    @error('name') <p class="text-xs text-[#D9381E] mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="reg-nim" class="block text-xs font-bold text-[#3C1950] mb-1.5">NIM</label>
                        <input id="reg-nim" type="text" name="nim" value="{{ old('nim') }}" required placeholder="Contoh: 24.N2.0003" class="ws-input px-3.5 py-2.5 text-sm font-mono">
                        @error('nim') <p class="text-xs text-[#D9381E] mt-1 font-semibold">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="reg-sem" class="block text-xs font-bold text-[#3C1950] mb-1.5">Semester</label>
                        <input id="reg-sem" type="number" name="semester" value="{{ old('semester', 1) }}" min="1" max="14" class="ws-input px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="reg-fak" class="block text-xs font-bold text-[#3C1950] mb-1.5">Fakultas</label>
                        <input id="reg-fak" type="text" name="fakultas" value="{{ old('fakultas', 'Ilmu Komputer') }}" class="ws-input px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="reg-prodi" class="block text-xs font-bold text-[#3C1950] mb-1.5">Program Studi</label>
                        <input id="reg-prodi" type="text" name="prodi" value="{{ old('prodi', 'Sistem Informasi') }}" class="ws-input px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label for="reg-email" class="block text-xs font-bold text-[#3C1950] mb-1.5"><em>Email</em> Mahasiswa</label>
                    <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required placeholder="nim@student.unika.ac.id" class="ws-input px-3.5 py-2.5 text-sm">
                    @error('email') <p class="text-xs text-[#D9381E] mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="reg-pass" class="block text-xs font-bold text-[#3C1950] mb-1.5"><em>Password</em></label>
                        <input id="reg-pass" type="password" name="password" required placeholder="Min. 6 karakter" class="ws-input px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="reg-pass2" class="block text-xs font-bold text-[#3C1950] mb-1.5">Ulangi <em>Password</em></label>
                        <input id="reg-pass2" type="password" name="password_confirmation" required placeholder="Ketik ulang password" class="ws-input px-3.5 py-2.5 text-sm">
                    </div>
                </div>
                @error('password') <p class="text-xs text-[#D9381E] font-semibold">{{ $message }}</p> @enderror

                <button type="submit" data-motion="pill-press" class="w-full py-3 ws-btn-primary font-extrabold text-sm cursor-pointer mt-2">
                    Daftar Sekarang
                </button>
            </form>

            <p class="text-center text-xs text-[#5B5366] mt-6">
                Udah punya akun?
                <a href="{{ route('login') }}" class="font-extrabold text-[#3C1950] underline decoration-[#FFEB55] decoration-2 underline-offset-2 hover:text-[#51256B]">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
