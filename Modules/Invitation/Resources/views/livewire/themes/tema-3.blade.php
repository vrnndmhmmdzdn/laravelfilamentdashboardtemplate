<div x-data="{
    isOpen: @entangle('isOpen'),
    openInvitation() {
        this.isOpen = true;
    }
}" class="min-h-screen bg-white text-gray-900 font-sans antialiased overflow-x-hidden">

    <style>
        [x-cloak] { display: none !important; }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-slideIn { animation: slideIn 0.8s ease-out forwards; }
        .animate-fadeIn { animation: fadeIn 1.2s ease-out forwards; }
        .animate-fadeInUp { animation: fadeInUp 1s ease-out forwards; }

        .cover-leave-active {
            transition: transform 1.2s cubic-bezier(0.65, 0, 0.35, 1);
        }
        .cover-leave-to {
            transform: translateY(-100%);
        }
    </style>

    <!-- Music Control -->
    @if($invitation->enable_music && $invitation->background_music)
        <div class="fixed bottom-6 right-6 z-50" x-show="isOpen" x-cloak>
            <button wire:click="toggleMusic" class="w-12 h-12 flex items-center justify-center bg-black text-white hover:bg-gray-800 transition-colors">
                @if($showMusic)
                    <span class="text-xs">||</span>
                    <audio id="bgMusic" autoplay loop>
                        <source src="{{ Storage::url($invitation->background_music) }}" type="audio/mpeg">
                    </audio>
                @else
                    <span class="text-xs">▶</span>
                @endif
            </button>
        </div>
    @endif

    <!-- Cover Section -->
    <div x-show="!isOpen"
         x-transition:leave="cover-leave-active"
         x-transition:leave-start="transform translate-y-0"
         x-transition:leave-end="cover-leave-to"
         class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-white overflow-hidden">

        <div class="text-center px-6 max-w-lg mx-auto">
            <div class="mb-8 space-y-2">
                <div class="w-32 h-px bg-gray-900 mx-auto"></div>
                <p class="text-sm tracking-[0.5em] uppercase">Wedding Invitation</p>
                <div class="w-32 h-px bg-gray-900 mx-auto"></div>
            </div>

            @if($recipientName)
                <div class="mb-8">
                    <p class="text-xs uppercase tracking-[0.3em] text-gray-600">Kepada Yth.</p>
                    <p class="text-2xl md:text-3xl font-medium text-gray-900">{{ $recipientName }}</p>
                </div>
            @endif

            <!-- Couple Photos on Cover -->
            <div class="flex justify-center items-center gap-6 mb-8">
                @if($invitation->groom_photo)
                    <div class="w-24 h-24 md:w-32 md:h-32 rounded-full overflow-hidden border-2 border-gray-900">
                        <img src="{{ Storage::url($invitation->groom_photo) }}" alt="{{ $invitation->groom_name }}" class="w-full h-full object-cover">
                    </div>
                @endif
                @if($invitation->bride_photo)
                    <div class="w-24 h-24 md:w-32 md:h-32 rounded-full overflow-hidden border-2 border-gray-900">
                        <img src="{{ Storage::url($invitation->bride_photo) }}" alt="{{ $invitation->bride_name }}" class="w-full h-full object-cover">
                    </div>
                @endif
            </div>

            <h1 class="text-4xl md:text-6xl font-light mb-4 leading-tight">
                {{ $invitation->groom_name }}
            </h1>

            <p class="text-2xl md:text-3xl font-light my-4">&</p>

            <h1 class="text-4xl md:text-6xl font-light mb-8 leading-tight">
                {{ $invitation->bride_name }}
            </h1>

            <div class="space-y-2 text-lg mb-12">
                @if($invitation->wedding_date)
                <p>{{ \Carbon\Carbon::parse($invitation->wedding_date)->isoFormat('DD.MM.YYYY') }}</p>
                @elseif($invitation->reception_date)
                <p>{{ \Carbon\Carbon::parse($invitation->reception_date)->isoFormat('DD.MM.YYYY') }}</p>
                @endif
            </div>

            <button @click="openInvitation(); @if($invitation->enable_music && !$showMusic) $wire.toggleMusic() @endif"
                    class="bg-black text-white px-10 py-4 hover:bg-gray-800 transition-colors uppercase tracking-wider text-sm flex items-center gap-3 mx-auto">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/>
                </svg>
                Buka Undangan
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div x-show="isOpen" x-cloak class="min-h-screen">

        <!-- Hero Section -->
        <section class="min-h-screen flex items-center justify-center px-4 relative">
            <div class="max-w-4xl mx-auto text-center">
                <div class="mb-12 space-y-2 opacity-0 animate-fadeIn" style="animation-delay: 0.2s;">
                    <div class="w-32 h-px bg-gray-900 mx-auto"></div>
                    <p class="text-sm tracking-[0.5em] uppercase">Wedding Invitation</p>
                    <div class="w-32 h-px bg-gray-900 mx-auto"></div>
                </div>

                <!-- Couple Photos -->
                <div class="flex justify-center items-center gap-8 md:gap-16 mb-12 opacity-0 animate-fadeIn" style="animation-delay: 0.3s;">
                    @if($invitation->groom_photo)
                        <div class="text-center">
                            <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-2 border-gray-900 mx-auto mb-4">
                                <img src="{{ Storage::url($invitation->groom_photo) }}" alt="{{ $invitation->groom_name }}" class="w-full h-full object-cover">
                            </div>
                        </div>
                    @endif
                    @if($invitation->bride_photo)
                        <div class="text-center">
                            <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-2 border-gray-900 mx-auto mb-4">
                                <img src="{{ Storage::url($invitation->bride_photo) }}" alt="{{ $invitation->bride_name }}" class="w-full h-full object-cover">
                            </div>
                        </div>
                    @endif
                </div>

                <h1 class="text-6xl md:text-8xl font-light mb-8 leading-tight opacity-0 animate-slideIn" style="animation-delay: 0.4s;">
                    {{ $invitation->groom_name }}
                </h1>

                <p class="text-3xl md:text-4xl font-light my-8 opacity-0 animate-fadeIn" style="animation-delay: 0.6s;">&</p>

                <h1 class="text-6xl md:text-8xl font-light mb-12 leading-tight opacity-0 animate-slideIn" style="animation-delay: 0.8s;">
                    {{ $invitation->bride_name }}
                </h1>

                <div class="space-y-4 text-lg opacity-0 animate-fadeIn" style="animation-delay: 1s;">
                    @if($invitation->wedding_date)
                    <p>{{ \Carbon\Carbon::parse($invitation->wedding_date)->isoFormat('DD.MM.YYYY') }}</p>
                    <p class="text-gray-600">{{ \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') }}</p>
                    @elseif($invitation->reception_date)
                    <p>{{ \Carbon\Carbon::parse($invitation->reception_date)->isoFormat('DD.MM.YYYY') }}</p>
                    <p class="text-gray-600">{{ \Carbon\Carbon::parse($invitation->reception_time)->format('H:i') }}</p>
                    @endif
                </div>
            </div>

            <!-- Vertical Line -->
            <div class="absolute right-8 top-1/2 transform -translate-y-1/2 w-px h-64 bg-gray-300 hidden lg:block"></div>
        </section>

        <!-- About Section -->
        @if($invitation->description)
            <section class="py-32 px-4">
                <div class="max-w-3xl mx-auto">
                    <div class="flex items-center gap-8 mb-12">
                        <div class="flex-1 h-px bg-gray-300"></div>
                        <span class="text-sm tracking-widest uppercase">Tentang Kami</span>
                        <div class="flex-1 h-px bg-gray-300"></div>
                    </div>

                    <p class="text-center text-xl md:text-2xl font-light leading-relaxed text-gray-700">
                        {{ $invitation->description }}
                    </p>
                </div>
            </section>
        @endif

        <!-- Event Details -->
        <section class="py-32 px-4 bg-gray-50">
            <div class="max-w-5xl mx-auto">
                <div class="grid md:grid-cols-2 gap-16">
                    <!-- Akad Nikah -->
                    @if($invitation->wedding_date)
                    <div class="text-center md:text-left">
                        <h3 class="text-sm tracking-widest uppercase mb-8">Akad Nikah</h3>
                        <div class="space-y-6">
                            <div>
                                <p class="text-4xl md:text-5xl font-light mb-2">
                                    {{ \Carbon\Carbon::parse($invitation->wedding_date)->format('d') }}
                                </p>
                                <p class="text-xl text-gray-600">
                                    {{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('MMMM YYYY') }}
                                </p>
                            </div>
                            <div class="w-16 h-px bg-gray-300"></div>
                            @if($invitation->wedding_time)
                            <p class="text-2xl">{{ \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') }} @if($invitation->wedding_end_time) - {{ \Carbon\Carbon::parse($invitation->wedding_end_time)->format('H:i') }} @endif WIB</p>
                            @endif
                            @if($invitation->wedding_venue_name)
                            <div class="mt-4">
                                <h4 class="text-lg font-medium">{{ $invitation->wedding_venue_name }}</h4>
                                @if($invitation->wedding_venue_address)
                                <p class="text-gray-600 text-sm">{{ $invitation->wedding_venue_address }}</p>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Resepsi -->
                    @if($invitation->reception_date)
                    <div class="text-center md:text-left">
                        <h3 class="text-sm tracking-widest uppercase mb-8">Resepsi</h3>
                        <div class="space-y-6">
                            <div>
                                <p class="text-4xl md:text-5xl font-light mb-2">
                                    {{ \Carbon\Carbon::parse($invitation->reception_date)->format('d') }}
                                </p>
                                <p class="text-xl text-gray-600">
                                    {{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('MMMM YYYY') }}
                                </p>
                            </div>
                            <div class="w-16 h-px bg-gray-300"></div>
                            @if($invitation->reception_time)
                            <p class="text-2xl">{{ \Carbon\Carbon::parse($invitation->reception_time)->format('H:i') }} @if($invitation->reception_end_time) - {{ \Carbon\Carbon::parse($invitation->reception_end_time)->format('H:i') }} @endif WIB</p>
                            @endif
                            
                            @if($invitation->reception_date && $invitation->reception_time)
                            <a href="https://www.google.com/calendar/render?action=TEMPLATE&text=Pernikahan+{{ urlencode($invitation->bride_name) }}+%26+{{ urlencode($invitation->groom_name) }}&dates={{ \Carbon\Carbon::parse($invitation->reception_date->format('Y-m-d') . ' ' . $invitation->reception_time->format('H:i:s'))->format('Ymd\THis') }}/{{ \Carbon\Carbon::parse($invitation->reception_date->format('Y-m-d') . ' ' . $invitation->reception_time->format('H:i:s'))->addHours(2)->format('Ymd\THis') }}&details={{ urlencode($invitation->description) }}&location={{ urlencode($invitation->venue_name . ', ' . $invitation->venue_address) }}" 
                               target="_blank"
                               class="inline-block mt-4 border-b-2 border-black pb-1 hover:border-gray-400 transition-colors text-sm">
                                Simpan ke Kalender →
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Location -->
                @if($invitation->venue_name)
                    <div class="mt-16 text-center">
                        <h3 class="text-sm tracking-widest uppercase mb-8">Lokasi Resepsi</h3>
                        <div class="space-y-4">
                            <h4 class="text-2xl font-light">{{ $invitation->venue_name }}</h4>
                            @if($invitation->venue_address)
                                <p class="text-gray-600">{{ $invitation->venue_address }}</p>
                            @endif
                            @if($this->getEmbedMapUrl())
                                <div class="max-w-2xl mx-auto aspect-video border-2 border-gray-300 overflow-hidden mb-4">
                                    <iframe src="{{ $this->getEmbedMapUrl() }}" class="w-full h-full border-0"
                                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                                <a href="{{ $invitation->venue_map_url }}" target="_blank"
                                    class="inline-block border-b-2 border-black pb-1 hover:border-gray-400 transition-colors">
                                    Buka di Google Maps →
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Gallery -->
        @if($invitation->enable_gallery && $invitation->galleries->count() > 0)
            <section class="py-32 px-4">
                <div class="max-w-6xl mx-auto">
                    <div class="flex items-center gap-8 mb-16">
                        <div class="flex-1 h-px bg-gray-300"></div>
                        <span class="text-sm tracking-widest uppercase">Galeri</span>
                        <div class="flex-1 h-px bg-gray-300"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($invitation->galleries as $gallery)
                            <div class="relative group overflow-hidden aspect-square">
                                <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->caption }}"
                                    class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-500"
                                    loading="lazy">
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- RSVP -->
        @if($invitation->enable_rsvp)
            <section class="py-32 px-4 bg-gray-50">
                <div class="max-w-2xl mx-auto">
                    <div class="flex items-center gap-8 mb-16">
                        <div class="flex-1 h-px bg-gray-300"></div>
                        <span class="text-sm tracking-widest uppercase">Konfirmasi Kehadiran</span>
                        <div class="flex-1 h-px bg-gray-300"></div>
                    </div>

                    @if($invitation->rsvp_deadline && now()->greaterThan($invitation->rsvp_deadline))
                        <div class="text-center py-12">
                            <p class="text-gray-600">Batas waktu konfirmasi telah berakhir</p>
                        </div>
                    @elseif($rsvpSubmitted)
                        <div class="text-center py-16">
                            <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mx-auto mb-8">
                                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <h3 class="text-2xl tracking-wider uppercase mb-4">Terima Kasih</h3>
                            <p class="text-gray-600 mb-2">Konfirmasi kehadiran Anda telah kami terima.</p>
                            <p class="text-gray-500 text-sm">Kami sangat menantikan kehadiran Anda di hari bahagia kami.</p>
                        </div>
                    @else

                        <form wire:submit.prevent="submitRsvp" class="space-y-8">
                            <div>
                                <input type="text" wire:model="name" placeholder="Nama Lengkap *"
                                    class="w-full border-0 border-b-2 border-gray-300 pb-3 focus:border-black focus:outline-none transition-colors bg-transparent"
                                    required>
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <input type="tel" wire:model="phone" placeholder="No. Telepon"
                                    class="w-full border-0 border-b-2 border-gray-300 pb-3 focus:border-black focus:outline-none transition-colors bg-transparent">
                                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <select wire:model="rsvp_status"
                                    class="w-full border-0 border-b-2 border-gray-300 pb-3 focus:border-black focus:outline-none transition-colors bg-transparent"
                                    required>
                                    <option value="">Status Kehadiran *</option>
                                    <option value="attending">Hadir</option>
                                    <option value="not_attending">Tidak Hadir</option>
                                    <option value="maybe">Belum Pasti</option>
                                </select>
                                @error('rsvp_status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <input type="number" wire:model="number_of_guests" min="1" max="10" placeholder="Jumlah Tamu"
                                    class="w-full border-0 border-b-2 border-gray-300 pb-3 focus:border-black focus:outline-none transition-colors bg-transparent">
                                @error('number_of_guests') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <textarea wire:model="message" rows="4" placeholder="Pesan & Ucapan"
                                    class="w-full border-0 border-b-2 border-gray-300 pb-3 focus:border-black focus:outline-none transition-colors bg-transparent resize-none"></textarea>
                                @error('message') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <button type="submit"
                                class="w-full bg-black text-white py-4 hover:bg-gray-800 transition-colors uppercase tracking-wider text-sm">
                                Kirim
                            </button>
                        </form>
                    @endif
                </div>
            </section>
        @endif

        @if($invitation->show_rsvp_public && count($publicGuestMessages) > 0)
            <section class="py-24 px-4">
                <div class="max-w-5xl mx-auto">
                    <div class="flex items-center gap-8 mb-12">
                        <div class="flex-1 h-px bg-gray-300"></div>
                        <span class="text-sm tracking-widest uppercase">Ucapan & Doa</span>
                        <div class="flex-1 h-px bg-gray-300"></div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        @foreach($publicGuestMessages as $guest)
                            <article class="border border-gray-200 p-6 bg-white">
                                <div class="flex items-center justify-between mb-4">
                                    <p class="uppercase tracking-wide text-sm font-medium">{{ $guest->name }}</p>
                                    <span class="text-xs text-gray-500 uppercase">
                                        {{ config('invitation.rsvp_status')[$guest->rsvp_status] ?? $guest->rsvp_status }}
                                    </span>
                                </div>
                                <p class="text-gray-700 leading-relaxed">{{ $guest->message }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- Footer -->
        <footer class="py-12 px-4 text-center border-t border-gray-200">
            <p class="text-sm tracking-widest uppercase text-gray-600">Created with ❤️ Dewafilament</p>
        </footer>

    </div>
</div>
