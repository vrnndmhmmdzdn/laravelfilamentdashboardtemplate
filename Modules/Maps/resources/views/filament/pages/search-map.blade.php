<x-filament-panels::page>
    {{-- Map Section --}}
    <x-filament::section>
        <div wire:ignore>
            {{-- Info Box --}}
            <div class="mb-4 p-4 bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-950 dark:to-cyan-950 border border-blue-200 dark:border-blue-800 rounded-lg">
                <p class="text-sm text-blue-700 dark:text-blue-300">
                    Menampilkan <strong id="stats-display">{{ $this->getStats()['total'] }}</strong> lokasi.
                </p>
            </div>

            {{-- Map Container dengan Search Box --}}
            <div style="position: relative;">
                <div id="map-search" class="w-full h-80 sm:h-96 md:h-[500px] lg:h-[600px] min-h-80 rounded-lg border max-w-full"
                style="z-index: 1 !important; position: relative;"></div>
                
                {{-- Search Box Overlay --}}
                <div style="position: absolute; top: 10px; left: 50px; right: 50px; z-index: 1000; max-width: 400px;">
                    <div style="background: white; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); padding: 12px;">
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <div style="flex: 1; position: relative;">
                                <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 18px;">🔍</span>
                                <input 
                                    type="text" 
                                    id="map-search-input"
                                    placeholder="Ketik nama lokasi..."
                                    style="width: 100%; padding: 10px 12px 10px 40px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 14px; outline: none;"
                                    onfocus="this.style.borderColor='#3b82f6'"
                                    onblur="this.style.borderColor='#e5e7eb'"
                                >
                            </div>
                            <button 
                                id="clear-search-btn"
                                style="padding: 10px 14px; background: #ef4444; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;"
                                onmouseover="this.style.background='#dc2626'"
                                onmouseout="this.style.background='#ef4444'"
                                title="Clear"
                            >
                                ✕
                            </button>
                        </div>
                        <div id="search-results-info" style="margin-top: 8px; padding: 8px; background: #dbeafe; border-radius: 4px; font-size: 12px; color: #1e40af; display: none;">
                            ✓ Ditemukan: <strong id="filtered-count" style="font-size: 14px;">0</strong> lokasi
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </x-filament::section>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let map = null;
            let markersLayer = null;
            let allLocations = @js($this->getFilteredLocations());
            let filteredLocations = [...allLocations];

            // Function untuk load script secara dinamis
            function loadScript(src) {
                return new Promise((resolve, reject) => {
                    const script = document.createElement('script');
                    script.src = src;
                    script.onload = resolve;
                    script.onerror = reject;
                    document.head.appendChild(script);
                });
            }

            // Function untuk load CSS secara dinamis
            function loadCSS(href) {
                if (!document.querySelector(`link[href="${href}"]`)) {
                    const link = document.createElement('link');
                    link.rel = 'stylesheet';
                    link.href = href;
                    document.head.appendChild(link);
                }
            }

            // Function untuk filter locations
            function filterLocations(searchTerm) {
                if (!searchTerm || searchTerm.trim() === '') {
                    filteredLocations = [...allLocations];
                    document.getElementById('search-results-info').style.display = 'none';
                } else {
                    const term = searchTerm.toLowerCase();
                    filteredLocations = allLocations.filter(location => 
                        location.name.toLowerCase().includes(term)
                    );
                    
                    // Show results info
                    document.getElementById('filtered-count').textContent = filteredLocations.length;
                    document.getElementById('search-results-info').style.display = 'block';
                }
                
                updateMarkers(filteredLocations);
            }

            // Function untuk inisialisasi map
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
                }
            }

            // Function untuk membuat map
            function createMap() {
                const mapElement = document.getElementById('map-search');
                if (!mapElement) {
                    console.error('Map element not found');
                    return;
                }

                // Initialize map
                map = L.map('map-search').setView([@js($centerLat), @js($centerLng)], 12);
                
                // Add tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);

                // Create markers layer
                markersLayer = L.layerGroup().addTo(map);

                // Load initial locations
                updateMarkers(allLocations);

                // Setup search functionality
                setupSearch();

                // Invalidate size
                setTimeout(() => {
                    map.invalidateSize();
                }, 200);
            }

            // Function untuk setup search
            function setupSearch() {
                const searchInput = document.getElementById('map-search-input');
                const clearBtn = document.getElementById('clear-search-btn');

                // Search dengan debounce
                let debounceTimer;
                searchInput.addEventListener('input', function() {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        filterLocations(this.value);
                    }, 300);
                });

                // Clear button
                clearBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    filterLocations('');
                });

                // Enter key
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        filterLocations(this.value);
                    }
                });
            }

            // Function untuk update markers
            function updateMarkers(locations) {
                // Clear existing markers
                if (markersLayer) {
                    markersLayer.clearLayers();
                }

                if (!locations || locations.length === 0) {
                    console.warn('No locations to display');
                    return;
                }

                const bounds = [];

                console.log('Total markers added:', locations.length);

                locations.forEach((location, index) => {
                    const iconHtml = `
                        <div style="background-color: #3b82f6; width: 35px; height: 35px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                            📍
                        </div>
                    `;

                    const divIcon = L.divIcon({
                        html: iconHtml,
                        className: '',
                        iconSize: [35, 35],
                        iconAnchor: [17.5, 17.5]
                    });

                    const popupContent = `
                        <div class="p-3" style="min-width: 200px;">
                            <div class="flex items-center gap-2 mb-2">
                                <span style="font-size: 24px;">📍</span>
                            </div>
                            <h3 class="font-bold text-base mb-2 text-gray-900">${location.name}</h3>
                            <div class="text-xs text-gray-600 space-y-1">
                                <p><strong>ID:</strong> ${location.id}</p>
                                <p><strong>Latitude:</strong> ${location.latitude}</p>
                                <p><strong>Longitude:</strong> ${location.longitude}</p>
                            </div>
                        </div>
                    `;

                    const marker = L.marker([location.latitude, location.longitude], { icon: divIcon })
                        .bindPopup(popupContent);

                    markersLayer.addLayer(marker);
                    bounds.push([location.latitude, location.longitude]);
                    console.log(`Marker ${index + 1}: ${location.name} (${location.latitude}, ${location.longitude})`);
                });

                // Fit map to markers
                if (bounds.length > 0) {
                    map.fitBounds(bounds, { padding: [50, 50] });
                }

                // Update stats display
                document.getElementById('stats-display').textContent = locations.length;
            }

            // Initialize map
            initializeMap();
        });
    </script>
    @endpush
</x-filament-panels::page>