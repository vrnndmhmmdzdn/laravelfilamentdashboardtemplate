<x-filament-panels::page>
    <x-filament::section>
        <div wire:ignore>
            {{-- Map Container --}}
            <div id="map-heatmap" class="w-full h-80 sm:h-96 md:h-[500px] lg:h-[600px] min-h-80 rounded-lg border max-w-full"
                style="z-index: 1 !important; position: relative;"></div>
        </div>
    </x-filament::section>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data lokasi dari Livewire
            const locations = @js($this->getLocations());
            let map = null;
            let heatLayer = null;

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

            // Function untuk inisialisasi map
            async function initializeMap() {
                try {
                    // Load CSS files
                    loadCSS('https://unpkg.com/leaflet@1.9.4/dist/leaflet.css');

                    // Load Leaflet JS jika belum ada
                    if (typeof L === 'undefined') {
                        await loadScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js');
                    }

                    // Load Leaflet.heat plugin
                    if (typeof L.heatLayer === 'undefined') {
                        await loadScript('https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js');
                    }

                    // Tunggu sebentar untuk memastikan DOM ready
                    setTimeout(() => {
                        createMap();
                    }, 100);

                } catch (error) {
                    console.error('Error loading map scripts:', error);
                }
            }

            // Function untuk membuat map
            function createMap() {
                const mapElement = document.getElementById('map-heatmap');
                if (!mapElement) {
                    console.error('Map element not found');
                    return;
                }

                // Initialize map (centered on Jakarta, Indonesia)
                map = L.map('map-heatmap').setView([-6.200000, 106.816666], 11);
                
                // Add tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);

                // Prepare heatmap data
                if (locations && locations.length > 0) {
                    const heatmapData = locations.map(location => [
                        location.latitude,
                        location.longitude,
                        location.intensity || 1.0
                    ]);

                    // Create heatmap layer dengan style seperti contoh gambar
                    heatLayer = L.heatLayer(heatmapData, {
                        radius: 40,
                        blur: 25,
                        maxZoom: 17,
                        max: 0.8,
                        minOpacity: 0.6,
                        gradient: {
                            0.0: 'rgba(0, 0, 255, 0)',      // Transparan
                            0.2: 'rgba(0, 0, 255, 0.7)',    // Biru
                            0.3: 'rgba(0, 255, 255, 0.8)',  // Cyan
                            0.4: 'rgba(0, 255, 0, 0.85)',   // Hijau
                            0.5: 'rgba(255, 255, 0, 0.9)',  // Kuning
                            0.6: 'rgba(255, 200, 0, 0.95)', // Kuning-Oranye
                            0.8: 'rgba(255, 100, 0, 1)',    // Oranye
                            1.0: 'rgba(255, 0, 0, 1)'       // Merah
                        }
                    }).addTo(map);

                    // Fit map to show all points
                    const bounds = L.latLngBounds(locations.map(loc => [loc.latitude, loc.longitude]));
                    map.fitBounds(bounds.pad(0.1));
                } else {
                    console.warn('No locations found');
                }

                // Invalidate size untuk memastikan map render dengan benar
                setTimeout(() => {
                    map.invalidateSize();
                }, 200);
            }

            // Initialize map
            initializeMap();
        });
    </script>
    @endpush
</x-filament-panels::page>