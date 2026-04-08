<?php
// contoh file login.php
?>
<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .dot-pattern {
            background-image: radial-gradient(circle, rgba(167, 139, 250, 0.15) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px #1e1b4b inset;
            -webkit-text-fill-color: #fff;
        }
    </style>
</head>

<body class="h-full bg-[#0f0f1a] flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-3xl flex rounded-2xl overflow-hidden border border-white/5 shadow-2xl min-h-[520px]">

        {{-- Panel Kiri --}}
        <div
            class="hidden md:flex flex-col justify-center items-center flex-1 bg-[#13132a] p-12 relative border-r border-white/5">
            <div class="dot-pattern absolute inset-0 opacity-40 rounded-l-2xl"></div>
            <div class="relative z-10 flex flex-col items-center text-center">
                <div class="w-12 h-12 bg-indigo-600 rounded-[14px] flex items-center justify-center mb-7">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h1 class="text-white text-xl font-semibold leading-snug mb-3">
                    Kelola keuanganmu<br>dengan mudah
                </h1>
                <p class="text-white/40 text-sm leading-relaxed max-w-[200px]">
                    Pantau pemasukan & pengeluaran dalam satu tempat, kapan saja.
                </p>
                <div class="flex gap-2 mt-10">
                    <div class="h-2 w-6 rounded-full bg-indigo-600"></div>
                    <div class="h-2 w-2 rounded-full bg-white/15"></div>
                    <div class="h-2 w-2 rounded-full bg-white/15"></div>
                </div>
            </div>
        </div>

        {{-- Panel Kanan --}}
        <div class="flex-1 bg-[#0f0f1a] flex flex-col justify-center p-10">
            <h2 class="text-white text-xl font-semibold mb-1">Selamat datang kembali</h2>
            <p class="text-white/40 text-sm mb-8">Masuk ke akun kamu untuk melanjutkan</p>
            <form action="/" method="POST" class="space-y-6">
                @csrf

                {{-- Email --}}
                <div>
                    <label
                        class="block text-[11px] font-semibold uppercase tracking-widest text-white/40 mb-2">Email</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/30" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <input type="email" name="email" placeholder="nama@email.com" required
                            class="w-full bg-white/5 border border-white/10 rounded-lg pl-9 pr-4 py-2.5 text-sm text-white placeholder:text-white/20 focus:outline-none focus:border-indigo-500 focus:bg-indigo-500/10 transition">
                    </div>
                    @error('email')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label
                        class="block text-[11px] font-semibold uppercase tracking-widest text-white/40 mb-2">Password</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/30" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <input type="password" name="password" placeholder="••••••••" required
                            class="w-full bg-white/5 border border-white/10 rounded-lg pl-9 pr-4 py-2.5 text-sm text-white placeholder:text-white/20 focus:outline-none focus:border-indigo-500 focus:bg-indigo-500/10 transition">
                    </div>
                    <div class="text-right mt-1.5">
                        <a href="#" class="text-xs text-indigo-400 hover:text-indigo-300">Lupa password?</a>
                    </div>
                    @error('password')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium py-2.5 rounded-lg transition mt-2">
                    Masuk
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-3 my-6">
                <div class="flex-1 h-px bg-white/8"></div>
                <span class="text-xs text-white/25">atau masuk dengan</span>
                <div class="flex-1 h-px bg-white/8"></div>
            </div>

            {{-- Social Buttons --}}
            <div class="flex justify-center">
                <button
                    class="flex items-center justify-center gap-2 bg-white/4 hover:bg-white/8 border border-white/8 rounded-lg py-2.5 px-4 text-sm text-white/60 transition">
                    {{-- Google SVG --}}
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                            fill="#4285F4" />
                        <path
                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                            fill="#34A853" />
                        <path
                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
                            fill="#FBBC05" />
                        <path
                            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                            fill="#EA4335" />
                    </svg>
                    Google
                </button>
            </div>

            {{-- <p class="text-center text-xs text-white/30 mt-8">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-indigo-400 hover:text-indigo-300">Daftar sekarang</a>
            </p> --}}
        </div>
    </div>

</body>

</html>
