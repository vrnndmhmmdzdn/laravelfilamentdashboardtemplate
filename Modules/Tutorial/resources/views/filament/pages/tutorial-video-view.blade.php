<x-filament-panels::page>
    @push('styles')
        <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
        
    @endpush
    @include('tutorial::components.styles')

    <div class="space-y-6">
        {{-- Header with Back Button and Tutorial Info --}}
        <div class="glass-panel rounded-xl p-6 shadow-lg">
            {{-- Back Button --}}
            <a 
                href="{{ url('/admin/tutorial-list-view') }}"
                class="inline-flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 hover:text-orange-600 dark:hover:text-orange-400 transition-colors mb-4"
            >
                <x-heroicon-o-arrow-left class="w-4 h-4" />
                <span>Kembali ke Daftar Tutorial</span>
            </a>
            
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ $tutorial->name }}</h1>
                    <div class="flex items-center gap-4 text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex items-center">
                            <x-heroicon-o-play-circle class="w-4 h-4 mr-1" />
                            <span>{{ $tutorial->tutorialVideos->count() }} Video</span>
                        </div>
                        <div class="flex items-center">
                            <x-heroicon-o-chart-bar class="w-4 h-4 mr-1" />
                            <span>{{ $this->getProgressPercentage() }}% selesai</span>
                        </div>
                    </div>
                </div>
                
                {{-- Progress Circle --}}
                <div class="relative w-16 h-16">
                    <svg class="w-16 h-16 transform -rotate-90" viewBox="0 0 36 36">
                        <path class="text-gray-300 dark:text-gray-700" stroke="currentColor" stroke-width="3" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"></path>
                        <path class="text-orange-500" stroke="currentColor" stroke-width="3" fill="none" stroke-dasharray="{{ $this->getProgressPercentage() }}, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"></path>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $this->getProgressPercentage() }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            {{-- Video Player Section --}}
            <div class="lg:col-span-3 space-y-4">
                {{-- Video Player --}}
                <div class="video-player-container shadow-2xl">
                    <div class="aspect-video">
                        @if($currentVideo && $currentVideo->link)
                            <iframe 
                                src="{{ $currentVideo->getYouTubeEmbedUrl() }}" 
                                class="w-full h-full"
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                referrerpolicy="strict-origin-when-cross-origin" 
                                allowfullscreen>
                            </iframe>
                        @else
                            <div class="w-full h-full bg-gray-900 flex items-center justify-center">
                                <div class="text-center text-white">
                                    <x-heroicon-o-exclamation-triangle class="w-16 h-16 mx-auto mb-4 opacity-50" />
                                    <p class="text-lg">Video tidak tersedia</p>
                                    <p class="text-sm opacity-75 mt-2">Pastikan link video YouTube sudah benar</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Video Info and Controls --}}
                <div class="glass-panel rounded-xl p-6 shadow-lg">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                                {{ $currentVideo->name ?? 'Video tidak ditemukan' }}
                            </h2>
                            <div class="flex items-center gap-4 text-sm text-gray-600 dark:text-gray-400">
                                <span>Video {{ $tutorial->tutorialVideos->search(fn($v) => $v->id === $currentVideo->id) + 1 }} dari {{ $tutorial->tutorialVideos->count() }}</span>
                            </div>
                        </div>
                        
                        @php
                            $isCompleted = $this->isVideoCompleted($currentVideo->id ?? 0);
                        @endphp
                        <button 
                            wire:click="toggleVideoCompletion({{ $currentVideo->id ?? 0 }})"
                            class="flex items-center gap-2 px-4 py-2 {{ $isCompleted ? 'bg-gray-600 hover:bg-gray-700' : 'bg-orange-600 hover:bg-orange-700' }} text-white rounded-lg transition-colors"
                        >
                            @if($isCompleted)
                                <x-heroicon-s-check-circle class="w-4 h-4" />
                                <span>Selesai Ditonton</span>
                            @else
                                <x-heroicon-o-check-circle class="w-4 h-4" />
                                <span>Tandai Selesai</span>
                            @endif
                        </button>
                    </div>

                    @if(!empty($currentVideo?->description))
                        <div class="prose max-w-none text-gray-700 dark:text-gray-300 mb-4">
                            {!! $currentVideo?->description !!}
                        </div>
                    @endif

                    {{-- Navigation Controls --}}
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button 
                            wire:click="playPreviousVideo"
                            @if(!$this->getPreviousVideo()) disabled @endif
                            class="flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white rounded-lg transition-colors"
                        >
                            <x-heroicon-o-chevron-left class="w-4 h-4" />
                            <span>Video Sebelumnya</span>
                        </button>

                        <button 
                            wire:click="playNextVideo"
                            @if(!$this->getNextVideo()) disabled @endif
                            class="flex items-center gap-2 px-4 py-2 bg-orange-600 hover:bg-orange-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white rounded-lg transition-colors"
                        >
                            <span>Video Selanjutnya</span>
                            <x-heroicon-o-chevron-right class="w-4 h-4" />
                        </button>
                    </div>
                </div>
            </div>

            {{-- Video Playlist Sidebar --}}
            <div class="lg:col-span-1">
                <div class="glass-panel rounded-xl shadow-lg overflow-hidden">
                    <div class="p-4 bg-gradient-to-r from-orange-400 to-orange-600 text-white">
                        <h3 class="font-semibold flex items-center gap-2">
                            <x-heroicon-o-list-bullet class="w-5 h-5" />
                            Daftar Video
                        </h3>
                        <p class="text-sm opacity-90 mt-1">{{ $tutorial->tutorialVideos->count() }} video tersedia</p>
                    </div>
                    
                    <div class="video-sidebar">
                        @foreach($tutorial->tutorialVideos as $index => $video)
                            @php
                                $isVideoCompleted = $this->isVideoCompleted($video->id);
                            @endphp
                            <div 
                                wire:click="selectVideo({{ $video->id }})"
                                class="video-item p-4 border-b border-gray-200 dark:border-gray-700 cursor-pointer {{ $currentVideo && $currentVideo->id === $video->id ? 'active' : '' }}"
                            >
                                <div class="flex items-start gap-3">
                                   
                                    
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-medium {{ $currentVideo && $currentVideo->id === $video->id ? 'text-white' : 'text-gray-900 dark:text-white' }} line-clamp-2 mb-1">
                                            {{ $video->name }}
                                        </h4>
                                        @if($isVideoCompleted)
                                            <div class="flex items-center gap-2 text-xs {{ $currentVideo && $currentVideo->id === $video->id ? 'text-white opacity-90' : 'text-orange-700 dark:text-orange-300' }}">
                                                <span class="text-orange-400">✓ Selesai</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Progress Summary --}}
                <div class="glass-panel rounded-xl p-4 shadow-lg mt-4">
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-3">Progress Pembelajaran</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Video Selesai</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $this->getCompletedVideosCount() }}/{{ $tutorial->tutorialVideos->count() }}</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="progress-bar h-2 rounded-full transition-all duration-300" style="width: {{ $this->getProgressPercentage() }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 text-center">{{ $this->getProgressPercentage() }}% dari tutorial selesai</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-filament-panels::page>
