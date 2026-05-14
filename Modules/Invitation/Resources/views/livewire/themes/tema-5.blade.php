<div x-data="{
    isOpen: @entangle('isOpen'),
    init() {
        // Optional init logic
    },
    openInvitation() {
        this.isOpen = true;
        // Start playing music if enabled
        const audio = document.getElementById('bgMusic');
        if (audio) {
            audio.play().catch(error => console.log('Autoplay blocked:', error));
        }
    }
}" class="min-h-screen bg-white font-sans text-stone-600 antialiased selection:bg-amber-100 selection:text-amber-900 overflow-x-hidden relative">

    <!-- Dependencies -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Cinzel:wght@400;500;600&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        .font-script { font-family: 'Great Vibes', cursive; }
        .font-serif { font-family: 'Cinzel', serif; }
        .font-body { font-family: 'Lato', sans-serif; }

        [x-cloak] { display: none !important; }

        /* Custom Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp { animation: fadeInUp 1s ease-out forwards; }

        /* Diagonal slide transition for cover */
        .cover-leave-active {
            transition: transform 1.2s cubic-bezier(0.65, 0, 0.35, 1);
        }
        .cover-leave-to {
            transform: translateY(-100%);
        }
    </style>

    <!-- Music Control -->
    @if($invitation->enable_music && $invitation->background_music)
    <div class="fixed bottom-6 right-6 z-50">
        <button wire:click="toggleMusic" class="w-10 h-10 flex items-center justify-center rounded-full bg-amber-800/80 backdrop-blur-sm text-white shadow-lg hover:bg-amber-700 transition transform hover:scale-110">
            @if($showMusic)
                <svg class="w-5 h-5 animate-spin-slow" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 10l12-3"/></svg>
                <audio id="bgMusic" autoplay loop>
                    <source src="{{ Storage::url($invitation->background_music) }}" type="audio/mpeg">
                </audio>
            @else
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" xmlns="http://www.w3.org/2000/svg"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
            @endif
        </button>
    </div>
    @endif

    <!-- Floral Assets (Positioned Absolutely) -->
    <img src="{{ asset('img/themes/theme1/floral-tr.png') }}" class="fixed top-0 right-0 w-48 md:w-80 max-w-[50vw] z-40 pointer-events-none opacity-90 filter drop-shadow-sm mix-blend-multiply" alt="Floral decoration">
    <img src="{{ asset('img/themes/theme1/floral-bl.png') }}" class="fixed bottom-0 left-0 w-48 md:w-80 max-w-[50vw] z-40 pointer-events-none opacity-90 filter drop-shadow-sm transition-transform duration-1000 mix-blend-multiply" :class="{ 'translate-y-full': !isOpen }" alt="Floral decoration">

    <!-- Cover Section -->
     <div x-show="!isOpen"
          class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-white overflow-hidden cover-leave-active"
          x-transition:leave="cover-leave-active"
          x-transition:leave-start="transform translate-y-0"
          x-transition:leave-end="cover-leave-to">

         <!-- Background Texture -->
         <div class="absolute inset-0 z-0 opacity-10" style="background-image: url('{{ asset('img/themes/theme1/bg.png') }}'); background-size: cover; background-position: center;"></div>

         <div class="relative z-10 text-center px-6 max-w-lg mx-auto flex flex-col items-center gap-6">
             <p class="font-serif tracking-widest text-amber-800 text-sm uppercase">Undangan Pernikahan</p>

             @if($recipientName)
                 <div>
                     <p class="text-xs uppercase tracking-[0.3em] text-amber-700">Kepada Yth.</p>
                     <p class="text-2xl md:text-3xl font-serif text-stone-700">{{ $recipientName }}</p>
                 </div>
             @endif

             <div class="font-script text-6xl md:text-7xl text-stone-700 leading-tight">
                 {{ $invitation->bride_name }}
                 <span class="block text-4xl text-amber-600 my-2">&</span>
                 {{ $invitation->groom_name }}
             </div>

             <div class="w-12 h-0.5 bg-amber-800/20 my-2"></div>

             <div class="flex items-center gap-4 text-amber-900 font-serif">
                 @if($invitation->wedding_date)
                 <span class="text-right uppercase text-xs tracking-wider">{{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('dddd') }}</span>
                 <span class="text-4xl border-l border-r border-amber-800/20 px-4">{{ \Carbon\Carbon::parse($invitation->wedding_date)->format('d') }}</span>
                 <span class="text-left uppercase text-xs tracking-wider">{{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('MMMM YYYY') }}</span>
                 @elseif($invitation->reception_date)
                 <span class="text-right uppercase text-xs tracking-wider">{{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('dddd') }}</span>
                 <span class="text-4xl border-l border-r border-amber-800/20 px-4">{{ \Carbon\Carbon::parse($invitation->reception_date)->format('d') }}</span>
                 <span class="text-left uppercase text-xs tracking-wider">{{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('MMMM YYYY') }}</span>
                 @endif
             </div>

             <div class="mt-8">
                 <button @click="openInvitation(); @if($invitation->enable_music && !$showMusic) $wire.toggleMusic() @endif"
                         class="bg-amber-700 text-white px-8 py-3 rounded-md font-serif text-sm tracking-widest uppercase hover:bg-amber-800 transition shadow-lg hover:shadow-amber-200 transform hover:-translate-y-0.5 flex items-center gap-2 mx-auto">
                     <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/></svg>
                     Buka Undangan
                 </button>
             </div>
         </div>
    </div>

    <!-- Main Content -->
    <div x-show="isOpen" class="relative z-0 min-h-screen pb-20">

        <!-- Hero (Consistent with Cover aesthetic) -->
        <section class="min-h-screen flex items-center justify-center pt-20 pb-12 relative px-4">
            <div class="absolute inset-0 z-0 opacity-10" style="background-image: url('{{ asset('img/themes/theme1/bg.png') }}'); background-size: cover; background-position: center;"></div>
             <div class="relative z-10 text-center opacity-0" :class="{ 'animate-fadeInUp': isOpen }">
                 <p class="font-serif tracking-widest text-amber-800 text-xs md:text-sm uppercase mb-6">Pernikahan</p>
                 <h1 class="font-script text-6xl md:text-8xl text-stone-700 mb-4">{{ $invitation->bride_name }}</h1>
                 <div class="text-4xl text-amber-600 font-script my-2">&</div>
                 <h1 class="font-script text-6xl md:text-8xl text-stone-700 mb-8">{{ $invitation->groom_name }}</h1>
                 <p class="font-body text-stone-500 tracking-wider">
                     @if($invitation->wedding_date)
                     {{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('D MMMM YYYY') }}
                     @elseif($invitation->reception_date)
                     {{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('D MMMM YYYY') }}
                     @endif
                 </p>
             </div>
        </section>

        <!-- Quote -->
        <section class="py-20 px-6 max-w-2xl mx-auto text-center relative z-10" x-intersect="$el.classList.add('animate-fadeInUp')">
             <div class="w-px h-16 bg-amber-800/30 mx-auto mb-8"></div>
             <p class="font-body italic text-stone-600 leading-relaxed text-lg">
                "{{ $invitation->description ?: 'And of His signs is that He created for you from yourselves mates that you may find tranquility in them; and He placed between you affection and mercy.' }}"
             </p>
             <div class="w-px h-16 bg-amber-800/30 mx-auto mt-8"></div>
        </section>

        <!-- Couple -->
        <section class="py-16 px-4 bg-amber-50/50">
            <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-12 items-center">
                 <!-- Bride -->
                 <div class="text-center opacity-0" x-intersect="$el.classList.add('animate-fadeInUp')">
                     @if($invitation->bride_photo)
                         <div class="w-36 h-36 md:w-44 md:h-44 rounded-full overflow-hidden mx-auto mb-6 ring-4 ring-amber-200 shadow-xl">
                             <img src="{{ Storage::url($invitation->bride_photo) }}" alt="{{ $invitation->bride_name }}" class="w-full h-full object-cover">
                         </div>
                     @endif
                     <h3 class="font-script text-5xl md:text-6xl text-stone-800 mb-2">{{ $invitation->bride_name }}</h3>
                     <p class="font-serif text-amber-700 text-sm tracking-[0.2em] uppercase">Mempelai Wanita</p>
                 </div>

                 <!-- Groom -->
                 <div class="text-center md:order-first opacity-0" x-intersect="$el.classList.add('animate-fadeInUp')">
                     @if($invitation->groom_photo)
                         <div class="w-36 h-36 md:w-44 md:h-44 rounded-full overflow-hidden mx-auto mb-6 ring-4 ring-amber-200 shadow-xl">
                             <img src="{{ Storage::url($invitation->groom_photo) }}" alt="{{ $invitation->groom_name }}" class="w-full h-full object-cover">
                         </div>
                     @endif
                     <h3 class="font-script text-5xl md:text-6xl text-stone-800 mb-2">{{ $invitation->groom_name }}</h3>
                     <p class="font-serif text-amber-700 text-sm tracking-[0.2em] uppercase">Mempelai Pria</p>
                 </div>
            </div>
        </section>

        <!-- Event Detail -->
        <section class="py-24 px-4 bg-amber-900 text-amber-50 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none"
                 style="background-image: url('{{ asset('img/themes/theme1/bg.png') }}'); background-size: cover;"></div>

            <div class="max-w-4xl mx-auto text-center relative z-10 transition-opacity duration-1000 opacity-0" x-intersect="$el.classList.add('opacity-100')">
                <h2 class="font-script text-5xl mb-12">Save The Date</h2>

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
                    }"
                     class="flex flex-wrap justify-center gap-6 md:gap-10 mb-16"
                     x-intersect="$el.classList.add('animate-fadeInUp')">

                    <div class="text-center">
                        <div class="text-4xl md:text-5xl font-script text-amber-200 mb-1" x-text="days.toString().padStart(2, '0')">00</div>
                        <div class="text-xs uppercase tracking-widest text-amber-400">Hari</div>
                    </div>
                    <div class="text-4xl md:text-5xl font-script text-amber-600/50">:</div>
                    <div class="text-center">
                        <div class="text-4xl md:text-5xl font-script text-amber-200 mb-1" x-text="hours.toString().padStart(2, '0')">00</div>
                        <div class="text-xs uppercase tracking-widest text-amber-400">Jam</div>
                    </div>
                    <div class="text-4xl md:text-5xl font-script text-amber-600/50">:</div>
                    <div class="text-center">
                        <div class="text-4xl md:text-5xl font-script text-amber-200 mb-1" x-text="minutes.toString().padStart(2, '0')">00</div>
                        <div class="text-xs uppercase tracking-widest text-amber-400">Menit</div>
                    </div>
                    <div class="text-4xl md:text-5xl font-script text-amber-600/50">:</div>
                    <div class="text-center">
                        <div class="text-4xl md:text-5xl font-script text-amber-200 mb-1" x-text="seconds.toString().padStart(2, '0')">00</div>
                        <div class="text-xs uppercase tracking-widest text-amber-400">Detik</div>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-8 mb-12">
                     <!-- Akad Nikah -->
                     @if($invitation->wedding_date)
                     <div class="bg-white/5 backdrop-blur-sm p-8 border border-white/10 rounded-sm">
                         <h3 class="font-serif text-lg uppercase tracking-wider mb-4">Akad Nikah</h3>
                         <div class="text-3xl font-serif mb-2">{{ \Carbon\Carbon::parse($invitation->wedding_date)->format('d') }}</div>
                         <div class="text-sm uppercase tracking-widest opacity-80 mb-4">{{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('MMMM YYYY') }}</div>
                         @if($invitation->wedding_time)
                         <p class="font-body opacity-90">{{ \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') }} @if($invitation->wedding_end_time) - {{ \Carbon\Carbon::parse($invitation->wedding_end_time)->format('H:i') }} @endif WIB</p>
                         @endif
                         @if($invitation->wedding_venue_name)
                         <p class="font-body opacity-90 mt-2">{{ $invitation->wedding_venue_name }}</p>
                         @endif
                         @if($invitation->wedding_venue_address)
                         <p class="font-body opacity-70 text-sm">{{ $invitation->wedding_venue_address }}</p>
                         @endif
                     </div>
                     @endif

                     <!-- Resepsi -->
                     @if($invitation->reception_date)
                     <div class="bg-white/5 backdrop-blur-sm p-8 border border-white/10 rounded-sm">
                         <h3 class="font-serif text-lg uppercase tracking-wider mb-4">Resepsi</h3>
                         <div class="text-3xl font-serif mb-2">{{ \Carbon\Carbon::parse($invitation->reception_date)->format('d') }}</div>
                         <div class="text-sm uppercase tracking-widest opacity-80 mb-4">{{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('MMMM YYYY') }}</div>
                         @if($invitation->reception_time)
                         <p class="font-body opacity-90">{{ \Carbon\Carbon::parse($invitation->reception_time)->format('H:i') }} @if($invitation->reception_end_time) - {{ \Carbon\Carbon::parse($invitation->reception_end_time)->format('H:i') }} @endif WIB</p>
                         @endif
                         @if($invitation->venue_name)
                         <p class="font-body opacity-90 mt-2">{{ $invitation->venue_name }}</p>
                         @endif
                         @if($invitation->venue_address)
                         <p class="font-body opacity-70 text-sm">{{ $invitation->venue_address }}</p>
                         @endif

                         @if($invitation->reception_date && $invitation->reception_time)
                         <a href="https://www.google.com/calendar/render?action=TEMPLATE&text=Wedding+of+{{ urlencode($invitation->bride_name) }}+%26+{{ urlencode($invitation->groom_name) }}&dates={{ \Carbon\Carbon::parse($invitation->reception_date->format('Y-m-d') . ' ' . $invitation->reception_time->format('H:i:s'))->format('Ymd\THis') }}/{{ \Carbon\Carbon::parse($invitation->reception_date->format('Y-m-d') . ' ' . $invitation->reception_time->format('H:i:s'))->addHours(2)->format('Ymd\THis') }}&details={{ urlencode($invitation->description) }}&location={{ urlencode($invitation->venue_name) }}"
                            target="_blank"
                            class="inline-block mt-6 px-6 py-2 border border-amber-200/50 rounded-full hover:bg-amber-800 transition text-sm">
                             Simpan ke Kalender
                         </a>
                         @endif
                     </div>
                     @endif
                </div>

                <!-- Lokasi -->
                @if($invitation->venue_map_url)
                <div class="bg-white/5 backdrop-blur-sm p-8 border border-white/10 rounded-sm text-center max-w-md mx-auto">
                    <h3 class="font-serif text-xl mb-4">Lokasi Resepsi</h3>
                    <a href="{{ $invitation->venue_map_url }}" target="_blank" class="inline-block px-6 py-2 border border-amber-200/50 rounded-full hover:bg-amber-800 transition text-sm">Lihat Lokasi</a>
                </div>
                @endif
            </div>
        </section>

        <!-- Gallery -->
        @if($invitation->enable_gallery && $invitation->galleries->count() > 0)
        <section class="py-20 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="font-script text-5xl text-stone-700">Galeri</h2>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                     @foreach($invitation->galleries as $gallery)
                     <div class="aspect-square bg-stone-100 overflow-hidden relative group">
                         <img src="{{ Storage::url($gallery->image_path) }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110" loading="lazy">
                     </div>
                     @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- RSVP -->
        @if($invitation->enable_rsvp)
        <section class="py-20 px-4 bg-stone-50">
             <div class="max-w-xl mx-auto bg-white shadow-xl p-8 md:p-12 relative">
                 <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-amber-200 via-amber-500 to-amber-200"></div>
                 <h2 class="font-serif text-3xl text-center text-amber-800 mb-8">RSVP</h2>

                 @if($rsvpSubmitted)
                     <div class="text-center py-8">
                         <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-6">
                             <svg class="w-10 h-10 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                 <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                             </svg>
                         </div>
                         <h3 class="font-serif text-2xl text-amber-800 mb-3">Terima Kasih!</h3>
                         <p class="text-stone-600 mb-2">Konfirmasi kehadiran Anda telah kami terima.</p>
                         <p class="text-stone-500 text-sm">Kami sangat menantikan kehadiran Anda di hari bahagia kami 💕</p>
                     </div>
                 @elseif($invitation->rsvp_deadline && now()->greaterThan($invitation->rsvp_deadline))
                     <div class="text-center py-8">
                         <p class="text-stone-600">Batas waktu konfirmasi telah berakhir</p>
                     </div>
                 @else
                 <form wire:submit.prevent="submitRsvp" class="space-y-6">
                     <input type="text" wire:model="name" placeholder="Nama Lengkap" class="w-full border-b border-stone-300 py-3 focus:outline-none focus:border-amber-600 bg-transparent transition">
                     <div class="grid grid-cols-2 gap-4">
                         <input type="text" wire:model="phone" placeholder="No. Whatsapp" class="w-full border-b border-stone-300 py-3 focus:outline-none focus:border-amber-600 bg-transparent transition">
                         <select wire:model="number_of_guests" class="w-full border-b border-stone-300 py-3 focus:outline-none focus:border-amber-600 bg-transparent transition">
                             <option value="1">1 Orang</option>
                             <option value="2">2 Orang</option>
                         </select>
                     </div>
                     <select wire:model="rsvp_status" class="w-full border-b border-stone-300 py-3 focus:outline-none focus:border-amber-600 bg-transparent transition">
                         <option value="">Konfirmasi Kehadiran</option>
                         <option value="attending">Hadir</option>
                         <option value="not_attending">Berhalangan</option>
                     </select>
                     <textarea wire:model="message" rows="3" placeholder="Ucapan Doa..." class="w-full border-b border-stone-300 py-3 focus:outline-none focus:border-amber-600 bg-transparent transition"></textarea>

                     <button type="submit" class="w-full bg-amber-700 text-white py-4 font-serif uppercase tracking-widest hover:bg-amber-800 transition">Kirim Konfirmasi</button>
                 </form>
                 @endif
             </div>
        </section>
        @endif

        @if($invitation->show_rsvp_public && count($publicGuestMessages) > 0)
        <section class="py-20 px-4 bg-amber-50/30">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="font-script text-5xl text-amber-800 mb-3">Ucapan & Doa</h2>
                    <p class="font-body text-stone-600">Titipan kata dari orang-orang tersayang</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($publicGuestMessages as $guest)
                        <article class="bg-white border border-amber-100 shadow-md p-5">
                            <div class="flex items-center justify-between mb-3">
                                <p class="font-serif text-stone-700">{{ $guest->name }}</p>
                                <span class="text-[10px] tracking-[0.2em] uppercase text-amber-700">
                                    {{ config('invitation.rsvp_status')[$guest->rsvp_status] ?? $guest->rsvp_status }}
                                </span>
                            </div>
                            <p class="font-body text-stone-600 leading-relaxed">{{ $guest->message ?: 'Tanpa ucapan' }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Footer -->
        <footer class="py-12 text-center">
            <div class="font-script text-3xl text-amber-800 mb-4">{{ $invitation->bride_name }} & {{ $invitation->groom_name }}</div>
            <p class="text-xs text-stone-400 tracking-widest uppercase">Created with DewaFilament</p>
        </footer>

    </div>
</div>
