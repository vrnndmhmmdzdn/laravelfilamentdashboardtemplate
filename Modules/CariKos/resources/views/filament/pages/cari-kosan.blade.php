<x-filament-panels::page>
    <div>
        {{-- Search and Filter Section --}}
        <x-filament::section>
            <x-slot name="heading">
                Pencarian & Filter
            </x-slot>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                {{-- Search Input --}}
                <div class="lg:col-span-2">
                    <x-filament::input.wrapper>
                        <x-filament::input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Cari nama kosan atau alamat..."
                        />
                    </x-filament::input.wrapper>
                </div>

                {{-- Kota Filter --}}
                <div>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="selectedKota">
                            <option value="">Semua Kota</option>
                            @foreach($this->kotaOptions as $kota)
                                <option value="{{ $kota }}">{{ $kota }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                {{-- Price Range --}}
                <div>
                    <div class="flex space-x-2">
                        <x-filament::input.wrapper>
                            <x-filament::input
                                type="number"
                                wire:model.live.debounce.500ms="minHarga"
                                placeholder="Harga Min"
                            />
                        </x-filament::input.wrapper>
                        <x-filament::input.wrapper>
                            <x-filament::input
                                type="number"
                                wire:model.live.debounce.500ms="maxHarga"
                                placeholder="Harga Max"
                            />
                        </x-filament::input.wrapper>
                    </div>
                </div>

                {{-- Min Rooms --}}
                <div>
                    <x-filament::input.wrapper>
                        <x-filament::input
                            type="number"
                            wire:model.live.debounce.500ms="minKamar"
                            placeholder="Min Kamar"
                        />
                    </x-filament::input.wrapper>
                </div>
            </div>

            {{-- Clear Filters Button --}}
            <div class="mt-4 flex justify-end">
                <x-filament::button
                    color="gray"
                    wire:click="clearFilters"
                >
                    Clear Filters
                </x-filament::button>
            </div>
        </x-filament::section>

        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
            {{-- Map Section --}}
            <div class="lg:col-span-2">
                <x-filament::section>
                    <x-slot name="heading">
                        Peta Lokasi Kosan
                    </x-slot>
                    
                    <x-slot name="description">
                        {{ $this->allKosansForMap->count() }} kosan ditemukan
                    </x-slot>
                    
                    {{-- Map Container --}}
                    <div id="map-container" class="w-full h-80 sm:h-96 md:h-[500px] lg:h-[600px] min-h-80 rounded-lg border max-w-full"
                style="z-index: 1 !important; position: relative;" wire:ignore>
                        <div id="loading-map" class="absolute inset-0 flex items-center justify-center bg-gray-100 z-10">
                            <div class="text-center">
                                <x-filament::loading-indicator class="h-8 w-8 mb-2" />
                                <p class="text-gray-600 text-sm">Memuat peta...</p>
                            </div>
                        </div>
                        <div id="map-cari-kosan" style="height: 100%; width: 100%;"></div>
                    </div>
                </x-filament::section>
            </div>

            {{-- Kosan List Section --}}
            <div class="lg:col-span-1">
                <x-filament::section>
                    <x-slot name="heading">
                        Daftar Kosan
                    </x-slot>
                    
                    <x-slot name="description">
                        {{ $this->kosans->total() }} kosan tersedia
                    </x-slot>
                    
                    <div class="max-h-96 overflow-y-auto space-y-3">
                        @forelse($this->kosans as $kosan)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 cursor-pointer transition-colors overflow-hidden" 
                                 wire:click="showKosanDetail({{ $kosan->id }})"
                                 onclick="focusOnMarker({{ $kosan->latitude }}, {{ $kosan->longitude }})">
                                
                                {{-- Kosan Image --}}
                                <div class="relative h-32 w-full">
                                    <img src="{{ $this->getRandomKosanImage($kosan->id) }}" 
                                         alt="{{ $kosan->nama }}" 
                                         class="w-full h-full object-cover">
                                    <div class="absolute top-2 right-2">
                                        <x-filament::badge color="primary" size="sm">
                                            {{ $kosan->kota }}
                                        </x-filament::badge>
                                    </div>
                                    <div class="absolute bottom-2 left-2">
                                        <span class="bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">
                                            {{ $kosan->formatted_harga }}
                                        </span>
                                    </div>
                                </div>
                                
                                {{-- Kosan Info --}}
                                <div class="p-4">
                                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1 text-sm">{{ $kosan->nama }}</h3>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mb-2">{{ Str::limit($kosan->alamat, 40) }}</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs text-gray-500">{{ $kosan->jumlah_kamar }} kamar</span>
                                        <x-filament::button
                                            size="xs"
                                            color="success"
                                            tag="a"
                                            :href="$kosan->whatsapp_link"
                                            target="_blank"
                                            icon="heroicon-o-chat-bubble-left-ellipsis"
                                        >
                                            WA
                                        </x-filament::button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-500">
                                <x-heroicon-o-building-office-2 class="mx-auto h-12 w-12 text-gray-400 mb-4" />
                                <p class="font-medium">Tidak ada kosan yang ditemukan</p>
                                <p class="text-sm mt-1">Coba ubah filter pencarian Anda</p>
                            </div>
                        @endforelse
                    </div>
                    
                    {{-- Pagination --}}
                    @if($this->kosans->hasPages())
                        <div class="mt-4 border-t border-gray-200 dark:border-gray-700 pt-4">
                            <x-filament::pagination :paginator="$this->kosans" />
                        </div>
                    @endif
                </x-filament::section>
            </div>
        </div>
    </div>

    {{-- Kosan Detail Modal --}}
    @if($showDetail && $selectedKosan)
        <x-filament::modal
            id="kosan-detail-modal"
            :visible="$showDetail"
            width="2xl"
        >
            <x-slot name="heading">
                {{ $selectedKosan->nama }}
            </x-slot>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-700 dark:text-gray-300 mb-3">Informasi Kosan</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-600 dark:text-gray-400">Kota:</span>
                            <span class="text-gray-900 dark:text-white">{{ $selectedKosan->kota }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-600 dark:text-gray-400">Alamat:</span>
                            <span class="text-gray-900 dark:text-white text-right">{{ $selectedKosan->alamat }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-600 dark:text-gray-400">Harga:</span>
                            <span class="text-lg font-bold text-primary-600">{{ $selectedKosan->formatted_harga }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-600 dark:text-gray-400">Jumlah Kamar:</span>
                            <span class="text-gray-900 dark:text-white">{{ $selectedKosan->jumlah_kamar }} kamar</span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="font-semibold text-gray-700 dark:text-gray-300 mb-3">Kontak</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="font-medium text-gray-600 dark:text-gray-400">WhatsApp:</span>
                            <span class="text-gray-900 dark:text-white">{{ $selectedKosan->whatsapp }}</span>
                        </div>
                        <x-filament::button
                            tag="a"
                            :href="$selectedKosan->whatsapp_link"
                            target="_blank"
                            color="success"
                            icon="heroicon-o-chat-bubble-left-ellipsis"
                            class="w-full"
                        >
                            Hubungi via WhatsApp
                        </x-filament::button>
                    </div>
                </div>
            </div>
            
            <x-slot name="footerActions">
                <x-filament::button
                    color="gray"
                    wire:click="closeDetail"
                >
                    Tutup
                </x-filament::button>
            </x-slot>
        </x-filament::modal>
    @endif

    {{-- Map Scripts --}}
    @push('scripts')
    <script>
        let map = null;
        let markers = [];
        let currentPopup = null;
        let currentKosans = @json($this->allKosansForMap);

        document.addEventListener('DOMContentLoaded', function() {
            initializeMap();
        });

        // Listen for Livewire events
        document.addEventListener('livewire:init', () => {
            Livewire.on('update-map-center', (event) => {
                if (map && event.center) {
                    map.panTo(event.center);
                }
            });

            Livewire.on('show-kosan-detail', (event) => {
                const kosan = event.kosan;
                if (map && kosan.latitude && kosan.longitude) {
                    map.panTo([kosan.latitude, kosan.longitude]);
                }
            });

            // Listen for map markers update
            Livewire.on('update-map-markers', (event) => {
                if (map && event.kosans) {
                    currentKosans = event.kosans;
                    addKosanMarkers(event.kosans);
                }
            });
        });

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
                document.getElementById('loading-map').innerHTML = '<p class="text-red-600">Error loading map</p>';
            }
        }

        function createMap() {
            const mapElement = document.getElementById('map-cari-kosan');
            if (!mapElement) {
                console.error('Map element not found');
                return;
            }

            // Hide loading indicator
            document.getElementById('loading-map').style.display = 'none';

            map = L.map('map-cari-kosan').setView(@json($this->mapCenter), {{ $this->mapZoom }});
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            // Add markers for all kosans
            addKosanMarkers();

            setTimeout(() => {
                map.invalidateSize();
            }, 200);
        }

        function addKosanMarkers(kosansData = null) {
            // Clear existing markers
            markers.forEach(marker => {
                map.removeLayer(marker);
            });
            markers = [];

            const kosans = kosansData || currentKosans;
            
            console.log('Adding markers for', kosans.length, 'kosans');
            
            kosans.forEach(kosan => {
                if (kosan.latitude && kosan.longitude) {
                    const marker = L.circleMarker([kosan.latitude, kosan.longitude], {
                        radius: 8,
                        fillColor: '#3b82f6',
                        color: '#ffffff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(map);

                    // Get random image for this kosan
                    const images = [
                        'https://plus.unsplash.com/premium_photo-1676823553207-758c7a66e9bb?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cm9vbXxlbnwwfHwwfHx8MA%3D%3D',
                        'https://images.unsplash.com/photo-1554995207-c18c203602cb?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                        'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cm9vbXxlbnwwfHwwfHx8MA%3D%3D',
                        'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8cm9vbXxlbnwwfHwwfHx8MA%3D%3D',
                        'https://images.unsplash.com/photo-1631049421450-348ccd7f8949?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8cm9vbXxlbnwwfHwwfHx8MA%3D%3D'
                    ];
                    const kosanImage = images[kosan.id % images.length];

                    const popupContent = `
                        <div style="padding: 12px; min-width: 280px; max-width: 320px;">
                            <div style="margin-bottom: 12px;">
                                <img src="${kosanImage}" alt="${kosan.nama}" style="width: 100%; height: 120px; object-fit: cover; border-radius: 8px;">
                            </div>
                            <h3 style="font-size: 16px; font-weight: 700; color: #111827; margin: 0 0 8px 0;">${kosan.nama}</h3>
                            <p style="font-size: 13px; color: #6b7280; margin: 0 0 8px 0;">${kosan.alamat}</p>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <span style="font-size: 16px; font-weight: 700; color: #3b82f6;">${kosan.formatted_harga}</span>
                                <span style="font-size: 12px; color: #6b7280;">${kosan.jumlah_kamar} kamar</span>
                            </div>
                            <div style="margin-bottom: 12px;">
                                <span style="background: #dbeafe; color: #1e40af; font-size: 11px; padding: 4px 8px; border-radius: 12px;">${kosan.kota}</span>
                            </div>
                            <div style="display: flex; gap: 8px;">
                                <button onclick="Livewire.dispatch('showKosanDetail', {kosanId: ${kosan.id}})" 
                                        style="flex: 1; background: #3b82f6; color: white; border: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; cursor: pointer;">
                                    Detail
                                </button>
                                <a href="${kosan.whatsapp_link}" target="_blank" 
                                   style="flex: 1; background: #10b981; color: white; text-decoration: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; text-align: center;">
                                    WhatsApp
                                </a>
                            </div>
                        </div>
                    `;

                    marker.bindPopup(popupContent);
                    markers.push(marker);
                }
            });
        }

        function focusOnMarker(lat, lng) {
            if (map) {
                // Don't change zoom level to prevent spinning
                map.panTo([lat, lng]);
                
                // Find and open the popup for this marker
                markers.forEach(marker => {
                    const markerLatLng = marker.getLatLng();
                    if (Math.abs(markerLatLng.lat - lat) < 0.0001 && Math.abs(markerLatLng.lng - lng) < 0.0001) {
                        marker.openPopup();
                    }
                });
            }
        }
    </script>
    @endpush
</x-filament-panels::page>