<!DOCTYPE html>
<html lang="id" class="h-full bg-[#050507] text-zinc-100" style="color-scheme: dark;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Executive Admin — AW Tour Operator</title>
    <meta name="robots" content="noindex, nofollow">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 1000px #0A0A0E inset !important;
            -webkit-text-fill-color: #ffffff !important;
            caret-color: #ffffff !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body class="min-h-screen font-sans antialiased text-zinc-100 bg-[#050507] flex items-center justify-center p-4 sm:p-6 relative overflow-x-hidden">

    {{-- SUBTLE AMBIENT GLOW ON BLACK --}}
    <div class="pointer-events-none fixed top-0 left-1/2 -translate-x-1/2 w-[520px] h-[320px] bg-blue-600/[0.08] rounded-full blur-[140px] -z-10"></div>
    <div class="pointer-events-none fixed bottom-0 right-1/4 w-[380px] h-[280px] bg-amber-500/[0.04] rounded-full blur-[130px] -z-10"></div>

    <div class="max-w-md w-full space-y-6" x-data="{ showPass: false }">

        {{-- BRAND LOGO & SECURITY HEADER --}}
        <div class="text-center space-y-3">
            <div class="inline-flex items-center justify-center p-3 rounded-2xl bg-[#121218] border border-white/10 shadow-2xl">
                <img src="{{ asset('images/logo.png') }}"
                     alt="AW Tour"
                     class="h-11 w-auto object-contain"
                     onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                <div class="hidden w-11 h-11 rounded-xl bg-amber-500/20 border border-amber-500/40 flex items-center justify-center text-amber-400 font-extrabold text-base">
                    AW
                </div>
            </div>

            <div class="space-y-1">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                    Portal Executive Admin
                </h1>
                <p class="text-xs text-zinc-400">
                    AW Tour Operator Surabaya — Admin Control Access
                </p>
            </div>

            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-rose-300 text-[11px] font-semibold">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <span>Area Akses Terbatas &amp; Terenkripsi</span>
            </div>
        </div>

        {{-- LOGIN CARD FORM --}}
        <div class="bg-[#121218] rounded-3xl p-6 sm:p-8 shadow-2xl border border-white/10 space-y-5">

            {{-- Flash Alert Errors --}}
            @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-200 text-xs space-y-1">
                    <span class="font-bold block text-rose-300">Gagal Masuk:</span>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-200 text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-200 text-xs">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.login') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Email Input --}}
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-semibold text-zinc-200">
                        Email Administrator <span class="text-rose-400">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </div>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               placeholder="admin@awtour.com"
                               class="block w-full bg-[#0A0A0E] border border-white/15 text-white placeholder-zinc-500 rounded-xl pl-10 pr-4 py-3 text-sm transition-all focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>
                </div>

                {{-- Password Input with Visibility Toggle --}}
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-semibold text-zinc-200">
                        Kata Sandi / Password <span class="text-rose-400">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input id="password"
                               :type="showPass ? 'text' : 'password'"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="Masukkan kata sandi"
                               class="block w-full bg-[#0A0A0E] border border-white/15 text-white placeholder-zinc-500 rounded-xl pl-10 pr-24 py-3 text-sm transition-all focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">

                        <button type="button"
                                @click="showPass = !showPass"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 px-2.5 py-1 rounded-lg bg-white/[0.07] hover:bg-white/[0.12] text-zinc-300 hover:text-white text-[11px] font-semibold transition-colors">
                            <span x-text="showPass ? 'Sembunyi' : 'Lihat'"></span>
                        </button>
                    </div>
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center justify-between pt-0.5">
                    <label for="remember" class="inline-flex items-center gap-2.5 text-xs font-medium text-zinc-300 cursor-pointer select-none">
                        <input id="remember"
                               type="checkbox"
                               name="remember"
                               value="1"
                               class="w-4 h-4 rounded border-white/20 bg-[#0A0A0E] text-blue-600 focus:ring-blue-500 focus:ring-offset-0">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs sm:text-sm transition-all shadow-lg shadow-blue-600/25 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    <span>Masuk ke Control Panel</span>
                </button>
            </form>

        </div>

        {{-- FOOTER BACK TO WEBSITE LINK --}}
        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs text-zinc-400 hover:text-white transition-colors inline-flex items-center gap-1.5">
                <span>&larr;</span>
                <span>Kembali ke Halaman Utama Website Publik</span>
            </a>
        </div>

    </div>

</body>
</html>
