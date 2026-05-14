<x-filament-panels::page>
     @include('guru-les::components.styles')
    <div class="space-y-6">
        {{-- Header dengan Hero Section --}}
        <div class="relative bg-gradient-to-br from-orange-500 via-orange-600 to-orange-700 dark:from-orange-600 dark:via-orange-700 dark:to-orange-800 rounded-2xl overflow-hidden shadow-2xl">
            {{-- Background Pattern --}}
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 40px 40px;"></div>
            </div>
            
            {{-- Content --}}
            <div class="relative px-6 py-12 md:px-12 md:py-16">
                <div class="text-center max-w-5xl mx-auto">
                    {{-- Icon Dekoratif --}}
                    <div class="flex justify-center mb-6">
                        <div class="bg-white/20 backdrop-blur-sm rounded-full p-4 inline-flex">
                            <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                    </div>
                    
                    {{-- Heading --}}
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 text-white drop-shadow-lg">
                        Temukan Guru Les Terbaik
                    </h1>
                    <p class="text-lg md:text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                        Belajar dengan guru berpengalaman di sekitar Anda
                    </p>
                    
                    {{-- Search Bar Utama --}}
                    <div class="max-w-5xl mx-auto">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl p-4">
                            <div class="flex flex-col md:flex-row gap-3">
                                {{-- Search Input --}}
                                <div class="flex-1 md:w-2/5">
                                    <input type="text" 
                                        wire:model.live.debounce.300ms="search"
                                        placeholder="Cari nama guru atau mata pelajaran..."
                                        class="w-full px-4 py-3 text-gray-700 dark:text-gray-200 dark:bg-gray-700 border-0 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none dark:placeholder-gray-400 transition-all">
                                </div>
                                
                                {{-- Subject Filter --}}
                                <div class="flex-1 md:w-1/3">
                                    <select wire:model.live="selectedSubject" 
                                            class="w-full px-4 py-3 text-gray-700 dark:text-gray-200 dark:bg-gray-700 border-0 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none transition-all">
                                        <option value="">Semua Mata Pelajaran</option>
                                        @foreach($this->subjects as $subject)
                                            <option value="{{ $subject }}">{{ $subject }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                {{-- Search Button --}}
                                <div class="md:w-auto">
                                    <button type="button" 
                                            class="w-full md:w-auto px-8 py-3 text-white font-semibold rounded-lg transition-all duration-200 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                                            style="background: linear-gradient(to right, #f97316, #ea580c);">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                        Cari
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter dan Controls --}}
        <x-filament::section>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center space-x-4">
                    {{-- Radius Filter --}}
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Radius:</span>
                        <select wire:model.live="radius" 
                                class="px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                            <option value="1">1 km</option>
                            <option value="3">3 km</option>
                            <option value="5">5 km</option>
                            <option value="10">10 km</option>
                            <option value="20">20 km</option>
                        </select>
                    </div>
                    
                    {{-- Location Info --}}
                    @if($latitude && $longitude)
                        <div class="flex items-center space-x-2 bg-green-50 dark:bg-green-900/20 px-3 py-2 rounded-lg">
                            <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                            <span class="text-sm text-green-700 dark:text-green-300 font-medium">Pencarian berdasarkan lokasi</span>
                            <button wire:click="clearLocation" 
                                    class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 ml-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>
                
                {{-- Map Toggle --}}
                <button wire:click="toggleMap" 
                        class="map-toggle-glow text-white px-4 py-2 rounded-lg font-medium transition-all duration-300 hover:shadow-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                    {{ $showMap ? 'Sembunyikan Peta' : 'Tampilkan Peta' }}
                </button>
            </div>
        </x-filament::section>

        {{-- Map Section --}}
        @if($showMap)
            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center space-x-2">
                        <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                        </svg>
                        <span>Peta Guru Les</span>
                    </div>
                </x-slot>
                <x-slot name="description">
                    Klik pada peta untuk mencari guru les di sekitar lokasi tersebut
                </x-slot>

                <div id="map-guru-les" style="height: 500px; width: 100%; border-radius: 0.75rem; box-shadow: 0 10px 25px rgba(0,0,0,0.1);" wire:ignore></div>
            </x-filament::section>
        @endif

        {{-- Results Section --}}
        <x-filament::section>
            <x-slot name="heading">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gray-100 dark:bg-gray-700 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">Guru Les Tersedia</h2>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $this->guruLes->total }} guru ditemukan</p>
                        </div>
                    </div>
                </div>
            </x-slot>

            @if($this->guruLes->data->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($this->guruLes->data as $guru)
                        <div class="group bg-white dark:bg-gray-800 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-gray-300 dark:hover:border-gray-600 cursor-pointer" 
                            wire:click="selectGuru({{ $guru->id }})">
                            
                            {{-- Header Sederhana --}}
                            <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        {{-- Avatar Minimalis --}}
                                        <div class="relative">
                                            <div class="w-12 h-12 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                                                <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                                </svg>
                                            </div>
                                            {{-- Status Online --}}
                                            <div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-green-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                                        </div>
                                        
                                        <div class="flex-1">
                                            <h3 class="font-bold text-base text-gray-900 dark:text-gray-100 truncate">{{ $guru->name }}</h3>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $guru->subject }}</p>
                                        </div>
                                    </div>
                                    
                                    @if(isset($guru->distance))
                                        <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-xs font-medium">
                                            {{ number_format($guru->distance, 1) }} km
                                        </span>
                                    @endif
                                </div>
                                
                                {{-- Rating --}}
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= 4 ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }}" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    @endfor
                                    <span class="ml-2 text-xs text-gray-600 dark:text-gray-400 font-medium">4.8 (24)</span>
                                </div>
                            </div>
                            
                            {{-- Content --}}
                            <div class="p-6">
                                {{-- Harga --}}
                                <div class="flex items-baseline justify-between mb-4">
                                    <div>
                                        <span class="text-2xl font-bold text-gray-900 dark:text-gray-100">Rp 150.000</span>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">/jam</span>
                                    </div>
                                    <div class="px-2 py-1 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 rounded text-xs font-medium">
                                        Tersedia
                                    </div>
                                </div>
                                
                                {{-- Info List --}}
                                <div class="space-y-2 mb-4">
                                    <div class="flex items-center text-xs text-gray-600 dark:text-gray-400">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                                        </svg>
                                        {{ $guru->whatsapp }}
                                    </div>
                                    
                                    @if($guru->latitude && $guru->longitude)
                                        <div class="flex items-center text-xs text-gray-600 dark:text-gray-400">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                            </svg>
                                            Lokasi tersedia
                                        </div>
                                    @endif
                                    
                                    <div class="flex items-center text-xs text-gray-600 dark:text-gray-400">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                        Pengalaman 5+ tahun
                                    </div>
                                </div>
                                
                                {{-- Tags --}}
                                <div class="flex flex-wrap gap-1.5 mb-4">
                                    <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded text-xs">Berpengalaman</span>
                                    <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded text-xs">Sabar</span>
                                    <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded text-xs">Interaktif</span>
                                </div>
                                
                                {{-- Action Buttons --}}
                                <div class="flex space-x-2">
                                    <button wire:click.stop="selectGuru({{ $guru->id }})" 
                                            class="flex-1 bg-gray-900 dark:bg-gray-700 hover:bg-gray-800 dark:hover:bg-gray-600 text-white font-medium py-2.5 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center text-sm">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        Lihat Detail
                                    </button>
                                    
                                    <a href="{{ $guru->whatsapp_link }}" 
                                    target="_blank"
                                    onclick="event.stopPropagation()"
                                    class="bg-green-600 hover:bg-green-700 text-white font-medium py-2.5 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination tetap sama --}}
                @if($this->guruLes->last_page > 1)
                    <div class="flex justify-center items-center mt-8 space-x-4">
                        <x-filament::button
                            wire:click="previousPage"
                            :disabled="!$this->guruLes->has_previous_page"
                            color="gray"
                            size="sm"
                            icon="heroicon-o-chevron-left"
                        >
                            Sebelumnya
                        </x-filament::button>
                        
                        <div class="flex items-center space-x-2">
                            @for($i = max(1, $this->guruLes->current_page - 2); $i <= min($this->guruLes->last_page, $this->guruLes->current_page + 2); $i++)
                                <button wire:click="gotoPage({{ $i }})" 
                                        class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ $i == $this->guruLes->current_page ? 'bg-gray-900 dark:bg-gray-700 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                                    {{ $i }}
                                </button>
                            @endfor
                        </div>
                        
                        <x-filament::button
                            wire:click="nextPage"
                            :disabled="!$this->guruLes->has_more_pages"
                            color="gray"
                            size="sm"
                            icon="heroicon-o-chevron-right"
                        >
                            Selanjutnya
                        </x-filament::button>
                    </div>
                @endif
            @else
                {{-- Empty State tetap sama --}}
                <div class="text-center py-16">
                    <div class="bg-gray-100 dark:bg-gray-700 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">Tidak ada guru les ditemukan</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">Coba ubah kriteria pencarian atau perluas radius pencarian Anda.</p>
                    <x-filament::button wire:click="clearLocation" color="gray">
                        Reset Pencarian
                    </x-filament::button>
                </div>
            @endif
        </x-filament::section>
    </div>

    {{-- Enhanced Modal - Simple & Elegant --}}
    <x-filament::modal 
        id="guru-detail-modal"
        width="4xl"
        :visible.live="$showGuruDetail"
        wire:model="showGuruDetail"
    >
        <x-slot name="heading">
            @if($selectedGuru)
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-600 dark:text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $selectedGuru->name }}</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $selectedGuru->subject }}</p>
                </div>
            </div>
            @else
            <div>Detail Guru</div>
            @endif
        </x-slot>

        @if($selectedGuru)
        <div class="space-y-6">
            {{-- Rating Section --}}
            <div class="flex items-center justify-between py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center space-x-2">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= 4 ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }}" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    @endfor
                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400 ml-2">4.8 (24 ulasan)</span>
                </div>
                <div class="px-3 py-1 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 rounded-full text-sm font-medium">
                    Tersedia
                </div>
            </div>

            {{-- Info Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kontak --}}
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Kontak</h3>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3 text-sm">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                            </svg>
                            <span class="text-gray-900 dark:text-gray-100 font-mono">{{ $selectedGuru->whatsapp }}</span>
                        </div>
                    </div>
                </div>

                {{-- Pengalaman --}}
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Pengalaman</h3>
                    <div class="flex items-center space-x-3 text-sm">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        <span class="text-gray-900 dark:text-gray-100">5+ Tahun</span>
                    </div>
                </div>

                {{-- Lokasi --}}
                @if($selectedGuru->latitude && $selectedGuru->longitude)
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Lokasi</h3>
                    <div class="space-y-2">
                        <div class="flex items-center space-x-3 text-sm">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                            <span class="text-gray-600 dark:text-gray-400 text-xs">{{ number_format($selectedGuru->latitude, 4) }}, {{ number_format($selectedGuru->longitude, 4) }}</span>
                        </div>
                        @if(isset($selectedGuru->distance))
                        <div class="text-sm text-gray-900 dark:text-gray-100">
                            {{ number_format($selectedGuru->distance, 1) }} km dari Anda
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Harga --}}
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Tarif</h3>
                    <div class="space-y-2">
                        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">Rp 150.000</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">per jam</div>
                    </div>
                </div>
            </div>

            {{-- Keahlian --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Keahlian</h3>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-sm">Berpengalaman</span>
                    <span class="px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-sm">Sabar</span>
                    <span class="px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-sm">Metode Menarik</span>
                    <span class="px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-sm">Interaktif</span>
                </div>
            </div>

            {{-- Paket Hemat (Optional) --}}
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">Paket 4 Sesi</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Hemat Rp 50.000</div>
                    </div>
                    <div class="text-right">
                        <div class="text-xl font-bold text-gray-900 dark:text-gray-100">Rp 550.000</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 line-through">Rp 600.000</div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        <x-slot name="footerActions">
            @if($selectedGuru)
            <div class="flex space-x-3 w-full">
                <x-filament::button
                    tag="a"
                    :href="$selectedGuru->whatsapp_link"
                    target="_blank"
                    color="success"
                    icon="heroicon-o-chat-bubble-left-ellipsis"
                    class="flex-1"
                    size="lg"
                >
                    Hubungi via WhatsApp
                </x-filament::button>
                
                <x-filament::button
                    wire:click="closeGuruDetail"
                    color="gray"
                    size="lg"
                >
                    Tutup
                </x-filament::button>
            </div>
            @endif
        </x-slot>
    </x-filament::modal>

    @push('scripts')
    <script>
        let map = null;
        let markers = [];
        let searchMarker = null;

        function loadScript(src) {
            return new Promise((resolve, reject) => {
                if (document.querySelector(`script[src="${src}"]`)) {
                    resolve();
                    return;
                }
                const script = document.createElement('script');
                script.src = src;
                script.onload = resolve;
                script.onerror = reject;
                document.head.appendChild(script);
            });
        }

        function loadCSS(href) {
            if (!document.querySelector(`link[href="${href}"]`)) {
                const link = document.createElement('link');
                link.rel = 'stylesheet';
                link.href = href;
                document.head.appendChild(link);
            }
        }

        async function initializeMap() {
            if (!document.getElementById('map-guru-les')) return;
            
            try {
                loadCSS('https://unpkg.com/leaflet@1.9.4/dist/leaflet.css');

                if (typeof L === 'undefined') {
                    await loadScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js');
                }

                setTimeout(() => {
                    createMap();
                }, 100);

            } catch (error) {
                console.error('Error loading map scripts:', error);
            }
        }

        function createMap() {
            const mapElement = document.getElementById('map-guru-les');
            if (!mapElement || map) return;

            map = L.map('map-guru-les').setView([-6.200000, 106.816666], 12);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            // Add click event for location search
            map.on('click', function(e) {
                const lat = e.latlng.lat;
                const lng = e.latlng.lng;

                // Remove previous search marker
                if (searchMarker) {
                    map.removeLayer(searchMarker);
                }

                // Add new search marker
                searchMarker = L.circleMarker([lat, lng], {
                    radius: 10,
                    fillColor: '#ef4444',
                    color: '#ffffff',
                    weight: 3,
                    opacity: 1,
                    fillOpacity: 0.8
                }).addTo(map);

                searchMarker.bindPopup('🔍 Mencari guru les di sekitar lokasi ini...').openPopup();

                // Update component
                @this.setLocation(lat, lng);
            });

            loadGuruMarkers();

            setTimeout(() => {
                map.invalidateSize();
            }, 200);
        }

        function loadGuruMarkers(freshData = null) {
            if (!map) return;

            // Clear existing markers
            markers.forEach(marker => map.removeLayer(marker));
            markers = [];

            // Get guru data - use fresh data if provided, otherwise get from Livewire
            const guruData = freshData || @json($this->allGuruForMap);

            // Custom icon for guru markers
            const guruIcon = L.divIcon({
                html: `
                    <div class="bg-blue-600 text-white rounded-full w-10 h-10 flex items-center justify-center shadow-lg border-2 border-white">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                `,
                className: 'custom-guru-marker',
                iconSize: [40, 40],
                iconAnchor: [20, 40]
            });

            // Add markers for each guru
            guruData.forEach(function(guru) {
                const marker = L.marker([guru.latitude, guru.longitude], { icon: guruIcon }).addTo(map);
                
                const popupContent = `
                    <div class="p-4 min-w-[280px] max-w-sm">
                        <div class="flex items-center space-x-3 mb-3">
                            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-orange-600 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-gray-900">${guru.name}</h3>
                                <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium">
                                    ${guru.subject}
                                </span>
                            </div>
                        </div>
                        
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Tarif:</span>
                                <span class="font-bold text-green-600">Rp 150.000/jam</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Rating:</span>
                                <div class="flex items-center">
                                    <span class="text-yellow-500">★★★★★</span>
                                    <span class="text-sm text-gray-600 ml-1">4.8</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">WhatsApp:</span>
                                <span class="text-sm font-mono">${guru.whatsapp}</span>
                            </div>
                        </div>
                        
                        <a href="${guru.whatsapp_link}" target="_blank" 
                           class="block w-full bg-green-500 hover:bg-green-600 text-white text-center font-semibold py-2 px-4 rounded-lg transition-colors duration-200">
                            💬 Hubungi Sekarang
                        </a>
                    </div>
                `;
                
                marker.bindPopup(popupContent, {
                    maxWidth: 300,
                    className: 'custom-popup'
                });
                markers.push(marker);
            });

            // Fit map to show all markers if there are any
            if (markers.length > 0) {
                const group = new L.featureGroup(markers);
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }

        // Listen for Livewire events
        document.addEventListener('livewire:init', () => {
            initializeMap();

            // Listen for data updates from Livewire
            Livewire.on('update-guru-markers', async (event) => {
                if (map) {
                    setTimeout(async () => {
                        // Get fresh data using Livewire's entangle or call method
                        try {
                            const freshData = await @this.call('getAllGuruForMap');
                            loadGuruMarkers(freshData);
                        } catch (error) {
                            console.error('Error getting fresh data:', error);
                            // Fallback: reload the page data
                            location.reload();
                        }
                    }, 100);
                }
            });

            // Map toggle event
            Livewire.on('map-toggled', () => {
                setTimeout(() => {
                    const mapElement = document.getElementById('map-guru-les');
                    if (mapElement) {
                        // Reset map variable and reinitialize
                        if (map) {
                            map.remove();
                            map = null;
                            markers = [];
                            searchMarker = null;
                        }
                        initializeMap();
                    }
                }, 100);
            });
        });

        // Update markers when Livewire updates the component
        document.addEventListener('livewire:updated', async () => {
            if (map && document.getElementById('map-guru-les')) {
                setTimeout(async () => {
                    try {
                        const freshData = await @this.call('getAllGuruForMap');
                        console.log('Updated - Fresh data:', freshData);
                        loadGuruMarkers(freshData);
                    } catch (error) {
                        console.error('Error in livewire:updated:', error);
                    }
                }, 200);
            }
        });

        // Watch for map visibility changes
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList') {
                    const mapElement = document.getElementById('map-guru-les');
                    if (mapElement && !map) {
                        setTimeout(initializeMap, 100);
                    }
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    </script>
    @endpush
</x-filament-panels::page>