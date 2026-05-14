<x-filament-panels::page>
    @include('tutorial::components.styles')

    <div class="space-y-8">
        {{-- Hero Section with Search --}}
        <div class="search-container rounded-2xl p-8 text-gray-800">
            <div class="max-w-4xl mx-auto text-center">
                <div class="mb-6">
                    <x-heroicon-o-academic-cap class="w-16 h-16 mx-auto mb-4 text-orange-600" />
                    <h1 class="text-4xl font-bold mb-4 text-gray-900">Learning Management System</h1>
                    <p class="text-xl text-gray-600">Tingkatkan skill Anda dengan tutorial video berkualitas tinggi</p>
                </div>
                
                {{-- Search Bar --}}
                <div class="max-w-2xl mx-auto">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <x-heroicon-o-magnifying-glass class="h-6 w-6 text-gray-500" />
                        </div>
                        <input 
                            type="text" 
                            wire:model.live.debounce.300ms="search"
                            placeholder="Cari tutorial yang Anda inginkan..."
                            class="w-full pl-12 pr-4 py-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg text-gray-900 placeholder-gray-500 bg-white shadow-sm"
                        >
                        @if($search)
                            <button 
                                wire:click="clearSearch"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-gray-700"
                            >
                                <x-heroicon-o-x-mark class="h-6 w-6" />
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Results Info --}}
        @if($search)
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                <p class="text-gray-600 dark:text-gray-400">
                    Menampilkan {{ $this->tutorials->total() }} tutorial untuk 
                    "<span class="font-semibold text-gray-900 dark:text-white">{{ $search }}</span>"
                </p>
            </div>
        @endif

        {{-- Tutorial Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($this->tutorials as $tutorial)
                <div class="tutorial-card rounded-2xl overflow-hidden shadow-lg cursor-pointer" 
                    wire:click="$dispatch('navigate-to-tutorial', { tutorialId: {{ $tutorial->id }} })">
                    {{-- Card Header with Gradient --}}
                    <div class="h-32 flex items-center justify-center relative">
                        <x-heroicon-o-play-circle class="w-16 h-16 text-white opacity-80" />
                        
                        {{-- Video Count Badge --}}
                        <div class="absolute top-4 right-4">
                            <span class="video-count-badge px-3 py-1 rounded-full text-white text-sm font-semibold">
                                {{ $tutorial->tutorialVideos->count() }} Video{{ $tutorial->tutorialVideos->count() > 1 ? 's' : '' }}
                            </span>
                        </div>
                    </div>
                    
                    {{-- Card Content --}}
                    <div class="tutorial-card-content p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 min-h-[3.5rem] flex items-start">
                            {{ $tutorial->name }}
                        </h3>
                        
                        <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400 mb-4">
                            <div class="flex items-center">
                                <x-heroicon-o-clock class="w-4 h-4 mr-1" />
                                <span>{{ $tutorial->tutorialVideos->count() * 10 }} menit</span>
                            </div>
                            <div class="flex items-center">
                                <x-heroicon-o-calendar class="w-4 h-4 mr-1" />
                                <span>{{ $tutorial->created_at->format('M Y') }}</span>
                            </div>
                        </div>
                        
                        {{-- Progress Bar (real) --}}
                        @php $progress = $tutorial->getUserProgress(); @endphp
                        <div class="mb-4">
                            <div class="flex justify-between text-xs text-orange-700 dark:text-orange-300 mb-1">
                                <span>Progress</span>
                                <span>{{ $progress }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="progress-bar h-2 rounded-full transition-all duration-300" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>
                        
                        {{-- Action Button --}}
                        <button class="w-full bg-gradient-to-r from-orange-400 to-orange-600 hover:from-orange-500 hover:to-orange-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                            <x-heroicon-o-play class="w-5 h-5" />
                            <span>Mulai Belajar</span>
                        </button>
                    </div>
                </div>
            @empty
                {{-- Empty State --}}
                <div class="col-span-full">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-700 p-12">
                        <div class="text-center">
                            <div class="w-24 h-24 bg-gradient-to-br from-blue-100 to-purple-100 dark:from-blue-900 dark:to-purple-900 rounded-full flex items-center justify-center mx-auto mb-6">
                                <x-heroicon-o-academic-cap class="w-12 h-12 text-blue-500 dark:text-blue-400" />
                            </div>
                            
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                                @if($search)
                                    Tidak ada tutorial ditemukan
                                @else
                                    Belum ada tutorial tersedia
                                @endif
                            </h3>
                            
                            <p class="text-gray-500 dark:text-gray-400 mb-8 max-w-md mx-auto">
                                @if($search)
                                    Coba gunakan kata kunci yang berbeda atau hapus filter pencarian.
                                @else
                                    Tutorial video akan segera tersedia. Pantau terus untuk update terbaru!
                                @endif
                            </p>
                            
                            @if($search)
                                <button 
                                    wire:click="clearSearch"
                                    class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl"
                                >
                                    Hapus Pencarian
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($this->tutorials->hasPages())
            <div class="flex justify-center">
                {{ $this->tutorials->links() }}
            </div>
        @endif
    </div>
</x-filament-panels::page>