<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - {{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-b from-orange-50 via-white to-white text-slate-800">
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="rounded-2xl bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-8 text-white shadow-lg sm:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-medium uppercase tracking-wider text-white/85">DewaFilament</p>
                    <h1 class="mt-1 text-3xl font-bold sm:text-4xl">{{ $title }}</h1>
                    <p class="mt-2 text-sm text-white/90">
                        Terima kasih sudah membeli DewaFilament. Anda akan mendapatkan update berkelanjutan <b>tanpa</b> biaya tambahan.
                    </p>
                    <p class="mt-2 text-sm font-semibold text-white">
                        Beli sekali, dapatkan update berkali-kali.
                    </p>
                </div>
                <a href="{{ url('/') }}"
                    class="inline-flex items-center rounded-lg bg-white/20 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/30">
                    Kembali ke Home
                </a>
            </div>
        </header>

        <main class="mt-8 space-y-3">
            @forelse ($releases as $release)
                <article class="rounded-xl border border-orange-100 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold text-orange-700">
                                v{{ $release['version'] ?? '-' }}
                            </span>
                            <span class="text-sm text-slate-500">{{ $release['date'] ?? '-' }}</span>
                        </div>
                    </div>

                    @if (!empty($release['notes']) && is_array($release['notes']))
                        <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-slate-700">
                            @foreach ($release['notes'] as $note)
                                <li>{{ $note }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-2 text-sm text-slate-500"></p>
                    @endif
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-500">
                    Belum ada data changelog.
                </div>
            @endforelse
        </main>
    </div>
</body>

</html>
