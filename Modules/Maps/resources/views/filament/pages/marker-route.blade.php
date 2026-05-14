<x-filament-panels::page>
    <x-filament::section>
        <div wire:ignore>
         
            
            {{-- Map Container --}}
            <div id="map-route" class="w-full h-80 sm:h-96 md:h-[500px] lg:h-[600px] min-h-80 rounded-lg border max-w-full"
                style="z-index: 1 !important; position: relative;"></div>
        </div>
    </x-filament::section>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data lokasi dari Livewire
            const locations = @js($this->getLocations());
            let map = null;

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

            // Function untuk mendapatkan rute dari API routing (OSRM)
            async function getRoute(coordinates) {
                try {
                    // Format koordinat untuk OSRM API (longitude,latitude)
                    const coordString = coordinates.map(coord => `${coord[1]},${coord[0]}`).join(';');
                    
                    // Menggunakan OSRM API (gratis dan open source)
                    const response = await fetch(`https://router.project-osrm.org/route/v1/driving/${coordString}?overview=full&geometries=geojson&steps=true`);
                    
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    const data = await response.json();
                    
                    if (data.routes && data.routes.length > 0) {
                        return {
                            coordinates: data.routes[0].geometry.coordinates.map(coord => [coord[1], coord[0]]), // Convert back to [lat, lng]
                            distance: data.routes[0].distance / 1000, // Convert to km
                            duration: data.routes[0].duration / 60, // Convert to minutes
                            steps: data.routes[0].legs.flatMap(leg => leg.steps)
                        };
                    }
                    
                    throw new Error('No route found');
                } catch (error) {
                    console.error('Error fetching route:', error);
                    // Fallback ke garis lurus jika API gagal
                    return {
                        coordinates: coordinates,
                        distance: calculateHaversineDistance(coordinates),
                        duration: null,
                        steps: []
                    };
                }
            }

            // Function fallback untuk menghitung jarak Haversine jika API gagal
            function calculateHaversineDistance(coordinates) {
                let totalDistance = 0;
                for (let i = 0; i < coordinates.length - 1; i++) {
                    const R = 6371; // Radius bumi dalam km
                    const dLat = (coordinates[i + 1][0] - coordinates[i][0]) * Math.PI / 180;
                    const dLon = (coordinates[i + 1][1] - coordinates[i][1]) * Math.PI / 180;
                    const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                        Math.cos(coordinates[i][0] * Math.PI / 180) * Math.cos(coordinates[i + 1][0] * Math.PI / 180) *
                        Math.sin(dLon/2) * Math.sin(dLon/2);
                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                    totalDistance += R * c;
                }
                return totalDistance;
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

                    // Load Leaflet Polyline Decorator untuk arrow
                    await loadScript('https://unpkg.com/leaflet-polylinedecorator@1.6.0/dist/leaflet.polylineDecorator.js');

                    // Tunggu sebentar untuk memastikan DOM ready
                    setTimeout(() => {
                        createMap();
                    }, 100);

                } catch (error) {
                    console.error('Error loading map scripts:', error);
                }
            }

            // Function untuk membuat map
            async function createMap() {
                const mapElement = document.getElementById('map-route');
                if (!mapElement) {
                    console.error('Map element not found');
                    return;
                }

                // Initialize map
                map = L.map('map-route').setView([-6.200000, 106.816666], 11);
                
                // Add tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);

                if (locations && locations.length > 0) {

                    // Create route coordinates array
                    const routeCoords = locations.map(loc => [loc.latitude, loc.longitude]);

                    // Get actual route from routing API
                    const routeData = await getRoute(routeCoords);

                    // Draw the route polyline using actual route coordinates
                    const polyline = L.polyline(routeData.coordinates, {
                        color: '#3b82f6',
                        weight: 4,
                        opacity: 0.7,
                        smoothFactor: 1
                    }).addTo(map);

                    // Add arrows to show direction
                    if (typeof L.polylineDecorator !== 'undefined') {
                        const decorator = L.polylineDecorator(polyline, {
                            patterns: [
                                {
                                    offset: '5%',
                                    repeat: 100, // Increased spacing for better visibility on actual roads
                                    symbol: L.Symbol.arrowHead({
                                        pixelSize: 12,
                                        polygon: false,
                                        pathOptions: {
                                            stroke: true,
                                            weight: 2,
                                            color: '#1e40af'
                                        }
                                    })
                                }
                            ]
                        }).addTo(map);
                    }

                    // Use actual route distance
                    const totalDistance = routeData.distance;
                    const totalDuration = routeData.duration;

                    // Add route info panel
                    const routeInfoHtml = `
                        <div style="position: absolute; top: 10px; right: 10px; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); z-index: 1000; min-width: 200px;">
                            <h4 style="margin: 0 0 10px 0; font-weight: bold; color: #1f2937;">📍 Informasi Rute</h4>
                            <div style="font-size: 14px; color: #4b5563;">
                                <p style="margin: 5px 0;"><strong>📏 Total Jarak:</strong> ${totalDistance.toFixed(2)} km</p>
                                ${totalDuration ? `<p style="margin: 5px 0;"><strong>⏱️ Estimasi Waktu:</strong> ${Math.round(totalDuration)} menit</p>` : ''}
                                <p style="margin: 5px 0;"><strong>📍 Jumlah Titik:</strong> ${locations.length}</p>
                                <p style="margin: 5px 0; font-size: 12px; color: #6b7280;">Rute mengikuti jalan sebenarnya</p>
                            </div>
                        </div>
                    `;
                    
                    // Add route info to map
                    const routeInfoControl = L.control({position: 'topright'});
                    routeInfoControl.onAdd = function(map) {
                        const div = L.DomUtil.create('div', 'route-info');
                        div.innerHTML = routeInfoHtml;
                        return div;
                    };
                    routeInfoControl.addTo(map);
                    // Add markers
                    locations.forEach((location, index) => {
                        let markerColor = '#3b82f6'; // Blue for waypoints
                        let iconHtml = `
                            <div style="background-color: ${markerColor}; width: 30px; height: 30px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px;">
                                ${index + 1}
                            </div>
                        `;

                        // First point is green
                        if (index === 0) {
                            markerColor = '#22c55e';
                            iconHtml = `
                                <div style="background-color: ${markerColor}; width: 35px; height: 35px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.4); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 16px;">
                                    🏁
                                </div>
                            `;
                        }

                        // Last point is red
                        if (index === locations.length - 1) {
                            markerColor = '#ef4444';
                            iconHtml = `
                                <div style="background-color: ${markerColor}; width: 35px; height: 35px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.4); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 16px;">
                                    🎯
                                </div>
                            `;
                        }

                        const icon = L.divIcon({
                            html: iconHtml,
                            className: '',
                            iconSize: [30, 30],
                            iconAnchor: [15, 15]
                        });

                        // Calculate distance from previous point using route data
                        let distanceFromPrev = 0;
                        let routeSegmentInfo = '';
                        
                        if (index > 0 && routeData.steps && routeData.steps.length > 0) {
                            // Try to get distance from route steps
                            const relevantSteps = routeData.steps.filter(step => step.maneuver);
                            if (relevantSteps[index - 1]) {
                                distanceFromPrev = relevantSteps[index - 1].distance / 1000; // Convert to km
                                routeSegmentInfo = `<p class="text-xs text-blue-600 mt-1">🛣️ ${relevantSteps[index - 1].maneuver.instruction || 'Lanjutkan perjalanan'}</p>`;
                            }
                        }
                        
                        // Fallback to Haversine if no route data
                        if (distanceFromPrev === 0 && index > 0) {
                            const R = 6371;
                            const dLat = (location.latitude - locations[index - 1].latitude) * Math.PI / 180;
                            const dLon = (location.longitude - locations[index - 1].longitude) * Math.PI / 180;
                            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                                Math.cos(locations[index - 1].latitude * Math.PI / 180) * Math.cos(location.latitude * Math.PI / 180) *
                                Math.sin(dLon/2) * Math.sin(dLon/2);
                            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                            distanceFromPrev = R * c;
                        }

                        const popupContent = `
                            <div class="p-3" style="min-width: 200px;">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-lg font-bold text-gray-800">#${index + 1}</span>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-semibold">
                                        ${index === 0 ? 'START' : index === locations.length - 1 ? 'END' : 'WAYPOINT'}
                                    </span>
                                </div>
                                <h3 class="font-semibold text-base mb-2 text-gray-900">${location.name}</h3>
                                <div class="text-xs text-gray-600 space-y-1">
                                    ${location.address ? `<p>📍 ${location.address}</p>` : ''}
                                    <p><strong>Lat:</strong> ${location.latitude}</p>
                                    <p><strong>Lng:</strong> ${location.longitude}</p>
                                    ${index > 0 ? `<p class="mt-2 pt-2 border-t border-gray-200"><strong>📏 Jarak dari titik sebelumnya:</strong> ${distanceFromPrev.toFixed(2)} km</p>` : ''}
                                    ${routeSegmentInfo}
                                </div>
                            </div>
                        `;

                        L.marker([location.latitude, location.longitude], { icon: icon })
                            .bindPopup(popupContent)
                            .addTo(map);
                    });

                    // Fit map to show all markers
                    map.fitBounds(polyline.getBounds().pad(0.1));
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