<x-filament-panels::page>
    <x-filament::section>
        <div wire:ignore class="w-full overflow-hidden">
            {{-- Map Container --}}
            <div id="map-cluster" class="w-full h-80 sm:h-96 md:h-[500px] lg:h-[600px] min-h-80 rounded-lg border max-w-full"
                style="z-index: 1 !important; position: relative;"></div>
            
        </div>
    </x-filament::section>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data lokasi dari Livewire
            const locations = @js($this->getLocations());
            let map = null;
            let markerClusterGroup = null;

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
                    loadCSS('https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css');
                    loadCSS('https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css');

                    // Load Leaflet JS jika belum ada
                    if (typeof L === 'undefined') {
                        await loadScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js');
                    }

                    // Load MarkerCluster JS jika belum ada
                    if (typeof L.markerClusterGroup === 'undefined') {
                        await loadScript('https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js');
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
                const mapElement = document.getElementById('map-cluster');
                if (!mapElement) {
                    console.error('Map element not found');
                    return;
                }

                // Initialize map (centered on Jakarta, Indonesia)
                map = L.map('map-cluster').setView([-6.200000, 106.816666], 11);
                
                // Add tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);

                // Create marker cluster group dengan custom icon
                markerClusterGroup = L.markerClusterGroup({
                    chunkedLoading: true,
                    chunkInterval: 200,
                    chunkDelay: 50,
                    maxClusterRadius: 80,
                    spiderfyOnMaxZoom: true,
                    showCoverageOnHover: false,
                    zoomToBoundsOnClick: true,
                    removeOutsideVisibleBounds: true,
                    animate: true,
                    animateAddingMarkers: true,
                    disableClusteringAtZoom: 16,
                    iconCreateFunction: function(cluster) {
                        const count = cluster.getChildCount();
                        let size = 'small';
                        let color = 'rgba(181, 226, 140, 0.8)';
                        
                        if (count >= 100) {
                            size = 'large';
                            color = 'rgba(241, 128, 23, 0.8)';
                        } else if (count >= 50) {
                            size = 'medium';
                            color = 'rgba(253, 156, 115, 0.8)';
                        } else if (count >= 10) {
                            size = 'medium';
                            color = 'rgba(241, 211, 87, 0.8)';
                        }
                        
                        const iconHtml = `
                            <div style="background-color: ${color}; border: 2px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #333; box-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                                <span>${count}</span>
                            </div>
                        `;
                        
                        return new L.DivIcon({
                            html: iconHtml,
                            className: `marker-cluster marker-cluster-${size}`,
                            iconSize: new L.Point(40, 40)
                        });
                    }
                });

                // Add markers to cluster group
                if (locations && locations.length > 0) {
                    locations.forEach(location => {
                        const popupContent = `
                            <div class="p-2">
                                <h3 class="font-semibold text-sm mb-1">${location.name}</h3>
                                <p class="text-xs text-gray-600">
                                    <strong>ID:</strong> ${location.id}<br>
                                    <strong>Latitude:</strong> ${location.latitude}<br>
                                    <strong>Longitude:</strong> ${location.longitude}
                                </p>
                            </div>
                        `;
                        
                        const marker = L.marker([location.latitude, location.longitude])
                            .bindPopup(popupContent);
                        
                        markerClusterGroup.addLayer(marker);
                    });

                    // Add cluster group to map
                    map.addLayer(markerClusterGroup);

                    // Fit map to show all markers
                    const group = new L.featureGroup(markerClusterGroup.getLayers());
                    map.fitBounds(group.getBounds().pad(0.1));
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