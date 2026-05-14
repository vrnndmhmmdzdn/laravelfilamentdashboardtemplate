<x-filament-panels::page>
   

    {{-- Map Section --}}
    <x-filament::section>
        <x-slot name="heading">
            Peta Reverse Geocoding
        </x-slot>

        <div>
            {{-- Loading Indicator --}}
            <div id="loading-container" style="display: none;" class="mb-4">
                <div class="bg-blue-50 dark:bg-blue-950 border border-blue-200 dark:border-blue-800 rounded-lg p-4 text-center">
                    <div class="animate-spin inline-block w-6 h-6 border-4 border-blue-600 border-t-transparent rounded-full mb-2"></div>
                    <p class="text-blue-700 dark:text-blue-300 font-medium text-sm">Mencari alamat...</p>
                </div>
            </div>

            {{-- Map Container --}}
            <div id="map-geocoding" class="w-full h-80 sm:h-96 md:h-[500px] lg:h-[600px] min-h-80 rounded-lg border max-w-full"
                style="z-index: 1 !important; position: relative;"></div>
            
            <div class="mt-3 text-xs text-gray-500 dark:text-gray-400 text-center">
                Klik di mana saja pada peta untuk mendapatkan alamat lokasi tersebut
            </div>
        </div>
    </x-filament::section>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let map = null;
            let currentMarker = null;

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
                const mapElement = document.getElementById('map-geocoding');
                if (!mapElement) {
                    console.error('Map element not found');
                    return;
                }

                map = L.map('map-geocoding').setView([-6.200000, 106.816666], 12);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);

                map.on('click', function(e) {
                    const lat = e.latlng.lat;
                    const lng = e.latlng.lng;

                    if (currentMarker) {
                        map.removeLayer(currentMarker);
                    }

                    currentMarker = L.circleMarker([lat, lng], {
                        radius: 10,
                        fillColor: '#ef4444',
                        color: '#ffffff',
                        weight: 3,
                        opacity: 1,
                        fillOpacity: 1
                    }).addTo(map);

                    reverseGeocode(lat, lng);
                });

                setTimeout(() => {
                    map.invalidateSize();
                }, 200);
            }

            async function reverseGeocode(lat, lng) {
                document.getElementById('loading-container').style.display = 'block';

                try {
                    const response = await fetch(
                        `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`,
                        {
                            headers: {
                                'Accept-Language': 'id'
                            }
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Geocoding failed');
                    }

                    const data = await response.json();
                    const address = data.address || {};

                    const popupContent = `
                        <div style="padding: 16px; min-width: 320px; max-width: 400px;">
                            <div style="border-bottom: 2px solid #3b82f6; padding-bottom: 12px; margin-bottom: 12px;">
                                <h3 style="font-size: 16px; font-weight: 700; color: #111827; margin: 0;">Hasil Reverse Geocoding</h3>
                            </div>
                            
                            <div style="margin-bottom: 16px;">
                                <h4 style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; margin-bottom: 6px; letter-spacing: 0.5px;">Koordinat</h4>
                                <div style="background: #f3f4f6; padding: 10px; border-radius: 6px; font-family: monospace; font-size: 13px;">
                                    <div style="margin-bottom: 4px;"><strong>Lat:</strong> ${lat.toFixed(6)}</div>
                                    <div><strong>Lng:</strong> ${lng.toFixed(6)}</div>
                                </div>
                            </div>

                            <div style="margin-bottom: 16px;">
                                <h4 style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; margin-bottom: 6px; letter-spacing: 0.5px;">Alamat Lengkap</h4>
                                <p style="font-size: 13px; color: #374151; line-height: 1.5; margin: 0; padding: 10px; background: #f9fafb; border-radius: 6px;">
                                    ${data.display_name || '-'}
                                </p>
                            </div>

                            <div>
                                <h4 style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 0.5px;">Detail Lokasi</h4>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 12px;">
                                    <div style="padding: 8px; background: #fef3c7; border-radius: 4px;">
                                        <div style="color: #92400e; font-weight: 600; margin-bottom: 2px;">Jalan</div>
                                        <div style="color: #78350f;">${address.road || '-'}</div>
                                    </div>
                                    <div style="padding: 8px; background: #dbeafe; border-radius: 4px;">
                                        <div style="color: #1e40af; font-weight: 600; margin-bottom: 2px;">Kelurahan</div>
                                        <div style="color: #1e3a8a;">${address.suburb || address.neighbourhood || '-'}</div>
                                    </div>
                                    <div style="padding: 8px; background: #dcfce7; border-radius: 4px;">
                                        <div style="color: #166534; font-weight: 600; margin-bottom: 2px;">Kota</div>
                                        <div style="color: #14532d;">${address.city || address.town || address.village || '-'}</div>
                                    </div>
                                    <div style="padding: 8px; background: #fce7f3; border-radius: 4px;">
                                        <div style="color: #9f1239; font-weight: 600; margin-bottom: 2px;">Provinsi</div>
                                        <div style="color: #831843;">${address.state || '-'}</div>
                                    </div>
                                    <div style="padding: 8px; background: #e0e7ff; border-radius: 4px;">
                                        <div style="color: #3730a3; font-weight: 600; margin-bottom: 2px;">Kode Pos</div>
                                        <div style="color: #312e81;">${address.postcode || '-'}</div>
                                    </div>
                                    <div style="padding: 8px; background: #fef2f2; border-radius: 4px;">
                                        <div style="color: #991b1b; font-weight: 600; margin-bottom: 2px;">Negara</div>
                                        <div style="color: #7f1d1d;">${address.country || '-'}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    if (currentMarker) {
                        currentMarker.bindPopup(popupContent, {
                            maxWidth: 400,
                            className: 'custom-popup'
                        }).openPopup();
                    }

                } catch (error) {
                    console.error('Geocoding error:', error);
                    if (currentMarker) {
                        currentMarker.bindPopup(`
                            <div style="padding: 16px; text-align: center;">
                                <p style="color: #dc2626; font-weight: 600; margin-bottom: 8px;">Gagal mendapatkan alamat</p>
                                <p style="color: #6b7280; font-size: 12px;">Silakan coba lagi</p>
                            </div>
                        `).openPopup();
                    }
                } finally {
                    document.getElementById('loading-container').style.display = 'none';
                }
            }

            initializeMap();
        });
    </script>

    <style>
        .leaflet-popup-content-wrapper {
            border-radius: 12px;
            padding: 0;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .leaflet-popup-content {
            margin: 0;
        }
        .custom-popup .leaflet-popup-close-button {
            font-size: 20px;
            padding: 8px 12px;
        }
    </style>
    @endpush
</x-filament-panels::page>