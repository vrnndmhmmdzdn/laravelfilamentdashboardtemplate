<div x-data="{
    isOpen: @entangle('isOpen'),
    openInvitation() {
        this.isOpen = true;
    }
}" class="min-h-screen bg-gradient-to-b from-rose-50 via-pink-50 to-rose-100 font-sans antialiased overflow-x-hidden">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
        .font-script { font-family: 'Great Vibes', cursive; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }

        .animate-fadeInUp { animation: fadeInUp 1s ease-out forwards; }
        .animate-float { animation: float 3s ease-in-out infinite; }
        .animate-scaleIn { animation: scaleIn 0.8s ease-out forwards; }

        .delay-200 { animation-delay: 0.2s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-600 { animation-delay: 0.6s; }

        .heart-decoration {
            position: absolute;
            opacity: 0.1;
            color: #f43f5e;
        }

        .cover-leave-active {
            transition: transform 1.2s cubic-bezier(0.65, 0, 0.35, 1), opacity 0.8s ease;
        }
        .cover-leave-to {
            transform: translateY(-100%);
            opacity: 0;
        }
    </style>

    <!-- Floating Hearts Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="heart-decoration text-6xl animate-float" style="top: 10%; left: 10%;">❤</div>
        <div class="heart-decoration text-4xl animate-float delay-200" style="top: 30%; right: 15%;">❤</div>
        <div class="heart-decoration text-5xl animate-float delay-400" style="bottom: 20%; left: 20%;">❤</div>
        <div class="heart-decoration text-3xl animate-float delay-600" style="top: 60%; right: 25%;">❤</div>
    </div>

    <!-- Music Control -->
    @if($invitation->enable_music && $invitation->background_music)
        <div class="fixed bottom-6 right-6 z-50" x-show="isOpen" x-cloak>
            <button wire:click="toggleMusic"
                class="bg-gradient-to-r from-rose-500 to-pink-500 text-white p-4 rounded-full shadow-2xl hover:scale-110 transition-transform duration-300">
                @if($showMusic)
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM7 8a1 1 0 012 0v4a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <audio id="bgMusic" autoplay loop>
                        <source src="{{ Storage::url($invitation->background_music) }}" type="audio/mpeg">
                    </audio>
                @else
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                    </svg>
                @endif
            </button>
        </div>
    @endif

    <!-- Cover Section -->
    <div x-show="!isOpen"
         x-transition:leave="cover-leave-active"
         x-transition:leave-start="transform translate-y-0 opacity-100"
         x-transition:leave-end="cover-leave-to"
         class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-cover bg-center"
         style="background-image: url('{{ $invitation->cover_image ? Storage::url($invitation->cover_image) : 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1920' }}');">

        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/40 to-rose-900/60"></div>

        <div class="relative z-10 text-center text-white px-6 max-w-xl mx-auto">
            <p class="text-lg md:text-xl tracking-[0.3em] mb-6 uppercase">Wedding Invitation</p>

            @if($recipientName)
                <div class="mb-8">
                    <p class="text-xs uppercase tracking-[0.3em] text-rose-100">Kepada Yth.</p>
                    <p class="text-2xl md:text-3xl font-semibold text-white">{{ $recipientName }}</p>
                </div>
            @endif

            <!-- Couple Photos -->
            <div class="flex justify-center items-center gap-6 mb-8">
                @if($invitation->groom_photo)
                    <div class="w-24 h-24 md:w-32 md:h-32 rounded-full overflow-hidden ring-4 ring-rose-300 shadow-xl">
                        <img src="{{ Storage::url($invitation->groom_photo) }}" alt="{{ $invitation->groom_name }}" class="w-full h-full object-cover">
                    </div>
                @endif
                @if($invitation->bride_photo)
                    <div class="w-24 h-24 md:w-32 md:h-32 rounded-full overflow-hidden ring-4 ring-rose-300 shadow-xl">
                        <img src="{{ Storage::url($invitation->bride_photo) }}" alt="{{ $invitation->bride_name }}" class="w-full h-full object-cover">
                    </div>
                @endif
            </div>

            <h1 class="font-script text-5xl md:text-7xl mb-4 leading-tight drop-shadow-lg">
                {{ $invitation->groom_name }}
                <span class="block text-4xl md:text-5xl my-3">&</span>
                {{ $invitation->bride_name }}
            </h1>

            <p class="text-lg md:text-xl text-rose-100 mb-10">
                @if($invitation->wedding_date)
                {{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                @elseif($invitation->reception_date)
                {{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                @endif
            </p>

            <button @click="openInvitation(); @if($invitation->enable_music && !$showMusic) $wire.toggleMusic() @endif"
                    class="inline-flex items-center gap-3 px-10 py-4 bg-white/20 backdrop-blur-md text-white rounded-full hover:bg-white/30 transition-all duration-300 border-2 border-white/50 hover:scale-105">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/>
                </svg>
                Buka Undangan
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div x-show="isOpen" x-cloak class="min-h-screen">

        <!-- Hero Section -->
        <div class="relative min-h-screen flex items-center justify-center px-4 py-20">
            <div class="absolute inset-0 bg-cover bg-center"
                style="background-image: url('{{ $invitation->cover_image ? Storage::url($invitation->cover_image) : 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1920' }}');">
                <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/30 to-rose-900/50"></div>
            </div>

            <div class="relative z-10 text-center text-white max-w-4xl mx-auto">
                <p class="text-xl md:text-2xl tracking-[0.3em] mb-8 animate-fadeInUp opacity-0">
                    WEDDING INVITATION
                </p>

                <h1 class="font-script text-6xl md:text-8xl lg:text-9xl mb-12 leading-tight animate-fadeInUp opacity-0 delay-200">
                    {{ $invitation->groom_name }}
                    <span class="block text-5xl md:text-6xl my-4">&</span>
                    {{ $invitation->bride_name }}
                </h1>

                <div class="space-y-3 text-xl md:text-2xl animate-fadeInUp opacity-0 delay-400">
                    @if($invitation->wedding_date)
                    <p>{{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
                    <p class="text-rose-200">{{ \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') }} WIB</p>
                    @elseif($invitation->reception_date)
                    <p>{{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
                    <p class="text-rose-200">{{ \Carbon\Carbon::parse($invitation->reception_time)->format('H:i') }} WIB</p>
                    @endif
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </div>
        </div>

        <!-- Story Section -->
        <section id="story" class="py-20 px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-16 animate-fadeInUp opacity-0">
                    <h2 class="font-script text-5xl md:text-6xl text-rose-600 mb-4">Kisah Kami</h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-transparent via-rose-400 to-transparent mx-auto"></div>
                </div>

                @if($invitation->description)
                    <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 text-center animate-scaleIn opacity-0">
                        <p class="text-gray-700 text-lg leading-relaxed italic">
                            "{{ $invitation->description }}"
                        </p>
                    </div>
                @endif
            </div>
        </section>

        <!-- Couple Section -->
        <section class="py-20 px-4 bg-white/50">
            <div class="max-w-6xl mx-auto">
                <div class="grid md:grid-cols-2 gap-12">
                    <!-- Groom -->
                    <div class="text-center group">
                        @if($invitation->groom_photo)
                            <div class="w-40 h-40 md:w-48 md:h-48 rounded-full overflow-hidden mx-auto mb-6 ring-4 ring-rose-200 shadow-xl transform group-hover:scale-105 transition-transform duration-300">
                                <img src="{{ Storage::url($invitation->groom_photo) }}" alt="{{ $invitation->groom_name }}" class="w-full h-full object-cover">
                            </div>
                        @endif
                        <h3 class="font-script text-5xl md:text-6xl text-rose-700 mb-3">{{ $invitation->groom_name }}</h3>
                        <p class="text-gray-600 text-lg">Mempelai Pria</p>
                    </div>

                    <!-- Bride -->
                    <div class="text-center group">
                        @if($invitation->bride_photo)
                            <div class="w-40 h-40 md:w-48 md:h-48 rounded-full overflow-hidden mx-auto mb-6 ring-4 ring-rose-200 shadow-xl transform group-hover:scale-105 transition-transform duration-300">
                                <img src="{{ Storage::url($invitation->bride_photo) }}" alt="{{ $invitation->bride_name }}" class="w-full h-full object-cover">
                            </div>
                        @endif
                        <h3 class="font-script text-5xl md:text-6xl text-rose-700 mb-3">{{ $invitation->bride_name }}</h3>
                        <p class="text-gray-600 text-lg">Mempelai Wanita</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Event Details -->
        <section class="py-20 px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="font-script text-5xl md:text-6xl text-rose-600 mb-4">Waktu & Lokasi</h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-transparent via-rose-400 to-transparent mx-auto"></div>
                </div>

                <div class="grid md:grid-cols-2 gap-8 mb-8">
                    <!-- Akad Nikah -->
                    @if($invitation->wedding_date)
                    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                        <div class="bg-gradient-to-r from-rose-500 to-pink-500 p-6 text-white text-center">
                            <h3 class="text-xl font-bold mb-2">Akad Nikah</h3>
                            <div class="inline-block bg-white/20 backdrop-blur-md rounded-2xl p-4 mb-2">
                                <p class="text-lg font-semibold">{{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('dddd') }}</p>
                                <p class="text-3xl font-bold my-1">{{ \Carbon\Carbon::parse($invitation->wedding_date)->format('d') }}</p>
                                <p class="text-sm">{{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('MMMM YYYY') }}</p>
                            </div>
                            @if($invitation->wedding_time)
                            <p class="text-lg">{{ \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') }}
                                @if($invitation->wedding_end_time) - {{ \Carbon\Carbon::parse($invitation->wedding_end_time)->format('H:i') }} @endif WIB
                            </p>
                            @endif
                        </div>
                        @if($invitation->wedding_venue_name)
                        <div class="p-6 text-center">
                            <h4 class="text-lg font-bold text-gray-800 mb-2">{{ $invitation->wedding_venue_name }}</h4>
                            @if($invitation->wedding_venue_address)
                            <p class="text-gray-600 text-sm">{{ $invitation->wedding_venue_address }}</p>
                            @endif
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Resepsi -->
                    @if($invitation->reception_date)
                    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                        <div class="bg-gradient-to-r from-rose-500 to-pink-500 p-6 text-white text-center">
                            <h3 class="text-xl font-bold mb-2">Resepsi</h3>
                            <div class="inline-block bg-white/20 backdrop-blur-md rounded-2xl p-4 mb-2">
                                <p class="text-lg font-semibold">{{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('dddd') }}</p>
                                <p class="text-3xl font-bold my-1">{{ \Carbon\Carbon::parse($invitation->reception_date)->format('d') }}</p>
                                <p class="text-sm">{{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('MMMM YYYY') }}</p>
                            </div>
                            @if($invitation->reception_time)
                            <p class="text-lg">{{ \Carbon\Carbon::parse($invitation->reception_time)->format('H:i') }}
                                @if($invitation->reception_end_time) - {{ \Carbon\Carbon::parse($invitation->reception_end_time)->format('H:i') }} @endif WIB
                            </p>
                            @endif

                            @if($invitation->reception_date && $invitation->reception_time)
                            <a href="https://www.google.com/calendar/render?action=TEMPLATE&text=Pernikahan+{{ urlencode($invitation->bride_name) }}+%26+{{ urlencode($invitation->groom_name) }}&dates={{ \Carbon\Carbon::parse($invitation->reception_date->format('Y-m-d') . ' ' . $invitation->reception_time->format('H:i:s'))->format('Ymd\THis') }}/{{ \Carbon\Carbon::parse($invitation->reception_date->format('Y-m-d') . ' ' . $invitation->reception_time->format('H:i:s'))->addHours(2)->format('Ymd\THis') }}&details={{ urlencode($invitation->description) }}&location={{ urlencode($invitation->venue_name . ', ' . $invitation->venue_address) }}"
                               target="_blank"
                               class="inline-block mt-3 px-4 py-2 bg-white/20 backdrop-blur-md text-white rounded-full text-sm hover:bg-white/30 transition-all border border-white/50">
                                Simpan ke Kalender
                            </a>
                            @endif
                        </div>
                        @if($invitation->venue_name)
                        <div class="p-6 text-center">
                            <h4 class="text-lg font-bold text-gray-800 mb-2">{{ $invitation->venue_name }}</h4>
                            @if($invitation->venue_address)
                            <p class="text-gray-600 text-sm mb-4">{{ $invitation->venue_address }}</p>
                            @endif
                            @if($invitation->venue_map_url)
                            <a href="{{ $invitation->venue_map_url }}" target="_blank"
                                class="inline-block px-6 py-2 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-full text-sm hover:shadow-lg transition-shadow">
                                Buka Peta
                            </a>
                            @endif
                        </div>
                        @endif
                    </div>
                    @endif
                </div>

                <!-- Google Maps Embed -->
                @if($this->getEmbedMapUrl())
                    <div class="mt-8 max-w-3xl mx-auto">
                        <div class="rounded-3xl overflow-hidden shadow-lg aspect-[4/3]">
                            <iframe src="{{ $this->getEmbedMapUrl() }}" class="w-full h-full border-0" allowfullscreen=""
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Gallery -->
        @if($invitation->enable_gallery && $invitation->galleries->count() > 0)
            <section class="py-20 px-4 bg-white/50">
                <div class="max-w-6xl mx-auto">
                    <div class="text-center mb-16">
                        <h2 class="font-script text-5xl md:text-6xl text-rose-600 mb-4">Galeri Kenangan</h2>
                        <div class="w-24 h-1 bg-gradient-to-r from-transparent via-rose-400 to-transparent mx-auto"></div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($invitation->galleries as $gallery)
                            <div class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 aspect-square">
                                <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->caption }}"
                                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500"
                                    loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    @if($gallery->caption)
                                        <div class="absolute bottom-0 left-0 right-0 p-4">
                                            <p class="text-white text-sm">{{ $gallery->caption }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- RSVP -->
        @if($invitation->enable_rsvp)
            <section class="py-20 px-4">
                <div class="max-w-2xl mx-auto">
                    <div class="text-center mb-12">
                        <h2 class="font-script text-5xl md:text-6xl text-rose-600 mb-4">RSVP</h2>
                        <p class="text-gray-600">Konfirmasi kehadiran Anda</p>
                    </div>

                    @if($invitation->rsvp_deadline && now()->greaterThan($invitation->rsvp_deadline))
                        <div class="bg-yellow-50 border-2 border-yellow-200 text-yellow-800 p-6 rounded-2xl text-center">
                            <p class="text-lg">Batas waktu konfirmasi telah berakhir</p>
                        </div>
                    @elseif($rsvpSubmitted)
                        <div class="bg-white rounded-3xl shadow-2xl p-12 text-center">
                            <div class="w-20 h-20 bg-gradient-to-r from-rose-400 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                                <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <h3 class="font-script text-5xl text-rose-600 mb-4">Terima Kasih!</h3>
                            <p class="text-gray-600 text-lg mb-2">Konfirmasi kehadiran Anda telah kami terima.</p>
                            <p class="text-gray-500">Kami sangat menantikan kehadiran Anda di hari bahagia kami 💕</p>
                        </div>
                    @else

                        <form wire:submit.prevent="submitRsvp" class="bg-white rounded-3xl shadow-2xl p-8">
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Nama Lengkap *</label>
                                    <input type="text" wire:model="name"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-rose-400 focus:outline-none transition-colors"
                                        required>
                                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">No. Telepon</label>
                                    <input type="tel" wire:model="phone"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-rose-400 focus:outline-none transition-colors">
                                    @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Status Kehadiran *</label>
                                    <select wire:model="rsvp_status"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-rose-400 focus:outline-none transition-colors"
                                        required>
                                        <option value="">Pilih Status</option>
                                        <option value="attending">✓ Hadir</option>
                                        <option value="not_attending">✗ Tidak Hadir</option>
                                        <option value="maybe">? Belum Pasti</option>
                                    </select>
                                    @error('rsvp_status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Jumlah Tamu</label>
                                    <input type="number" wire:model="number_of_guests" min="1" max="10"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-rose-400 focus:outline-none transition-colors">
                                    @error('number_of_guests') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Pesan & Ucapan</label>
                                    <textarea wire:model="message" rows="4"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-rose-400 focus:outline-none transition-colors"></textarea>
                                    @error('message') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <button type="submit"
                                    class="w-full bg-gradient-to-r from-rose-500 to-pink-500 text-white py-4 rounded-xl hover:shadow-lg transform hover:scale-[1.02] transition-all duration-300 font-semibold text-lg">
                                    Kirim Konfirmasi
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </section>
        @endif

        @if($invitation->show_rsvp_public && count($publicGuestMessages) > 0)
            <section class="py-20 px-4 bg-white/60">
                <div class="max-w-5xl mx-auto">
                    <div class="text-center mb-12">
                        <h2 class="font-script text-5xl md:text-6xl text-rose-600 mb-4">Ucapan & Doa</h2>
                        <p class="text-gray-600">Kehangatan dari tamu undangan</p>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($publicGuestMessages as $guest)
                            <div class="bg-white rounded-2xl p-6 shadow-md border border-rose-100">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="font-semibold text-gray-800">{{ $guest->name }}</p>
                                    <span class="text-xs px-2 py-1 rounded-full bg-rose-50 text-rose-600">
                                        {{ config('invitation.rsvp_status')[$guest->rsvp_status] ?? $guest->rsvp_status }}
                                    </span>
                                </div>
                                <p class="text-gray-600">{{ $guest->message }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- Footer -->
        <footer class="bg-gradient-to-r from-rose-500 to-pink-500 text-white py-12 text-center">
            <p class="text-2xl font-script mb-2">Terima Kasih</p>
            <p class="text-sm opacity-80">Dibuat dengan ❤️ Dewafilament</p>
        </footer>

    </div>
</div>
