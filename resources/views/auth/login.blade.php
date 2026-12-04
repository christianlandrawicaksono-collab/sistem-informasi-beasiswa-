@extends('layouts.app')

@section('title', 'Masuk ke SCOLA')

@section('content')
<div class="max-w-md mx-auto my-8 sm:my-12">
    <div data-motion="hero-item" class="ws-panel p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold text-[#0F151D]">Masuk ke SCOLA</h1>
            <p class="text-xs text-[#5B6573] mt-1">Pakai <em>email</em> UNIKA atau NIM kamu ya.</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="login-input" class="block text-xs font-bold text-[#0F151D] mb-1.5"><em>Email</em> atau NIM</label>
                <input id="login-input" type="text" name="login" value="{{ old('login') }}" required placeholder="24.N2.0003 atau email@unika.ac.id" class="ws-input px-3.5 py-2.5 text-sm">
                @error('login')
                    <p class="text-xs text-[#B83209] mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password-input" class="block text-xs font-bold text-[#0F151D] mb-1.5"><em>Password</em></label>
                <input id="password-input" type="password" name="password" required placeholder="••••••••" class="ws-input px-3.5 py-2.5 text-sm">
                @error('password')
                    <p class="text-xs text-[#B83209] mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs pt-0.5">
                <label class="flex items-center gap-2 text-[#5B6573] cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-[#0F151D]/20 text-[#FF7448] focus:ring-[#FF7448]">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" data-motion="pill-press" class="w-full py-3 ws-btn-primary font-bold text-sm cursor-pointer mt-2">
                Masuk Sekarang
            </button>
        </form>

        <!-- Quick Fill Demo Login -->
        <div class="mt-6 pt-5 border-t border-[#0F151D]/8">
            <p class="text-[11px] font-semibold text-[#5B6573] text-center mb-2.5">Akun demo (klik biar langsung keisi):</p>
            <div class="grid grid-cols-3 gap-2 text-xs">
                <button type="button" onclick="fillLogin('christian@student.unika.ac.id', 'password')" class="py-2 px-2 text-center rounded-lg bg-[#E5F3EE] text-[#237C65] hover:brightness-95 transition font-semibold cursor-pointer">
                    Mahasiswa
                </button>
                <button type="button" onclick="fillLogin('admin@unika.ac.id', 'password')" class="py-2 px-2 text-center rounded-lg bg-[#E4EDFF] text-[#243C61] hover:brightness-95 transition font-semibold cursor-pointer">
                    Admin
                </button>
                <button type="button" onclick="fillLogin('reviewer@unika.ac.id', 'password')" class="py-2 px-2 text-center rounded-lg bg-[#FFEAE3] text-[#B83209] hover:brightness-95 transition font-semibold cursor-pointer">
                    <em>Reviewer</em>
                </button>
            </div>
        </div>

        <p class="text-center text-xs text-[#5B6573] mt-6">
            Belum punya akun mahasiswa?
            <a href="{{ route('register') }}" class="font-bold text-[#FF7448] hover:underline">Daftar di sini</a>
        </p>
    </div>
</div>

<script>
    function fillLogin(email, pass) {
        document.getElementById('login-input').value = email;
        document.getElementById('password-input').value = pass;
    }
</script>
@endsection
