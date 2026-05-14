<x-filament-panels::page>
    @include('membership-gym::components.styles')
    <div>
        <x-filament::section>
            {{-- Informasi Penggunaan Digital Card --}}
            <div class="mb-6 p-4 bg-orange-50 border border-orange-200 rounded-lg">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <x-heroicon-o-information-circle class="w-6 h-6 text-orange-600" />
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-orange-900 mb-2">
                            Informasi Digital Member Card
                        </h3>
                        <div class="text-sm text-orange-800 space-y-1">
                            <p>• Member Card Digital ini akan tampil ketika member login menggunakan akunnya</p>
                            <p>• Setiap kedatangan, member wajib menunjukan Member Digital Card ini ke admin untuk di-scan</p>
                            <p>• Untuk melakukan scan QR code, Admin akan menggunakan fitur SCAN QR</p>
                            <p>• Setelah berhasil melakukan scan, maka dianggap sebagai kedatangan (jumlah kuota akan otomatis berkurang)</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Back Button (jika dari specific member) --}}
            @if($memberId && $this->selectedMember)
                <div class="back-button-wrapper">
                    <a href="{{ route('filament.admin.resources.members.index') }}" class="back-button">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>Kembali ke Semua Member</span>
                    </a>
                </div>
            @endif

            {{-- Member Card untuk Single Member --}}
            @if($memberId && $this->selectedMember)
                @php $member = $this->selectedMember; @endphp
                <div class="member-card">
                    {{-- Card Header --}}
                    <div class="card-header">
                        <div class="package-badge">
                            {{ ucfirst($member->package) }}
                        </div>
                        
                        <div class="member-avatar">
                            <x-heroicon-o-user class="w-10 h-10 text-white" />
                        </div>
                        
                        <h2 class="text-2xl font-bold mb-2">{{ $member->name }}</h2>
                        <p class="text-white/80 font-mono text-sm">{{ $member->uuid }}</p>
                    </div>

                    {{-- Card Body --}}
                    <div class="card-body">
                        {{-- Statistics Grid --}}
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-value">{{ $member->total_meetings }}</div>
                                <div class="stat-label">Total Meeting</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ $member->getTotalAttendedMeetings() }}</div>
                                <div class="stat-label">Sudah Datang</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ $member->getRemainingMeetings() }}</div>
                                <div class="stat-label">Sisa Meeting</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ $member->getAttendancePercentage() }}%</div>
                                <div class="stat-label">Progress</div>
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        <div class="progress-section">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-700">Kehadiran</span>
                                <span class="text-sm font-bold text-orange-600">{{ $member->getAttendancePercentage() }}%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $member->getAttendancePercentage() }}%"></div>
                            </div>
                        </div>

                        {{-- QR Code Section --}}
                        <div class="qr-section">
                            <h3 class="text-lg font-semibold mb-3 text-gray-800">QR Code Member</h3>
                            <div class="qr-code">
                                <img 
                                    src="{{ $this->generateQrCodeUrl($member->uuid) }}" 
                                    alt="QR Code for {{ $member->name }}"
                                    class="w-32 h-32"
                                    loading="lazy"
                                >
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Scan untuk check-in</p>
                        </div>
                    </div>
                </div>
            @else
                {{-- Empty State atau Error --}}
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <x-heroicon-o-user class="w-10 h-10 text-orange-500" />
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">
                        Member tidak ditemukan
                    </h3>
                    
                    <p class="text-gray-500 mb-8 max-w-md mx-auto">
                        Member dengan ID tersebut tidak ditemukan atau telah dihapus.
                    </p>
                    
                    <x-filament::button 
                        tag="a" 
                        href="{{ route('filament.admin.resources.members.index') }}"
                        icon="heroicon-o-arrow-left"
                        size="lg"
                        color="warning"
                    >
                        Kembali ke Daftar Member
                    </x-filament::button>
                </div>
            @endif
        </x-filament::section>
    </div>
</x-filament-panels::page>