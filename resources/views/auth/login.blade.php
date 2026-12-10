@extends('layouts.app')

@section('title', 'Masuk ke SCOLA')

@section('content')
<div class="max-w-md mx-auto my-6 sm:my-10">
    <div data-motion="hero-item" class="ws-panel overflow-hidden shadow-[6px_6px_0_#3C1950]">
        <div class="bg-[#3C1950] text-[#FCFBF7] px-6 sm:px-8 py-5 border-b border-[#3C1950]">
            <span class="inline-block px-2.5 py-0.5 rounded-md bg-[#FFEB55] text-[#3C1950] font-mono text-[10px] font-extrabold uppercase mb-2">Portal SCOLA</span>
            <h1 class="font-display text-2xl font-bold text-[#FCFBF7]">Masuk ke SCOLA</h1>
            <p class="text-xs text-[#FCFBF7]/75 mt-1">Pakai <em>email</em> UNIKA atau NIM kamu ya.</p>
        </div>

        <div class="p-6 sm:p-8">
            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="login-input" class="block text-xs font-bold text-[#3C1950] mb-1.5"><em>Email</em> atau NIM</label>
                    <input id="login-input" type="text" name="login" value="{{ old('login') }}" required placeholder="24.N2.0003 atau email@unika.ac.id" class="ws-input px-3.5 py-2.5 text-sm">
                    @error('login')
                        <p class="text-xs text-[#D9381E] mt-1.5 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password-input" class="block text-xs font-bold text-[#3C1950] mb-1.5"><em>Password</em></label>
                    <input id="password-input" type="password" name="password" required placeholder="••••••••" class="ws-input px-3.5 py-2.5 text-sm">
                    @error('password')
                        <p class="text-xs text-[#D9381E] mt-1.5 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs pt-0.5">
                    <label class="flex items-center gap-2 text-[#5B5366] cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-[#3C1950]/30 text-[#3C1950] focus:ring-[#3C1950]">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" data-motion="pill-press" class="w-full py-3 ws-btn-primary font-extrabold text-sm cursor-pointer mt-2">
                    Masuk Sekarang
                </button>
            </form>

            <!-- Quick Fill Demo Login -->
            <div class="mt-6 pt-5 border-t border-[#3C1950]/12">
                <p class="text-[11px] font-semibold text-[#5B5366] text-center mb-2.5">Akun demo (klik biar langsung keisi):</p>
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <button type="button" onclick="fillLogin('christian@student.unika.ac.id', 'password')" class="py-2 px-2 text-center rounded-lg bg-[#E5F3EE] text-[#1B7A5E] border border-[#1B7A5E]/20 hover:brightness-95 transition font-bold cursor-pointer">
                        Mahasiswa
                    </button>
                    <button type="button" onclick="fillLogin('admin@unika.ac.id', 'password')" class="py-2 px-2 text-center rounded-lg bg-[#F2EBF7] text-[#3C1950] border border-[#3C1950]/15 hover:brightness-95 transition font-bold cursor-pointer">
                        Admin
                    </button>
                    <button type="button" onclick="fillLogin('reviewer@unika.ac.id', 'password')" class="py-2 px-2 text-center rounded-lg bg-[#FFEB55] text-[#3C1950] border border-[#3C1950]/30 hover:brightness-95 transition font-bold cursor-pointer">
                        <em>Reviewer</em>
                    </button>
                </div>
            </div>

            <p class="text-center text-xs text-[#5B5366] mt-6">
                Belum punya akun mahasiswa?
                <a href="{{ route('register') }}" class="font-extrabold text-[#3C1950] underline decoration-[#FFEB55] decoration-2 underline-offset-2 hover:text-[#51256B]">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>

<script>
    function fillLogin(email, pass) {
        document.getElementById('login-input').value = email;
        document.getElementById('password-input').value = pass;
    }
</script>
@endsection
