<x-filament-panels::page>
    @include('membership-gym::components.styles')

    <div>
        <x-filament::section>
            {{-- Header Info --}}
            <div class="mb-6 p-4 bg-orange-50 border border-orange-200 rounded-lg">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <x-heroicon-o-qr-code class="w-6 h-6 text-orange-600" />
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-orange-900 mb-2">
                            Scan Digital Member Card
                        </h3>
                        <div class="text-sm text-orange-800 space-y-1">
                            <p>• Arahkan kamera ke QR Code pada digital member card</p>
                            <p>• Sistem akan otomatis memvalidasi member dan kuota pertemuan</p>
                            <p>• Konfirmasi kehadiran akan muncul sebelum menyimpan data</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Scanner Container --}}
            <div class="scanner-container">
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">QR Code Scanner</h2>
                    <p class="text-gray-600">Scan member digital card untuk mencatat kehadiran</p>
                </div>

                {{-- Camera Container --}}
                <div class="camera-container mb-6" style="height: 400px;">
                    @if($isScanning)
                        <video id="qr-video" class="w-full h-full object-cover" autoplay playsinline></video>
                        <div class="scanner-overlay"></div>
                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 z-20">
                            <div class="bg-black bg-opacity-50 text-white px-4 py-2 rounded-full text-sm">
                                Arahkan kamera ke QR Code
                            </div>
                        </div>
                    @else
                        <div class="flex items-center justify-center h-full bg-gray-800">
                            <div class="text-center text-white">
                                <x-heroicon-o-camera class="w-16 h-16 mx-auto mb-4 text-gray-400" />
                                <p class="text-lg mb-2">Kamera Tidak Aktif</p>
                                <p class="text-sm text-gray-400">Klik tombol "Mulai Scan" untuk mengaktifkan kamera</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Control Buttons --}}
                <div class="flex justify-center space-x-4">
                    @if(!$isScanning)
                        <button wire:click="startScanning" class="scan-button">
                            <x-heroicon-o-play class="w-5 h-5 inline mr-2" />
                            Mulai Scan
                        </button>
                    @else
                        <button wire:click="stopScanning" class="scan-button bg-red-500 hover:bg-red-600">
                            <x-heroicon-o-stop class="w-5 h-5 inline mr-2" />
                            Stop Scan
                        </button>
                    @endif
                </div>


            </div>

            {{-- Success Message --}}
            @if($successMessage)
                <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg success-animation">
                    <div class="flex items-center">
                        <x-heroicon-o-check-circle class="w-6 h-6 text-green-600 mr-3" />
                        <div class="flex-1">
                            <p class="text-green-800 font-medium">{{ $successMessage }}</p>
                        </div>
                        <button wire:click="closeSuccess" class="text-green-600 hover:text-green-800">
                            <x-heroicon-o-x-mark class="w-5 h-5" />
                        </button>
                    </div>
                </div>
            @endif
        </x-filament::section>
    </div>

    {{-- Confirmation Modal --}}
    @if($showConfirmation && $memberData)
        <div class="fixed inset-0 z-50 flex items-center justify-center confirmation-modal" wire:click="cancelConfirmation">
            <div class="modal-content p-6" wire:click.stop>
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <x-heroicon-o-user class="w-8 h-8 text-orange-600" />
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Kehadiran</h3>
                    <p class="text-gray-600">Pastikan data member berikut sudah benar:</p>
                </div>

                {{-- Member Info --}}
                <div class="member-card-preview mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="text-lg font-bold">{{ $memberData['name'] }}</h4>
                            <p class="text-orange-100 text-sm">{{ $memberData['uuid'] }}</p>
                        </div>
                        <div class="text-right">
                            <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm font-medium">
                                {{ ucfirst($memberData['package']) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <div class="text-2xl font-bold">{{ $memberData['current_attendance'] }}</div>
                            <div class="text-xs text-orange-100">Sudah Hadir</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold">{{ $memberData['remaining_meetings'] }}</div>
                            <div class="text-xs text-orange-100">Sisa Kuota</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold">{{ $memberData['total_meetings'] }}</div>
                            <div class="text-xs text-orange-100">Total Kuota</div>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex space-x-3">
                    <button 
                        wire:click="cancelConfirmation" 
                        class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition-colors"
                    >
                        Batal
                    </button>
                    <button 
                        wire:click="confirmAttendance" 
                        class="flex-1 px-4 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 font-medium transition-colors"
                    >
                        Konfirmasi Kehadiran
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Error Modal --}}
    @if($showError)
        <div class="fixed inset-0 z-50 flex items-center justify-center confirmation-modal" wire:click="closeError">
            <div class="modal-content p-6" wire:click.stop>
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <x-heroicon-o-exclamation-triangle class="w-8 h-8 text-red-600" />
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Error</h3>
                    <p class="text-red-600">{{ $errorMessage }}</p>
                </div>

                <div class="flex justify-center">
                    <button 
                        wire:click="closeError" 
                        class="px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 font-medium transition-colors"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    @push('scripts')
        <script src="https://unpkg.com/jsqr@1.4.0/dist/jsQR.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                let video = null;
                let canvas = null;
                let context = null;
                let scanning = false;

                // Listen for Livewire events
                document.addEventListener('livewire:init', () => {
                    Livewire.on('scanner-start', () => {
                        // Add delay to ensure DOM is fully rendered
                        setTimeout(() => {
                            startCamera();
                        }, 100);
                    });

                    Livewire.on('scanner-stop', () => {
                        stopCamera();
                    });
                });

                // Helper function to wait for element to be available
                function waitForElement(elementId, maxWait = 5000) {
                    return new Promise((resolve) => {
                        const startTime = Date.now();
                        
                        function checkElement() {
                            const element = document.getElementById(elementId);
                            if (element) {
                                console.log(`Element ${elementId} found`);
                                resolve(element);
                            } else if (Date.now() - startTime < maxWait) {
                                setTimeout(checkElement, 50);
                            } else {
                                console.error(`Element ${elementId} not found after ${maxWait}ms`);
                                resolve(null);
                            }
                        }
                        
                        checkElement();
                    });
                }

                async function startCamera() {
                    try {
                        console.log('Starting camera...');
                        
                        // Wait for video element to be available
                        video = await waitForElement('qr-video');
                        if (!video) {
                            console.error('Video element not found after waiting');
                            @this.call('showError', 'Video element tidak ditemukan. Silakan refresh halaman.');
                            return;
                        }

                        // Check if browser supports getUserMedia
                        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                            throw new Error('Browser tidak mendukung akses kamera');
                        }

                        const stream = await navigator.mediaDevices.getUserMedia({
                            video: { 
                                facingMode: 'environment',
                                width: { ideal: 1280 },
                                height: { ideal: 720 }
                            }
                        });

                        video.srcObject = stream;
                        
                        // Wait for video to be ready
                        await new Promise((resolve) => {
                            video.onloadedmetadata = () => {
                                video.play();
                                resolve();
                            };
                        });

                        console.log('Camera started successfully');

                        // Create canvas for QR detection
                        canvas = document.createElement('canvas');
                        context = canvas.getContext('2d');

                        scanning = true;
                        scanQRCode();

                    } catch (error) {
                        console.error('Error accessing camera:', error);
                        let errorMessage = 'Tidak dapat mengakses kamera. ';
                        
                        if (error.name === 'NotAllowedError') {
                            errorMessage += 'Izin kamera ditolak. Silakan izinkan akses kamera di browser.';
                        } else if (error.name === 'NotFoundError') {
                            errorMessage += 'Kamera tidak ditemukan.';
                        } else if (error.name === 'NotReadableError') {
                            errorMessage += 'Kamera sedang digunakan aplikasi lain.';
                        } else {
                            errorMessage += error.message;
                        }
                        
                        @this.call('showError', errorMessage);
                        
                        // Notify Livewire that camera failed
                        @this.call('stopScanning');
                    }
                }

                function stopCamera() {
                    scanning = false;
                    
                    if (video && video.srcObject) {
                        const tracks = video.srcObject.getTracks();
                        tracks.forEach(track => track.stop());
                        video.srcObject = null;
                    }
                }

                function scanQRCode() {
                    if (!scanning || !video) {
                        if (scanning) {
                            requestAnimationFrame(scanQRCode);
                        }
                        return;
                    }

                    // Ensure video is ready before processing
                    if (video.readyState !== video.HAVE_ENOUGH_DATA) {
                        requestAnimationFrame(scanQRCode);
                        return;
                    }

                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;
                    context.drawImage(video, 0, 0, canvas.width, canvas.height);

                    const imageData = context.getImageData(0, 0, canvas.width, canvas.height);
                    const code = jsQR(imageData.data, imageData.width, imageData.height);

                    if (code) {
                        console.log('QR Code detected:', code.data);
                        
                        // Send to Livewire
                        @this.call('processQrCode', code.data);
                        
                        // Stop scanning after successful detection
                        scanning = false;
                        return;
                    }

                    if (scanning) {
                        requestAnimationFrame(scanQRCode);
                    }
                }

                // Cleanup on page unload
                window.addEventListener('beforeunload', () => {
                    stopCamera();
                });
            });
        </script>
    @endpush
</x-filament-panels::page>