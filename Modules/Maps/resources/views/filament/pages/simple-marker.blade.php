<x-filament-panels::page>
   <x-filament::section>
        <div 
            wire:ignore
            x-data="{
                locations: @js($this->getLocations()),
                map: null,

                async loadMapScript() {
                    return new Promise((resolve) => {
                        if (!document.querySelector('link[href*=\'leaflet\']')) {
                            const link = document.createElement('link');
                            link.rel = 'stylesheet';
                            link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                            document.head.appendChild(link);
                        }

                        if (typeof L === 'undefined') {
                            const script = document.createElement('script');
                            script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                            script.onload = () => resolve();
                            document.head.appendChild(script);
                        } else {
                            resolve();
                        }
                    });
                },

                async initMap() {
                    await this.loadMapScript();
                    
                    setTimeout(() => {
                        const mapElement = document.getElementById('map');
                        if (!mapElement) return;

                        this.map = L.map('map').setView([-6.200000, 106.816666], 11);
                        
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenStreetMap contributors'
                        }).addTo(this.map);

                        if (this.locations && this.locations.length > 0) {
                            this.locations.forEach(driver => {
                                L.marker([driver.latitude, driver.longitude])
                                    .addTo(this.map)
                                    .bindPopup('Driver: ' + driver.name);
                            });
                        }

                        this.map.invalidateSize();
                    }, 100);
                }
            }"
            x-init="initMap()"
            class="relative w-full overflow-hidden"
        >
            <div 
                id="map" 
                class="w-full h-80 sm:h-96 md:h-[500px] lg:h-[600px] min-h-80 rounded-lg border max-w-full"
                style="z-index: 1 !important; position: relative;"
            ></div>
        </div>
    </x-filament::section>
</x-filament-panels::page>