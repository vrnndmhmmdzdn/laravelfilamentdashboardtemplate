<div x-data="{
    isOpen: @entangle('isOpen'),
    openInvitation() {
        this.isOpen = true;
    }
}"
    class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 font-sans antialiased overflow-x-hidden">

    <style>
        [x-cloak] {
            display: none !important;
        }

        @keyframes slideInFromLeft {
            from {
                opacity: 0;
                transform: translateX(-100px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInFromRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .animate-slideInLeft {
            animation: slideInFromLeft 1s ease-out forwards;
        }

        .animate-slideInRight {
            animation: slideInFromRight 1s ease-out forwards;
        }

        .animate-bounceIn {
            animation: bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
        }

        .animate-pulse-slow {
            animation: pulse 2s ease-in-out infinite;
        }

        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .cover-leave-active {
            transition: transform 1.2s cubic-bezier(0.65, 0, 0.35, 1), opacity 0.8s ease;
        }

        .cover-leave-to {
            transform: translateY(-100%);
            opacity: 0;
        }
    </style>

    <!-- Music Control -->
    @if($invitation->enable_music && $invitation->background_music)
        <div class="fixed bottom-6 right-6 z-50" x-show="isOpen" x-cloak>
            <button wire:click="toggleMusic"
                class="w-16 h-16 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-full shadow-2xl hover:scale-110 transition-transform duration-300 flex items-center justify-center">
                @if($showMusic)
                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM7 8a1 1 0 012 0v4a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z"
                            clip-rule="evenodd" />
                    </svg>
                    <audio id="bgMusic" autoplay loop>
                        <source src="{{ Storage::url($invitation->background_music) }}" type="audio/mpeg">
                    </audio>
                @else
                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                            clip-rule="evenodd" />
                    </svg>
                @endif
            </button>
        </div>
    @endif

    <!-- Cover Section -->
    <div x-show="!isOpen" x-transition:leave="cover-leave-active"
        x-transition:leave-start="transform translate-y-0 opacity-100" x-transition:leave-end="cover-leave-to"
        class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 overflow-hidden">

        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div
                class="absolute top-20 left-10 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse-slow">
            </div>
            <div class="absolute top-40 right-10 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse-slow"
                style="animation-delay: 1s;"></div>
            <div class="absolute -bottom-8 left-1/2 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse-slow"
                style="animation-delay: 2s;"></div>
        </div>

        <div class="relative z-10 text-center px-6 max-w-xl mx-auto">
            <div class="inline-block px-6 py-2 glass rounded-full mb-8">
                <p
                    class="text-sm tracking-wider uppercase bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent font-semibold">
                    Wedding Invitation
                </p>
            </div>

            @if($recipientName)
                <div class="glass rounded-2xl px-6 py-3 inline-block mb-8">
                    <p class="text-xs uppercase tracking-widest text-gray-600">Kepada Yth.</p>
                    <p class="text-xl md:text-2xl font-semibold text-gray-800">{{ $recipientName }}</p>
                </div>
            @endif

            <!-- Couple Photos -->
            <div class="flex justify-center items-center gap-6 mb-8">
                @if($invitation->groom_photo)
                    <div class="w-28 h-28 md:w-36 md:h-36 rounded-full overflow-hidden ring-4 ring-purple-200 shadow-xl">
                        <img src="{{ Storage::url($invitation->groom_photo) }}" alt="{{ $invitation->groom_name }}"
                            class="w-full h-full object-cover">
                    </div>
                @endif
                @if($invitation->bride_photo)
                    <div class="w-28 h-28 md:w-36 md:h-36 rounded-full overflow-hidden ring-4 ring-pink-200 shadow-xl">
                        <img src="{{ Storage::url($invitation->bride_photo) }}" alt="{{ $invitation->bride_name }}"
                            class="w-full h-full object-cover">
                    </div>
                @endif
            </div>

            <h1 class="text-4xl md:text-6xl font-bold gradient-text mb-2">{{ $invitation->groom_name }}</h1>
            <p class="text-2xl md:text-3xl gradient-text my-4">&</p>
            <h1 class="text-4xl md:text-6xl font-bold gradient-text mb-8">{{ $invitation->bride_name }}</h1>

            <div class="glass rounded-2xl px-8 py-4 inline-block mb-10">
                @if($invitation->wedding_date)
                    <p class="text-lg md:text-xl font-semibold">
                        {{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                    </p>
                @elseif($invitation->reception_date)
                    <p class="text-lg md:text-xl font-semibold">
                        {{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                    </p>
                @endif
            </div>

            <div class="block">
                <button
                    @click="openInvitation(); @if($invitation->enable_music && !$showMusic) $wire.toggleMusic() @endif"
                    class="inline-flex items-center gap-3 px-10 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-full hover:shadow-2xl transform hover:scale-105 transition-all duration-300 font-semibold">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76" />
                    </svg>
                    Buka Undangan
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div x-show="isOpen" x-cloak class="min-h-screen">

        <!-- Hero Section -->
        <div class="relative min-h-screen flex items-center justify-center px-4 overflow-hidden">
            <!-- Animated Background Elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div
                    class="absolute top-20 left-10 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse-slow">
                </div>
                <div class="absolute top-40 right-10 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse-slow"
                    style="animation-delay: 1s;"></div>
                <div class="absolute -bottom-8 left-1/2 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse-slow"
                    style="animation-delay: 2s;"></div>
            </div>

            <div class="relative z-10 max-w-6xl mx-auto">
                <div class="text-center mb-12">
                    <div class="inline-block px-6 py-2 glass rounded-full mb-8 opacity-0 animate-bounceIn">
                        <p
                            class="text-sm tracking-wider uppercase bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent font-semibold">
                            Wedding Invitation
                        </p>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-8 md:gap-16 items-center mb-12">
                    <div class="text-right opacity-0 animate-slideInLeft" style="animation-delay: 0.3s;">
                        @if($invitation->groom_photo)
                            <div
                                class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden mx-auto md:ml-auto md:mr-0 mb-4 ring-4 ring-purple-200 shadow-xl">
                                <img src="{{ Storage::url($invitation->groom_photo) }}" alt="{{ $invitation->groom_name }}"
                                    class="w-full h-full object-cover">
                            </div>
                        @endif
                        <h1 class="text-5xl md:text-7xl font-bold gradient-text mb-4">
                            {{ $invitation->groom_name }}
                        </h1>
                        <div class="inline-block px-8 py-3 glass rounded-2xl">
                            <p class="text-gray-600">Mempelai Pria</p>
                        </div>
                    </div>

                    <div class="text-left opacity-0 animate-slideInRight" style="animation-delay: 0.3s;">
                        @if($invitation->bride_photo)
                            <div
                                class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden mx-auto md:mr-auto md:ml-0 mb-4 ring-4 ring-pink-200 shadow-xl">
                                <img src="{{ Storage::url($invitation->bride_photo) }}" alt="{{ $invitation->bride_name }}"
                                    class="w-full h-full object-cover">
                            </div>
                        @endif
                        <h1 class="text-5xl md:text-7xl font-bold gradient-text mb-4">
                            {{ $invitation->bride_name }}
                        </h1>
                        <div class="inline-block px-8 py-3 glass rounded-2xl">
                            <p class="text-gray-600">Mempelai Wanita</p>
                        </div>
                    </div>
                </div>

                <div class="text-center opacity-0 animate-bounceIn" style="animation-delay: 0.6s;">
                    <div class="inline-block glass rounded-3xl px-12 py-6 shadow-xl">
                        @if($invitation->wedding_date)
                            <p class="text-2xl md:text-3xl font-semibold mb-2">
                                {{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                            </p>
                            <p class="text-xl text-gray-600">
                                🕐 {{ \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') }} WIB
                            </p>
                        @elseif($invitation->reception_date)
                            <p class="text-2xl md:text-3xl font-semibold mb-2">
                                {{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                            </p>
                            <p class="text-xl text-gray-600">
                                🕐 {{ \Carbon\Carbon::parse($invitation->reception_time)->format('H:i') }} WIB
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Story Section -->
        @if($invitation->description)
            <section id="details" class="py-20 px-4">
                <div class="max-w-4xl mx-auto">
                    <div class="text-center mb-12">
                        <h2 class="text-4xl md:text-5xl font-bold gradient-text mb-4">Kisah Kami</h2>
                        <div class="w-24 h-1 bg-gradient-to-r from-purple-600 to-pink-600 mx-auto rounded-full"></div>
                    </div>

                    <div class="glass rounded-3xl p-8 md:p-12 shadow-2xl">
                        <p class="text-lg md:text-xl text-gray-700 leading-relaxed text-center">
                            {{ $invitation->description }}
                        </p>
                    </div>
                </div>
            </section>
        @endif

        <!-- Event Details -->
        <section class="py-20 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-4xl md:text-5xl font-bold gradient-text mb-4">Detail Acara</h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-purple-600 to-pink-600 mx-auto rounded-full"></div>
                </div>

                <div class="grid md:grid-cols-2 gap-8 mb-12">
                    <!-- Akad Nikah -->
                    @if($invitation->wedding_date)
                    <div class="glass rounded-3xl p-8 text-center transform hover:scale-105 transition-transform duration-300">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 gradient-text">Akad Nikah</h3>
                        <p class="text-gray-700">{{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('dddd') }}</p>
                        <p class="text-3xl font-bold my-2">{{ \Carbon\Carbon::parse($invitation->wedding_date)->format('d') }}</p>
                        <p class="text-gray-700 mb-4">{{ \Carbon\Carbon::parse($invitation->wedding_date)->locale('id')->isoFormat('MMMM YYYY') }}</p>
                        @if($invitation->wedding_time)
                        <p class="text-xl font-semibold mb-2">{{ \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') }} @if($invitation->wedding_end_time) - {{ \Carbon\Carbon::parse($invitation->wedding_end_time)->format('H:i') }} @endif WIB</p>
                        @endif
                        @if($invitation->wedding_venue_name)
                        <p class="text-lg font-medium text-gray-800 mt-4">{{ $invitation->wedding_venue_name }}</p>
                        @endif
                        @if($invitation->wedding_venue_address)
                        <p class="text-sm text-gray-600">{{ $invitation->wedding_venue_address }}</p>
                        @endif
                    </div>
                    @endif

                    <!-- Resepsi -->
                    @if($invitation->reception_date)
                    <div class="glass rounded-3xl p-8 text-center transform hover:scale-105 transition-transform duration-300">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 gradient-text">Resepsi</h3>
                        <p class="text-gray-700">{{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('dddd') }}</p>
                        <p class="text-3xl font-bold my-2">{{ \Carbon\Carbon::parse($invitation->reception_date)->format('d') }}</p>
                        <p class="text-gray-700 mb-4">{{ \Carbon\Carbon::parse($invitation->reception_date)->locale('id')->isoFormat('MMMM YYYY') }}</p>
                        @if($invitation->reception_time)
                        <p class="text-xl font-semibold mb-2">{{ \Carbon\Carbon::parse($invitation->reception_time)->format('H:i') }} @if($invitation->reception_end_time) - {{ \Carbon\Carbon::parse($invitation->reception_end_time)->format('H:i') }} @endif WIB</p>
                        @endif
                        @if($invitation->venue_name)
                        <p class="text-lg font-medium text-gray-800 mt-4">{{ $invitation->venue_name }}</p>
                        @endif
                        @if($invitation->venue_address)
                        <p class="text-sm text-gray-600">{{ $invitation->venue_address }}</p>
                        @endif

                        @if($invitation->venue_map_url)
                        <a href="{{ $invitation->venue_map_url }}" target="_blank"
                            class="inline-block mt-4 px-6 py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-full text-sm hover:shadow-lg transition-shadow">
                            Buka Peta
                        </a>
                        @endif
                    </div>
                    @endif
                </div>

                <!-- Save to Calendar -->
                <div class="text-center mb-8">
                    @if($invitation->reception_date && $invitation->reception_time)
                    <a href="https://www.google.com/calendar/render?action=TEMPLATE&text=Pernikahan+{{ urlencode($invitation->bride_name) }}+%26+{{ urlencode($invitation->groom_name) }}&dates={{ \Carbon\Carbon::parse($invitation->reception_date->format('Y-m-d') . ' ' . $invitation->reception_time->format('H:i:s'))->format('Ymd\THis') }}/{{ \Carbon\Carbon::parse($invitation->reception_date->format('Y-m-d') . ' ' . $invitation->reception_time->format('H:i:s'))->addHours(2)->format('Ymd\THis') }}&details={{ urlencode($invitation->description) }}&location={{ urlencode($invitation->venue_name . ', ' . $invitation->venue_address) }}"
                       target="_blank"
                       class="inline-block px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-full hover:shadow-lg transition-shadow">
                        📅 Simpan ke Kalender
                    </a>
                    @endif
                </div>

                <!-- Google Maps Embed -->
                @if($this->getEmbedMapUrl())
                    <div class="mt-12 max-w-3xl mx-auto">
                        <div class="glass rounded-3xl overflow-hidden aspect-[4/3]">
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
            <section class="py-20 px-4">
                <div class="max-w-6xl mx-auto">
                    <div class="text-center mb-12">
                        <h2 class="text-4xl md:text-5xl font-bold gradient-text mb-4">Galeri</h2>
                        <div class="w-24 h-1 bg-gradient-to-r from-purple-600 to-pink-600 mx-auto rounded-full"></div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($invitation->galleries as $gallery)
                            <div
                                class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 aspect-square">
                                <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->caption }}"
                                    class="w-full h-full object-cover transform group-hover:scale-110 group-hover:rotate-2 transition-all duration-500"
                                    loading="lazy">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-purple-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    @if($gallery->caption)
                                        <div class="absolute bottom-0 left-0 right-0 p-4">
                                            <p class="text-white font-medium">{{ $gallery->caption }}</p>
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
                        <h2 class="text-4xl md:text-5xl font-bold gradient-text mb-4">Konfirmasi Kehadiran</h2>
                        <p class="text-gray-600">Mohon konfirmasi kehadiran Anda</p>
                    </div>

                    @if($invitation->rsvp_deadline && now()->greaterThan($invitation->rsvp_deadline))
                        <div class="glass rounded-3xl p-8 text-center">
                            <p class="text-gray-700">Batas waktu konfirmasi telah berakhir</p>
                        </div>
                    @elseif($rsvpSubmitted)
                        <div class="glass rounded-3xl p-12 md:p-16 shadow-2xl text-center">
                            <div class="w-20 h-20 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                                <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <h3 class="text-3xl md:text-4xl font-bold gradient-text mb-4">Terima Kasih!</h3>
                            <p class="text-gray-600 text-lg mb-2">Konfirmasi kehadiran Anda telah kami terima.</p>
                            <p class="text-gray-500">Kami sangat menantikan kehadiran Anda di hari bahagia kami 💕</p>
                        </div>
                    @else

                        <form wire:submit.prevent="submitRsvp" class="glass rounded-3xl p-8 md:p-12 shadow-2xl">
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap *</label>
                                    <input type="text" wire:model="name"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none transition-colors"
                                        required>
                                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">No. Telepon</label>
                                    <input type="tel" wire:model="phone"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none transition-colors">
                                    @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Status Kehadiran *</label>
                                    <select wire:model="rsvp_status"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none transition-colors"
                                        required>
                                        <option value="">Pilih Status</option>
                                        <option value="attending">✓ Hadir</option>
                                        <option value="not_attending">✗ Tidak Hadir</option>
                                        <option value="maybe">? Belum Pasti</option>
                                    </select>
                                    @error('rsvp_status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Jumlah Tamu</label>
                                    <input type="number" wire:model="number_of_guests" min="1" max="10"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none transition-colors">
                                    @error('number_of_guests') <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Pesan & Ucapan</label>
                                    <textarea wire:model="message" rows="4"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none transition-colors"></textarea>
                                    @error('message') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <button type="submit"
                                    class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white py-4 rounded-xl hover:shadow-2xl transform hover:scale-[1.02] transition-all duration-300 font-semibold text-lg">
                                    Kirim Konfirmasi
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </section>
        @endif

        @if($invitation->show_rsvp_public && count($publicGuestMessages) > 0)
            <section class="py-16 px-4">
                <div class="max-w-4xl mx-auto">
                    <div class="text-center mb-10">
                        <h2 class="text-4xl md:text-5xl font-bold gradient-text mb-3">Ucapan & Doa</h2>
                        <p class="text-gray-600">Dari keluarga dan sahabat tercinta</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">
                        @foreach($publicGuestMessages as $guest)
                            <div class="glass rounded-2xl p-6 shadow-lg">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="font-semibold text-gray-800">{{ $guest->name }}</p>
                                    <span class="text-xs px-2 py-1 rounded-full bg-white/80 text-gray-600">
                                        {{ config('invitation.rsvp_status')[$guest->rsvp_status] ?? $guest->rsvp_status }}
                                    </span>
                                </div>
                                <p class="text-gray-600 leading-relaxed">{{ $guest->message }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- Footer -->
        <footer class="py-12 px-4 text-center">
            <p class="text-gray-600">Created with ❤️ Dewafilament</p>
        </footer>

    </div>
</div>
