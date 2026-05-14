<x-filament-panels::page>
    <div>
        {{-- Map Section --}}
        <x-filament::section>
            <x-slot name="heading">
                Map Preview - GeoJSON Jakarta
            </x-slot>

            <div>
                <div id="map-geojson" class="w-full h-80 sm:h-96 md:h-[500px] lg:h-[600px] min-h-80 rounded-lg border max-w-full"
                style="z-index: 1 !important; position: relative;"></div>
                
                <div class="mt-3 text-xs text-gray-500 dark:text-gray-400 text-center">
                    Data GeoJSON Jakarta ditampilkan dari Livewire
                </div>
            </div>
        </x-filament::section>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data GeoJSON dari Livewire
            const sampleGeoJSON = @js($this->getSampleGeoJSON());
            let map = null;
            let geoJsonLayer = null;

            function loadScript(src) {
                return new Promise((resolve, reject) => {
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
                }
            }

            function createMap() {
                const mapElement = document.getElementById('map-geojson');
                if (!mapElement) {
                    console.error('Map element not found');
                    return;
                }

                map = L.map('map-geojson').setView([-6.2088, 106.8456], 11);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);

                setTimeout(() => {
                    map.invalidateSize();
                    loadGeoJSONFromLivewire();
                }, 200);
            }

            function loadGeoJSONFromLivewire() {
                try {
                    // Add GeoJSON layer dari Livewire
                    geoJsonLayer = L.geoJSON(sampleGeoJSON, {
                        style: function(feature) {
                            return {
                                color: feature.properties.color || '#3b82f6',
                                fillColor: feature.properties.color || '#3b82f6',
                                fillOpacity: 0.3,
                                weight: 3
                            };
                        },
                        onEachFeature: function(feature, layer) {
                            if (feature.properties && feature.properties.name) {
                                layer.bindPopup(`
                                    <div style="padding: 12px; min-width: 200px;">
                                        <h3 style="font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 8px;">
                                            ${feature.properties.name}
                                        </h3>
                                        <div style="font-size: 12px; color: #6b7280;">
                                            <p><strong>Type:</strong> ${feature.geometry.type}</p>
                                            ${feature.properties.PROVINSI ? `<p><strong>Provinsi:</strong> ${feature.properties.PROVINSI}</p>` : ''}
                                            ${feature.properties.luas ? `<p><strong>Luas:</strong> ${feature.properties.luas}</p>` : ''}
                                            ${feature.properties.kota_kabupaten ? `<p><strong>Kota/Kabupaten:</strong> ${feature.properties.kota_kabupaten}</p>` : ''}
                                        </div>
                                    </div>
                                `);
                            }
                        }
                    }).addTo(map);

                    // Fit map to GeoJSON bounds
                    map.fitBounds(geoJsonLayer.getBounds(), { padding: [50, 50] });

                } catch (error) {
                    console.error('GeoJSON load error:', error);
                }
            }

            initializeMap();
        });
    </script>
    @endpush
</x-filament-panels::page>