<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ \App\Services\ModuleService::getAppNameWithVersion() }} - Template Laravel Filament Premium</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --orange-50: #fff7ed;
            --orange-100: #ffedd5;
            --orange-200: #fed7aa;
            --orange-500: #f97316;
            --orange-600: #ea580c;
            --orange-700: #c2410c;
            --ink-900: #1f2937;
            --ink-700: #374151;
            --ink-500: #6b7280;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background:
                radial-gradient(900px 520px at 100% -10%, rgba(249, 115, 22, 0.22), transparent 60%),
                radial-gradient(700px 420px at -10% 110%, rgba(251, 146, 60, 0.14), transparent 55%),
                linear-gradient(180deg, #fffaf5 0%, #fff 40%, #fff7ed 100%);
        }

        .glass {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(251, 146, 60, 0.22);
            box-shadow: 0 20px 60px -30px rgba(194, 65, 12, 0.35);
        }

        .fade-up {
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp .6s ease forwards;
        }

        .fade-up-delay {
            animation-delay: .12s;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="min-h-screen text-[var(--ink-900)]">
    @php
        $modules = \App\Services\ModuleService::getModules();
        $activeCount = collect($modules)->where('status', 'active')->count();
        $appVersion = \App\Services\ModuleService::getAppVersion();
    @endphp

    <main class="max-w-6xl mx-auto px-6 py-10 md:py-16">
        <section class="glass rounded-3xl p-7 md:p-10 fade-up">
            <div class="flex flex-col gap-8">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-[var(--orange-100)] text-[var(--orange-700)] border border-[var(--orange-200)]">
                        Laravel 12 • Filament 4 • v{{ $appVersion }}
                    </span>
                    <a href="https://dewakoding.com/tutorial/dewafilament-kumpulan-plugin-laravel-filament-siap-pakai" target="_blank" class="text-sm font-semibold text-[var(--orange-700)] hover:text-[var(--orange-600)]">
                        Detail Produk
                    </a>
                </div>

                <div class="max-w-3xl">
                    <h1 class="text-4xl md:text-6xl font-extrabold leading-tight tracking-tight">
                        {{ config('app.name') }} <span class="text-[var(--orange-600)]">v{{ $appVersion }}</span>
                    </h1>
                    <p class="mt-4 text-base md:text-lg text-[var(--ink-700)] leading-relaxed">
                        Bangun aplikasi Laravel Filament lebih cepat tanpa coding dari nol.
                        Nikmati <span class="font-bold text-[var(--orange-700)]">{{ $activeCount }} plugin Filament siap pakai</span>
                        yang mudah diintegrasikan, mudah dikustom, dan siap jadi produk.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="https://dewakoding.com/tutorial/dewafilament-kumpulan-plugin-laravel-filament-siap-pakai" target="_blank"
                        class="inline-flex items-center justify-center rounded-xl px-6 py-3 text-sm font-bold text-white bg-gradient-to-r from-[var(--orange-500)] to-[var(--orange-700)] hover:brightness-110 transition">
                        Beli Source Code
                    </a>
                    <a href="{{ route('changelog.public') }}"
                        class="inline-flex items-center justify-center rounded-xl px-6 py-3 text-sm font-semibold text-[var(--orange-700)] bg-[var(--orange-50)] border border-[var(--orange-200)] hover:border-[var(--orange-500)] transition">
                        Change Log
                    </a>
                    <a href="/admin"
                        class="inline-flex items-center justify-center rounded-xl px-6 py-3 text-sm font-semibold text-[var(--ink-900)] bg-white border border-[var(--orange-200)] hover:border-[var(--orange-500)] transition">
                        Demo Admin
                    </a>
                </div>

                @if (Route::has('login'))
                    <div class="text-sm text-[var(--ink-500)]">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-semibold text-[var(--ink-700)] hover:text-[var(--orange-700)]">Lihat Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="font-semibold text-[var(--ink-700)] hover:text-[var(--orange-700)]">Login</a>
                        @endauth
                    </div>
                @endif
            </div>
        </section>

        <section class="mt-6 fade-up fade-up-delay">
            <div class="bg-white/90 border border-[var(--orange-100)] rounded-2xl p-5 md:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg md:text-xl font-bold">Plugin Tersedia</h2>
                    <span class="text-sm font-semibold text-[var(--orange-700)]">{{ $activeCount }} aktif</span>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($modules as $module)
                        <a href="{{ $module['route'] }}"
                            class="group rounded-xl border px-4 py-3 transition
                            {{ $module['status'] === 'active'
                                ? 'border-[var(--orange-200)] hover:border-[var(--orange-500)] bg-[var(--orange-50)]'
                                : 'border-slate-200 bg-slate-50' }}">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-semibold text-sm md:text-base text-[var(--ink-900)]">{{ $module['name'] }}</p>
                                <span class="text-[10px] font-bold tracking-wide px-2 py-1 rounded-full
                                    {{ $module['status'] === 'active'
                                        ? 'bg-orange-100 text-orange-700'
                                        : 'bg-slate-200 text-slate-600' }}">
                                    {{ $module['status'] === 'active' ? 'ACTIVE' : 'SOON' }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <footer class="text-center mt-8 text-sm text-[var(--ink-500)]">
            by <a href="https://dewakoding.com" target="_blank" class="font-semibold text-[var(--orange-700)] hover:text-[var(--orange-600)]">dewakoding.com</a>
        </footer>
    </main>

</body>

</html>
