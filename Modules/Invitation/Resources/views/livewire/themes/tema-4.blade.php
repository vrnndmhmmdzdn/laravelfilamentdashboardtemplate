<div x-data="{
    isOpen: false,
    init() {
        // Optional: Animation initialization if needed
    },
    openInvitation() {
        this.isOpen = true;
        // Start playing music if enabled
        const audio = document.getElementById('bgMusic');
        if (audio) {
            audio.play().catch(error => console.log('Autoplay blocked:', error));
        }
    }
}"
    class="min-h-screen bg-neutral-900 font-sans text-gray-100 antialiased selection:bg-rose-500 selection:text-white overflow-x-hidden">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap"
        rel="stylesheet">

    <style>
        .font-script {
            font-family: 'Great Vibes', cursive;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .font-sans {
            font-family: 'Inter', sans-serif;
        }

        /* Animation Keyframes */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Animation Utility Classes */
        .opacity-0 {
            opacity: 0;
        }

        .animate-fadeInUp {
            animation: fadeInUp 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .animate-fadeInLeft {
            animation: fadeInLeft 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .animate-fadeInRight {
            animation: fadeInRight 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .animate-zoomIn {
            animation: zoomIn 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        /* Delays */
        .delay-100 {
            animation-delay: 100ms;
        }

        .delay-200 {
            animation-delay: 200ms;
        }

        .delay-300 {
            animation-delay: 300ms;
        }

        .delay-500 {
            animation-delay: 500ms;
        }

        .delay-700 {
            animation-delay: 700ms;
        }
    </style>

    <!-- Cover Section (Modal-like Overlay) -->
    <div x-show="!isOpen" x-transition:leave="transition ease-in duration-1000"
        x-transition:leave-start="transform translate-y-0 opacity-100"
        x-transition:leave-end="transform -translate-y-full opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-cover bg-center"
        style="background-image: url('{{ $invitation->cover_image ? Storage::url($invitation->cover_image) : 'https://via.placeholder.com/1920x1080' }}');">

        <div class="absolute inset-0 bg-black/60 backdrop-blur-[2px]"></div>

        <div
            class="relative z-10 flex flex-col items-center justify-end md:justify-center h-full pb-20 md:pb-0 px-6 text-center w-full max-w-lg mx-auto">
            <p class="text-sm md:text-base uppercase tracking-[0.2em] text-gray-300 mb-6 animate-pulse">
                Undangan Pernikahan
            </p>

            @if($recipientName)
                <div class="mb-6">
                    <p class="text-xs uppercase tracking-[0.3em] text-gray-400">Kepada Yth.</p>
                    <p class="text-2xl md:text-3xl text-white font-medium">{{ $recipientName }}</p>
                </div>
            @endif

            <h1 class="font-script text-5xl md:text-7xl mb-4 text-white drop-shadow-lg leading-normal">
                {{ $invitation->bride_name }} <br> <span class="text-3xl">&</span> <br> {{ $invitation->groom_name }}
            </h1>

            <div class="my-8 w-16 h-[1px] bg-gray-400"></div>

            <p class="text-gray-300 mb-2">
                @if($invitation->wedding_date)
                {{ \Carbon\Carbon::parse($invitation->wedding_date)->format('d . m . Y') }}
                @elseif($invitation->reception_date)
                {{ \Carbon\Carbon::parse($invitation->reception_date)->format('d . m . Y') }}
                @endif
            </p>

            <div
                class="mt-12 bg-white/5 backdrop-blur-sm p-8 rounded-2xl border border-white/10 w-full max-w-sm mx-auto transform transition-all hover:bg-white/10">
                <button
                    @click="openInvitation(); @if($invitation->enable_music && !$showMusic) $wire.toggleMusic() @endif"
                    class="group relative inline-flex items-center justify-center px-8 py-4 bg-white text-gray-900 text-sm tracking-[0.2em] uppercase transition-all duration-500 ease-out hover:bg-rose-50 rounded-full w-full overflow-hidden shadow-2xl hover:shadow-white/20 hover:scale-[1.02]">
                    <span class="relative z-10 flex items-center gap-2 font-medium">
                        Buka Undangan
                        <svg class="w-4 h-4 transition-transform duration-500 group-hover:translate-x-1" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- Music Control -->
    @if($invitation->enable_music && $invitation->background_music)
        <div class="fixed bottom-6 right-6 z-40">
            <button wire:click="toggleMusic"
                class="w-12 h-12 flex items-center justify-center rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white shadow-lg animate-spin-slow hover:bg-white/20 transition">
                @if($showMusic)
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z" />
                    </svg>
                    <audio id="bgMusic" autoplay loop>
                        <source src="{{ Storage::url($invitation->background_music) }}" type="audio/mpeg">
                    </audio>
                @else
                    <svg class="w-5 h-5 opacity-60" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M4.27 3L3 4.27l9 9v.28c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4v-1.73L19.73 21 21 19.73 4.27 3zM14 7h4V3h-6v5.18l2 2z" />
                    </svg>
                @endif
            </button>
        </div>
    @endif

    <!-- Main Content -->
    <main class="relative bg-neutral-900 opacity-100 transition duration-1000" x-show="isOpen">

        <!-- Hero Content (Matches Screenshot 1/Cover style but inside flow) -->
        <section class="min-h-screen relative flex items-center justify-center py-20 overflow-hidden">
            <!-- Background Image for this section -->
            <div class="absolute inset-0 z-0">
                <img src="{{ $invitation->cover_image ? Storage::url($invitation->cover_image) : 'https://via.placeholder.com/1920x1080' }}"
                    class="w-full h-full object-cover opacity-30 grayscale" alt="Background">
                <div class="absolute inset-0 bg-gradient-to-b from-neutral-900 via-transparent to-neutral-900"></div>
            </div>

            <div class="relative z-10 text-center px-4 max-w-3xl mx-auto opacity-0"
                :class="{ 'animate-fadeInUp': isOpen }">
                <p class="font-serif italic text-xl text-gray-400 mb-4">Pernikahan</p>
                <h1 class="font-script text-6xl md:text-8xl mb-6 text-white leading-tight">
                    {{ $invitation->bride_name }} <br> <span class="text-4xl text-rose-500">&</span> <br>
                    {{ $invitation->groom_name }}
                </h1>
                <p
                    class="tracking-[0.3em] uppercase text-sm md:text-base text-gray-300 border-t border-b border-gray-700 py-4 inline-block">
                    @if($invitation->wedding_date)
                    {{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                    @elseif($invitation->reception_date)
                    {{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                    @endif
                </p>
            </div>
        </section>

        <!-- Quote Section -->
        <section class="py-20 px-6 bg-neutral-900 text-center">
            <div class="max-w-2xl mx-auto opacity-0" x-intersect="$el.classList.add('animate-zoomIn')">
                <svg class="w-8 h-8 mx-auto mb-6 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H13.0166V15C13.0166 18.3137 10.3303 21 7.0166 21H5.0166Z" />
                </svg>
                <p class="font-serif text-lg md:text-xl text-gray-300 leading-relaxed italic">
                    "{{ $invitation->description ?: 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya.' }}"
                </p>
                <div class="mt-6 w-12 h-[1px] bg-rose-500 mx-auto"></div>
            </div>
        </section>

        <!-- Couple Section -->
        <section class="py-20 px-4 bg-neutral-800/50">
            <div class="max-w-4xl mx-auto">
                <div class="grid md:grid-cols-2 gap-16 md:gap-8 items-center">

                    <!-- Bride -->
                    <div class="text-center group opacity-0" x-intersect="$el.classList.add('animate-fadeInRight')">
                        @if($invitation->bride_photo)
                            <div class="w-40 h-40 md:w-48 md:h-48 rounded-full overflow-hidden mx-auto mb-6 ring-4 ring-rose-500/30 shadow-2xl transform transition duration-500 hover:scale-105">
                                <img src="{{ Storage::url($invitation->bride_photo) }}" alt="{{ $invitation->bride_name }}" class="w-full h-full object-cover">
                            </div>
                        @endif
                        <h3
                            class="font-script text-6xl md:text-7xl mb-4 text-rose-500 transform transition duration-500 hover:scale-105 drop-shadow-lg">
                            {{ $invitation->bride_name }}
                        </h3>
                        <p class="text-base font-medium tracking-[0.3em] uppercase text-gray-400 relative inline-block">
                            Mempelai Wanita
                            <span
                                class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-12 h-px bg-rose-500"></span>
                        </p>
                    </div>

                    <!-- Groom -->
                    <div class="text-center group md:order-first opacity-0"
                        x-intersect="$el.classList.add('animate-fadeInLeft')">
                        @if($invitation->groom_photo)
                            <div class="w-40 h-40 md:w-48 md:h-48 rounded-full overflow-hidden mx-auto mb-6 ring-4 ring-rose-500/30 shadow-2xl transform transition duration-500 hover:scale-105">
                                <img src="{{ Storage::url($invitation->groom_photo) }}" alt="{{ $invitation->groom_name }}" class="w-full h-full object-cover">
                            </div>
                        @endif
                        <h3
                            class="font-script text-6xl md:text-7xl mb-4 text-rose-500 transform transition duration-500 hover:scale-105 drop-shadow-lg">
                            {{ $invitation->groom_name }}
                        </h3>
                        <p class="text-base font-medium tracking-[0.3em] uppercase text-gray-400 relative inline-block">
                            Mempelai Pria
                            <span
                                class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-12 h-px bg-rose-500"></span>
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- Event Details -->
        <section class="py-24 px-4 bg-neutral-900 border-y border-neutral-800">
            <div class="max-w-5xl mx-auto text-center">
                <h2 class="font-serif text-3xl md:text-4xl mb-4 text-white opacity-0"
                    x-intersect="$el.classList.add('animate-fadeInUp')">Save The Date</h2>

                <!-- Countdown -->
                <div x-data="{
                        deadline: new Date('{{ $invitation->reception_date && $invitation->reception_time ? \Carbon\Carbon::parse($invitation->reception_date->format('Y-m-d') . ' ' . $invitation->reception_time->format('H:i:s'))->toIso8601String() : ($invitation->wedding_date && $invitation->wedding_time ? \Carbon\Carbon::parse($invitation->wedding_date->format('Y-m-d') . ' ' . $invitation->wedding_time->format('H:i:s'))->toIso8601String() : now()->toIso8601String()) }}').getTime(),
                        now: new Date().getTime(),
                        timeLeft: 0,
                        days: 0,
                        hours: 0,
                        minutes: 0,
                        seconds: 0,
                        updateTimer() {
                            this.now = new Date().getTime();
                            this.timeLeft = this.deadline - this.now;
                            if (this.timeLeft < 0) {
                                this.timeLeft = 0;
                            }
                            this.days = Math.floor(this.timeLeft / (1000 * 60 * 60 * 24));
                            this.hours = Math.floor((this.timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            this.minutes = Math.floor((this.timeLeft % (1000 * 60 * 60)) / (1000 * 60));
                            this.seconds = Math.floor((this.timeLeft % (1000 * 60)) / 1000);
                        },
                        init() {
                            this.updateTimer();
                            setInterval(() => {
                                this.updateTimer();
                            }, 1000);
                        }
                    }" class="flex flex-wrap justify-center gap-6 md:gap-8 mb-16 opacity-0"
                    x-intersect="$el.classList.add('animate-fadeInUp')">

                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-serif text-rose-500 font-bold mb-1"
                            x-text="days.toString().padStart(2, '0')">00</div>
                        <div class="text-xs uppercase tracking-widest text-gray-400">Hari</div>
                    </div>
                    <div class="text-3xl md:text-4xl font-serif text-gray-600 font-light">:</div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-serif text-rose-500 font-bold mb-1"
                            x-text="hours.toString().padStart(2, '0')">00</div>
                        <div class="text-xs uppercase tracking-widest text-gray-400">Jam</div>
                    </div>
                    <div class="text-3xl md:text-4xl font-serif text-gray-600 font-light">:</div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-serif text-rose-500 font-bold mb-1"
                            x-text="minutes.toString().padStart(2, '0')">00</div>
                        <div class="text-xs uppercase tracking-widest text-gray-400">Menit</div>
                    </div>
                    <div class="text-3xl md:text-4xl font-serif text-gray-600 font-light">:</div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-serif text-rose-500 font-bold mb-1"
                            x-text="seconds.toString().padStart(2, '0')">00</div>
                        <div class="text-xs uppercase tracking-widest text-gray-400">Detik</div>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-8 text-center text-white mb-8">
                    <!-- Akad Card -->
                    @if($invitation->wedding_date)
                    <div class="bg-neutral-800 p-8 rounded-sm transform transition duration-300 border border-neutral-700 opacity-0"
                        style="animation-delay: 100ms" x-intersect="$el.classList.add('animate-fadeInUp')">
                        <div class="text-gold-500 mb-4">
                            <svg class="w-8 h-8 mx-auto text-rose-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <h3 class="font-sans font-semibold text-lg text-white mb-2">AKAD NIKAH</h3>
                        <p class="text-gray-400 text-sm mb-1">
                            {{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                        </p>
                        @if($invitation->wedding_time)
                        <p class="text-gray-400 text-sm mb-2">
                            {{ \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') }} @if($invitation->wedding_end_time) - {{ \Carbon\Carbon::parse($invitation->wedding_end_time)->format('H:i') }} @endif WIB
                        </p>
                        @endif
                        @if($invitation->wedding_venue_name)
                        <p class="text-gray-300 text-sm font-medium mt-2">{{ $invitation->wedding_venue_name }}</p>
                        @endif
                        @if($invitation->wedding_venue_address)
                        <p class="text-gray-500 text-xs mt-1">{{ $invitation->wedding_venue_address }}</p>
                        @endif
                    </div>
                    @endif

                    <!-- Resepsi Card -->
                    @if($invitation->reception_date)
                    <div class="bg-neutral-800 p-8 rounded-sm transform transition duration-300 border border-neutral-700 opacity-0"
                        style="animation-delay: 100ms" x-intersect="$el.classList.add('animate-fadeInUp')">
                        <div class="text-gold-500 mb-4">
                            <svg class="w-8 h-8 mx-auto text-rose-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="font-sans font-semibold text-lg text-white mb-2">RESEPSI</h3>
                        <p class="text-gray-400 text-sm mb-1">
                            {{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                        </p>
                        @if($invitation->reception_time)
                        <p class="text-gray-400 text-sm mb-2">
                            {{ \Carbon\Carbon::parse($invitation->reception_time)->format('H:i') }} @if($invitation->reception_end_time) - {{ \Carbon\Carbon::parse($invitation->reception_end_time)->format('H:i') }} @endif WIB
                        </p>
                        @endif
                        @if($invitation->venue_name)
                        <p class="text-gray-300 text-sm font-medium mt-2">{{ $invitation->venue_name }}</p>
                        @endif
                        @if($invitation->venue_address)
                        <p class="text-gray-500 text-xs mt-1">{{ $invitation->venue_address }}</p>
                        @endif
                    </div>
                    @endif
                </div>

                <div class="grid md:grid-cols-2 gap-8 text-center text-white max-w-2xl mx-auto">
                    <!-- Map Card -->
                    @if($invitation->venue_map_url)
                    <div class="bg-neutral-800 p-8 rounded-sm transform transition duration-300 border border-neutral-700 flex flex-col justify-center items-center opacity-0"
                        style="animation-delay: 300ms" x-intersect="$el.classList.add('animate-fadeInUp')">
                        <a href="{{ $invitation->venue_map_url }}" target="_blank"
                            class="inline-flex items-center px-6 py-3 border border-rose-500 text-rose-500 hover:bg-rose-500 hover:text-white transition duration-300 text-sm uppercase tracking-wider w-full justify-center">
                            Buka Peta Lokasi
                        </a>
                    </div>
                    @endif

                    <!-- Calendar Card -->
                    @if($invitation->reception_date && $invitation->reception_time)
                    <div class="bg-neutral-800 p-8 rounded-sm transform transition duration-300 border border-neutral-700 flex flex-col justify-center items-center opacity-0"
                        style="animation-delay: 500ms" x-intersect="$el.classList.add('animate-fadeInUp')">
                        <a href="https://www.google.com/calendar/render?action=TEMPLATE&text=Wedding+of+{{ urlencode($invitation->bride_name) }}+%26+{{ urlencode($invitation->groom_name) }}&dates={{ \Carbon\Carbon::parse($invitation->reception_date->format('Y-m-d') . ' ' . $invitation->reception_time->format('H:i:s'))->format('Ymd\THis') }}/{{ \Carbon\Carbon::parse($invitation->reception_date->format('Y-m-d') . ' ' . $invitation->reception_time->format('H:i:s'))->addHours(2)->format('Ymd\THis') }}&details={{ urlencode($invitation->description) }}&location={{ urlencode($invitation->venue_name) }}"
                            target="_blank"
                            class="inline-flex items-center px-6 py-3 bg-white text-gray-900 hover:bg-gray-200 transition duration-300 text-sm uppercase tracking-wider w-full justify-center">
                            Simpan Tanggal
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        @if($invitation->enable_gallery && $invitation->galleries->count() > 0)
            <section class="py-24 px-4 bg-neutral-900">
                <div class="max-w-6xl mx-auto">
                    <div class="text-center mb-16 opacity-0" x-intersect="$el.classList.add('animate-fadeInUp')">
                        <p class="font-serif italic text-gray-400 mb-2">Momen Kami</p>
                        <h2 class="font-script text-5xl text-white">Galeri</h2>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
                        @foreach($invitation->galleries as $index => $gallery)
                            <div class="relative group aspect-[3/4] overflow-hidden bg-neutral-800 opacity-0"
                                style="animation-delay: {{ ($index % 4) * 100 }}ms"
                                x-intersect="$el.classList.add('animate-fadeInUp')">
                                <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->caption }}"
                                    class="w-full h-full object-cover transition duration-700 group-hover:scale-110 grayscale group-hover:grayscale-0"
                                    loading="lazy">
                                <div
                                    class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                                    @if($gallery->caption)
                                        <p
                                            class="text-white text-sm tracking-wide transform translate-y-4 group-hover:translate-y-0 transition duration-500">
                                            {{ $gallery->caption }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- RSVP Section -->
        @if($invitation->enable_rsvp)
            <section class="py-24 px-4 bg-neutral-800">
                <div class="max-w-xl mx-auto transform transition-all duration-1000"
                    :class="{ 'opacity-0': !$el._x_intersected }"
                    x-intersect="$el._x_intersected = true; $el.classList.add('animate-fadeInUp')"
                    x-data="{ }"
                    wire:key="rsvp-section-{{ $rsvpSubmitted ? 'submitted' : 'form' }}">
                    <div class="text-center mb-12">
                        <h2 class="font-serif text-3xl text-white mb-4">RSVP</h2>
                        <p class="text-gray-400">Kami sangat mengharapkan kehadiran Anda.</p>
                    </div>

                    @if($rsvpSubmitted)
                        <div class="text-center py-12">
                            <div class="w-20 h-20 border-2 border-white rounded-full flex items-center justify-center mx-auto mb-8">
                                <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <h3 class="font-serif text-3xl text-white mb-4">Terima Kasih</h3>
                            <p class="text-gray-400 mb-2">Konfirmasi kehadiran Anda telah kami terima.</p>
                            <p class="text-gray-500 text-sm">Kami sangat menantikan kehadiran Anda di hari bahagia kami.</p>
                        </div>
                    @elseif($invitation->rsvp_deadline && now()->greaterThan($invitation->rsvp_deadline))
                        <div class="text-center p-8 bg-neutral-900 border border-neutral-700 rounded">
                            <p class="text-gray-300">Mohon maaf, batas waktu konfirmasi kehadiran telah berakhir.</p>
                        </div>
                    @else
                        <form wire:submit.prevent="submitRsvp" class="space-y-6">
                            <div>
                                <input type="text" wire:model="name" placeholder="Nama Lengkap"
                                    class="w-full bg-neutral-900 border-b border-gray-700 px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-rose-500 transition">
                                @error('name') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <input type="tel" wire:model="phone" placeholder="No. Telepon (Optional)"
                                    class="w-full bg-neutral-900 border-b border-gray-700 px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-rose-500 transition">
                            </div>

                            <div>
                                <select wire:model="rsvp_status"
                                    class="w-full bg-neutral-900 border-b border-gray-700 px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-rose-500 transition appearance-none">
                                    <option value="">Konfirmasi Kehadiran</option>
                                    <option value="attending">Hadir</option>
                                    <option value="not_attending">Tidak Hadir</option>
                                    <option value="maybe">Masih Ragu</option>
                                </select>
                                @error('rsvp_status') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <input type="number" wire:model="number_of_guests" min="1" max="10" placeholder="Jumlah Tamu"
                                    class="w-full bg-neutral-900 border-b border-gray-700 px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-rose-500 transition">
                                @error('number_of_guests') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <textarea wire:model="message" rows="3" placeholder="Pesan atau Ucapan"
                                    class="w-full bg-neutral-900 border-b border-gray-700 px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-rose-500 transition"></textarea>
                            </div>

                            <div class="pt-4">
                                <button type="submit"
                                    class="w-full bg-white text-gray-900 py-4 text-sm font-bold tracking-widest uppercase hover:bg-gray-200 transition duration-300">
                                    Kirim Konfirmasi
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </section>
        @endif

        @if($invitation->show_rsvp_public && count($publicGuestMessages) > 0)
            <section class="py-20 px-4 bg-neutral-900">
                <div class="max-w-6xl mx-auto">
                    <div class="text-center mb-12">
                        <h2 class="font-serif text-3xl text-white mb-3">Ucapan & Doa</h2>
                        <p class="text-gray-400">Pesan terbaik dari tamu undangan</p>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($publicGuestMessages as $guest)
                            <article class="border border-neutral-700 bg-neutral-800 p-5">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-white font-medium">{{ $guest->name }}</p>
                                    <span class="text-[10px] tracking-widest uppercase text-gray-400">
                                        {{ config('invitation.rsvp_status')[$guest->rsvp_status] ?? $guest->rsvp_status }}
                                    </span>
                                </div>
                                <p class="text-gray-300 text-sm leading-relaxed">{{ $guest->message }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- Footer -->
        <footer class="bg-black py-12 text-center text-gray-600 text-sm">
            <p class="mb-2">Undangan Pernikahan</p>
            <p>&copy; {{ date('Y') }} {{ $invitation->bride_name }} & {{ $invitation->groom_name }}</p>
            <p class="mt-4 text-xs opacity-50">Powered by DewaFilament</p>
        </footer>

    </main>
</div>
