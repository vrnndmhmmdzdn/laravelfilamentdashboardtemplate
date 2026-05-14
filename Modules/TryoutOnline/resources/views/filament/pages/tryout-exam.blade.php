<x-filament-panels::page>
    {{-- Custom Styles --}}
    <style>
        .countdown-timer {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        }
        
        .countdown-timer.warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }
        
        .countdown-timer.danger {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            animation: blink 1s infinite;
        }
        
        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0.7; }
        }
        
        .question-nav-item {
            transition: all 0.2s ease;
        }
        
        .question-nav-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .option-card {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .option-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .option-card.selected {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
        }
    </style>

    <div class="space-y-6">
        @if(!$examStarted && !$examFinished)
            {{-- Package Selection --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
                <div class="text-center mb-8">
                    
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Try Out Online</h2>
                    <p class="text-gray-600 dark:text-gray-400">Pilih paket try out dan mulai ujian Anda</p>
                </div>

                @if($this->availablePackages->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        @foreach($this->availablePackages as $availablePackage)
                            <div 
                                wire:click="selectPackage({{ $availablePackage->id }})"
                                class="border-2 rounded-lg p-6 cursor-pointer transition-all duration-200 hover:shadow-lg {{ $packageId == $availablePackage->id ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-gray-600 hover:border-blue-300' }}"
                            >
                                <div class="flex items-start justify-between mb-4">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $availablePackage->title }}</h3>
                                    @if($packageId == $availablePackage->id)
                                        <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">{{ $availablePackage->description }}</p>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div class="flex items-center text-gray-500 dark:text-gray-400">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ $availablePackage->duration_minutes }} menit
                                    </div>
                                    <div class="flex items-center text-gray-500 dark:text-gray-400">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Passing Grade: {{ $availablePackage->passing_grade }}%
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($package)
                        <div class="text-center">
                            <button 
                                wire:click="startExam"
                                class="px-8 py-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-lg hover:from-orange-600 hover:to-orange-700 transition-all duration-200 transform hover:scale-105 shadow-lg"
                            >
                                Mulai Try Out
                            </button>
                        </div>
                    @endif
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Tidak Ada Paket Try Out</h3>
                        <p class="text-gray-500 dark:text-gray-400">Belum ada paket try out yang tersedia saat ini.</p>
                    </div>
                @endif
            </div>

        @elseif($examStarted && !$examFinished)
            {{-- Exam Interface with Alpine.js Timer and Navigation Lock --}}
            <div 
                x-data="{
                    timeRemaining: {{ (int) $timeRemaining }},
                    timerInterval: null,
                    showLeaveWarning: false,
                    get minutes() {
                        return Math.floor(this.timeRemaining / 60);
                    },
                    get seconds() {
                        return Math.floor(this.timeRemaining % 60);
                    },
                    get displayTime() {
                        return String(this.minutes).padStart(2, '0') + ':' + String(this.seconds).padStart(2, '0');
                    },
                    get timerClass() {
                        if (this.timeRemaining <= 30) return 'danger';
                        if (this.timeRemaining <= 60) return 'warning';
                        return '';
                    },
                    startTimer() {
                        this.timerInterval = setInterval(() => {
                            if (this.timeRemaining <= 0) {
                                clearInterval(this.timerInterval);
                                $wire.call('timeUp');
                                return;
                            }
                            this.timeRemaining--;
                        }, 1000);
                    },
                    stopTimer() {
                        if (this.timerInterval) {
                            clearInterval(this.timerInterval);
                        }
                    },
                    handleBeforeUnload(e) {
                        e.preventDefault();
                        e.returnValue = 'Anda sedang mengerjakan Try Out. Jika meninggalkan halaman, jawaban akan otomatis disubmit.';
                        return e.returnValue;
                    },
                    confirmLeave() {
                        this.showLeaveWarning = false;
                        window.removeEventListener('beforeunload', this.handleBeforeUnload);
                        $wire.call('submitExam');
                    },
                    cancelLeave() {
                        this.showLeaveWarning = false;
                    }
                }"
                x-init="
                    startTimer();
                    window.addEventListener('beforeunload', handleBeforeUnload);
                    
                    // Intercept all link clicks
                    document.addEventListener('click', (e) => {
                        const link = e.target.closest('a');
                        if (link && !link.hasAttribute('data-allow-navigation')) {
                            e.preventDefault();
                            showLeaveWarning = true;
                        }
                    }, true);
                    
                    // Intercept Livewire navigation
                    document.addEventListener('livewire:navigating', (e) => {
                        if (!window.examSubmitted) {
                            e.preventDefault();
                            showLeaveWarning = true;
                        }
                    });
                    
                    // Disable browser back button
                    history.pushState(null, null, location.href);
                    window.addEventListener('popstate', function(e) {
                        history.pushState(null, null, location.href);
                        showLeaveWarning = true;
                    });
                "
                @exam-finished.window="
                    window.examSubmitted = true;
                    stopTimer();
                    window.removeEventListener('beforeunload', handleBeforeUnload);
                "
                class="grid grid-cols-1 lg:grid-cols-4 gap-6"
            >
                {{-- Leave Warning Modal --}}
                <template x-if="showLeaveWarning">
                    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[100]">
                        <div class="bg-white dark:bg-gray-800 rounded-xl p-8 max-w-md w-full mx-4 shadow-2xl">
                            <div class="text-center mb-6">
                                <div class="mx-auto w-16 h-16 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Peringatan!</h3>
                                <p class="text-gray-600 dark:text-gray-400">
                                    Anda sedang mengerjakan Try Out. Jika Anda meninggalkan halaman ini, jawaban Anda akan otomatis disubmit.
                                </p>
                            </div>
                            
                            <div class="flex space-x-4">
                                <button 
                                    @click="cancelLeave()"
                                    class="flex-1 px-4 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors duration-200"
                                >
                                    Tetap di Sini
                                </button>
                                <button 
                                    @click="confirmLeave()"
                                    class="flex-1 px-4 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors duration-200"
                                >
                                    Submit & Keluar
                                </button>
                            </div>
                        </div>
                    </div>
                </template>

                {{-- Main Question Area --}}
                <div class="lg:col-span-3 space-y-6">
                    {{-- Timer and Progress --}}
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-4">
                                <div 
                                    class="countdown-timer text-white px-4 py-2 rounded-lg font-bold text-lg"
                                    :class="timerClass"
                                >
                                    <span x-text="displayTime"></span>
                                </div>
                                <div class="text-sm text-gray-600 dark:text-gray-400">
                                    Sisa Waktu
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-600 dark:text-gray-400">Progress</div>
                                <div class="text-lg font-semibold text-gray-900 dark:text-white">
                                    {{ $this->answeredQuestionsCount }}/{{ count($questions) }}
                                </div>
                            </div>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-gradient-to-r from-orange-500 to-orange-600 h-2 rounded-full transition-all duration-300" style="width: {{ $this->progressPercentage }}%"></div>
                        </div>
                    </div>

                    {{-- Question Content --}}
                    @if($this->currentQuestion)
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
                            <div class="mb-6">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="text-sm font-medium text-blue-600 dark:text-blue-400">
                                        Soal {{ $currentQuestionIndex + 1 }} dari {{ count($questions) }}
                                    </span>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $this->currentQuestion->points }} poin
                                    </span>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white leading-relaxed">
                                    {{ $this->currentQuestion->question_text }}
                                </h3>
                            </div>

                            {{-- Answer Options --}}
                            <div class="space-y-3 mb-8">
                                @foreach($this->currentQuestion->options as $option)
                                    <div 
                                        wire:click="selectAnswer({{ $this->currentQuestion->id }}, {{ $option->id }})"
                                        class="option-card border-2 rounded-lg p-4 {{ ($userAnswers[$this->currentQuestion->id] ?? null) == $option->id ? 'selected border-orange-500' : 'border-gray-200 dark:border-gray-600 hover:border-orange-300' }}"
                                    >
                                        <div class="flex items-center">
                                            <div class="w-6 h-6 rounded-full border-2 mr-4 flex items-center justify-center {{ ($userAnswers[$this->currentQuestion->id] ?? null) == $option->id ? 'border-white bg-white' : 'border-gray-400' }}">
                                                @if(($userAnswers[$this->currentQuestion->id] ?? null) == $option->id)
                                                    <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                                                @endif
                                            </div>
                                            <span class="text-gray-900 dark:text-white {{ ($userAnswers[$this->currentQuestion->id] ?? null) == $option->id ? 'text-white' : '' }}">
                                                {{ chr(65 + $option->order_number - 1) }}. {{ $option->option_text }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Navigation Buttons --}}
                            <div class="flex justify-between">
                                <button 
                                    wire:click="previousQuestion"
                                    @if($currentQuestionIndex == 0) disabled @endif
                                    class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200"
                                >
                                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                    Sebelumnya
                                </button>

                                @if($currentQuestionIndex == count($questions) - 1)
                                    <button 
                                        wire:click="confirmSubmit"
                                        class="px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:from-orange-600 hover:to-orange-700 transition-all duration-200"
                                    >
                                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Selesai
                                    </button>
                                @else
                                    <button 
                                        wire:click="nextQuestion"
                                        class="px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors duration-200"
                                    >
                                        Selanjutnya
                                        <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Question Navigation Sidebar --}}
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 sticky top-6">
                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Navigasi Soal</h4>
                        <div class="grid grid-cols-5 gap-2 mb-6">
                            @foreach($questions as $index => $question)
                                <button 
                                    wire:click="goToQuestion({{ $index }})"
                                    class="question-nav-item w-10 h-10 rounded-lg text-sm font-medium transition-all duration-200 {{ $index == $currentQuestionIndex ? 'bg-blue-600 text-white shadow-lg' : (($userAnswers[$question->id] ?? null) ? 'bg-green-500 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-500') }}"
                                >
                                    {{ $index + 1 }}
                                </button>
                            @endforeach
                        </div>
                        
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-blue-600 rounded mr-2"></div>
                                <span class="text-gray-600 dark:text-gray-400">Soal Aktif</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-green-500 rounded mr-2"></div>
                                <span class="text-gray-600 dark:text-gray-400">Sudah Dijawab</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-gray-300 dark:bg-gray-600 rounded mr-2"></div>
                                <span class="text-gray-600 dark:text-gray-400">Belum Dijawab</span>
                            </div>
                        </div>

                        <button 
                            wire:click="confirmSubmit"
                            class="w-full mt-6 px-4 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:from-orange-600 hover:to-orange-700 transition-all duration-200 font-medium"
                        >
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Submit Try Out
                        </button>
                    </div>
                </div>
            </div>

        @elseif($examFinished)
            {{-- Results --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 text-center">
                @php
                    $passed = $userTryout->total_score >= $package->passing_grade;
                @endphp
                
                <div class="mx-auto w-20 h-20 {{ $passed ? 'bg-gradient-to-br from-green-500 to-emerald-600' : 'bg-gradient-to-br from-red-500 to-rose-600' }} rounded-full flex items-center justify-center mb-6">
                    @if($passed)
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    @else
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    @endif
                </div>
                
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Try Out Selesai!</h2>
                <p class="text-lg {{ $passed ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }} font-semibold mb-2">
                    {{ $passed ? 'Selamat! Anda Lulus!' : 'Maaf, Anda Belum Lulus' }}
                </p>
                <p class="text-gray-600 dark:text-gray-400 mb-8">Terima kasih telah mengikuti try out</p>
                
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 mb-8">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold {{ $passed ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">{{ number_format($userTryout->total_score, 1) }}%</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">Skor Anda</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $this->answeredQuestionsCount }}/{{ count($questions) }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">Soal Dijawab</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-purple-600 dark:text-purple-400">{{ $package->passing_grade }}%</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">Passing Grade</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-orange-600 dark:text-orange-400">{{ $this->correctAnswersCount }}/{{ count($questions) }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">Jawaban Benar</div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-center space-x-4">
                    <a 
                        href="{{ route('filament.admin.pages.tryout-history') }}"
                        data-allow-navigation
                        class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-200"
                    >
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Lihat Pembahasan
                    </a>
                    <a 
                        href="{{ route('filament.admin.pages.tryout-ranking') }}"
                        data-allow-navigation
                        class="px-6 py-3 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition-colors duration-200"
                    >
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Lihat Ranking
                    </a>
                    <button 
                        wire:click="resetExam"
                        class="px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors duration-200"
                    >
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Try Out Lagi
                    </button>
                </div>
            </div>
        @endif
    </div>

    {{-- Confirmation Modal --}}
    @if($showConfirmSubmit)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white dark:bg-gray-800 rounded-xl p-8 max-w-md w-full mx-4">
                <div class="text-center mb-6">
                    <div class="mx-auto w-16 h-16 bg-yellow-100 dark:bg-yellow-900 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Konfirmasi Submit</h3>
                    <p class="text-gray-600 dark:text-gray-400">
                        Anda yakin ingin menyelesaikan try out? Anda telah menjawab {{ $this->answeredQuestionsCount }} dari {{ count($questions) }} soal.
                    </p>
                </div>
                
                <div class="flex space-x-4">
                    <button 
                        wire:click="cancelSubmit"
                        class="flex-1 px-4 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors duration-200"
                    >
                        Batal
                    </button>
                    <button 
                        wire:click="submitExam"
                        class="flex-1 px-4 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors duration-200"
                    >
                        Ya, Submit
                    </button>
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
