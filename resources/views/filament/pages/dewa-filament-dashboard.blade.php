<x-filament-panels::page>
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/dashboard/dashboard.css') }}">
    @endpush

    <div class="space-y-8">
        {{-- Section 1: Hero / Welcome Banner --}}
        <div class="hero-banner rounded-2xl p-8 text-white relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-orange-500/90 to-orange-600/90"></div>
            <div class="relative z-10">
                <div class="flex flex-col lg:flex-row items-center justify-between">
                    <div class="text-center lg:text-left mb-6 lg:mb-0">
                        <div class="flex items-center justify-center lg:justify-start mb-4">

                            <div>
                                <div class="flex items-center gap-3">
                                    <h1 class="text-4xl font-bold">{{ config('app.name') }}</h1>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-white/20 border border-white/30">
                                        v{{ $this->getViewData()['appVersion'] }}
                                    </span>
                                </div>
                                <p class="text-lg opacity-90">Template Laravel Filament Premium</p>
                                <a href="https://dewakoding.com" target="_blank" class="text-sm opacity-90"><b>by
                                        dewakoding.com</b></a>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">

                        <a href="https://dewakoding.com/tutorial/dewafilament-kumpulan-plugin-laravel-filament-siap-pakai"
                            target="_blank"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-white text-orange-600 hover:bg-gray-100 rounded-lg transition-colors font-semibold">
                            <x-heroicon-o-shopping-cart class="w-5 h-5" />
                            Beli Plugin Ini Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Section 2: Tech Stack --}}
            <div class="lg:col-span-1">
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-cpu-chip class="w-5 h-5 text-orange-500" />
                            Tech Stack
                        </div>
                    </x-slot>

                    <div class="space-y-4">
                        @foreach($this->getViewData()['techStack'] as $tech)
                            <div
                                class="tech-stack-card bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-lg p-4 hover:shadow-md transition-all duration-300 border border-gray-200 dark:border-gray-600">
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-10 h-10 {{ $tech['color'] }} rounded-lg flex items-center justify-center shadow-sm">
                                            <x-dynamic-component :component="$tech['icon']" class="w-5 h-5 text-white" />
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white">
                                                {{ $tech['name'] }}</h4>
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                                {{ $tech['status'] }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1 leading-relaxed">
                                            {{ $tech['description'] }}</p>
                                        <div class="flex items-center justify-between mt-2">
                                            <span
                                                class="text-xs font-mono text-orange-600 dark:text-orange-400 bg-orange-50 dark:bg-orange-900/20 px-2 py-1 rounded">{{ $tech['version'] }}</span>
                                            <a href="{{ $tech['docs'] }}" target="_blank"
                                                class="inline-flex items-center gap-1 text-xs text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-medium">
                                                <x-heroicon-o-arrow-top-right-on-square class="w-3 h-3" />
                                                Docs
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-filament::section>
            </div>

            {{-- Section 4: Installed Modules Overview --}}
            <div class="lg:col-span-2">
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <x-heroicon-o-puzzle-piece class="w-5 h-5 text-orange-500" />
                                Installed Modules
                            </div>
                            <span class="text-sm text-gray-500">{{ count($this->getViewData()['modules']) }} modules
                                active</span>
                        </div>
                    </x-slot>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($this->getViewData()['modules'] as $module)
                            <div class="module-card bg-gray-50 dark:bg-gray-800 rounded-lg p-4 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors cursor-pointer"
                                onclick="window.location.href='{{ $module['route'] }}'">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-start gap-3">
                                        <div
                                            class="w-10 h-10 bg-orange-100 dark:bg-orange-900/30 rounded-lg flex items-center justify-center">
                                            <x-dynamic-component :component="$module['icon']"
                                                class="w-5 h-5 text-orange-600 dark:text-orange-400" />
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-medium text-gray-900 dark:text-white">{{ $module['name'] }}</h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                                {{ $module['description'] }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $module['status'] === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-400' }}">
                                            {{ ucfirst($module['status']) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-filament::section>
            </div>
        </div>

        <div class="rounded-2xl border border-orange-200 bg-orange-50/70 p-4 sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <x-heroicon-o-clock class="w-5 h-5 text-orange-600" />
                    <span class="font-semibold text-orange-900">Lihat Rilis Source Code</span>
                </div>
                <a href="{{ route('changelog.public') }}" target="_blank"
                    class="inline-flex items-center rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-orange-600">
                    Buka Change Log
                </a>
            </div>
        </div>
    </div>
</x-filament-panels::page>
