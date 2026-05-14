<div class="min-h-screen bg-gray-50">
    <!-- Hero Section with Cover Image -->
    <div class="relative h-screen bg-cover bg-center" style="background-image: url('{{ $invitation->cover_image ? Storage::url($invitation->cover_image) : 'https://via.placeholder.com/1920x1080' }}');">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        <div class="relative z-10 flex flex-col items-center justify-center h-full text-white px-4">
            <p class="text-lg md:text-xl uppercase tracking-widest mb-4">{{ config('invitation.event_types')[$invitation->event_type] ?? $invitation->event_type }}</p>
            
            <h1 class="font-script text-5xl md:text-7xl lg:text-8xl mb-8 text-center">
                {{ $invitation->groom_name }} & {{ $invitation->bride_name }}
            </h1>
            
            <div class="text-center mb-8">
                @if($invitation->wedding_date)
                <p class="text-xl md:text-2xl mb-2">{{ \Carbon\Carbon::parse($invitation->wedding_date)->isoFormat('dddd, D MMMM YYYY') }}</p>
                <p class="text-lg md:text-xl">{{ \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') }} WIB</p>
                @elseif($invitation->reception_date)
                <p class="text-xl md:text-2xl mb-2">{{ \Carbon\Carbon::parse($invitation->reception_date)->isoFormat('dddd, D MMMM YYYY') }}</p>
                <p class="text-lg md:text-xl">{{ \Carbon\Carbon::parse($invitation->reception_time)->format('H:i') }} WIB</p>
                @endif
            </div>

            <a href="#detail" class="mt-8 px-8 py-3 bg-white text-gray-800 rounded-full hover:bg-gray-100 transition duration-300">
                Lihat Undangan
            </a>
        </div>

        <!-- Music Control -->
        @if($invitation->enable_music && $invitation->background_music)
        <button wire:click="toggleMusic" class="fixed bottom-8 right-8 z-50 bg-white p-4 rounded-full shadow-lg hover:shadow-xl transition duration-300">
            @if($showMusic)
                <svg class="w-6 h-6 text-gray-800" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM7 8a1 1 0 012 0v4a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <audio id="bgMusic" autoplay loop>
                    <source src="{{ Storage::url($invitation->background_music) }}" type="audio/mpeg">
                </audio>
            @else
                <svg class="w-6 h-6 text-gray-800" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                </svg>
            @endif
        </button>
        @endif
    </div>

    <!-- Detail Section -->
    <section id="detail" class="py-16 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="font-script text-4xl md:text-5xl mb-6">Detail Acara</h2>
            
            @if($invitation->description)
            <p class="text-gray-600 mb-8 leading-relaxed">{{ $invitation->description }}</p>
            @endif

            <div class="grid md:grid-cols-2 gap-8 mb-8">
                <!-- Groom -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="font-script text-3xl mb-2">{{ $invitation->groom_name }}</h3>
                    <p class="text-gray-600">Mempelai Pria</p>
                </div>

                <!-- Bride -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="font-script text-3xl mb-2">{{ $invitation->bride_name }}</h3>
                    <p class="text-gray-600">Mempelai Wanita</p>
                </div>
            </div>

            <!-- Event Details -->
            <div class="grid md:grid-cols-2 gap-8 mb-8">
                <!-- Akad Nikah -->
                @if($invitation->wedding_date)
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <svg class="w-12 h-12 mx-auto mb-3 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                    </svg>
                    <h3 class="text-xl font-semibold mb-4">Akad Nikah</h3>
                    <p class="text-gray-600">{{ \Carbon\Carbon::parse($invitation->wedding_date)->isoFormat('dddd, D MMMM YYYY') }}</p>
                    @if($invitation->wedding_time)
                    <p class="text-gray-600 mb-4">{{ \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') }} 
                        @if($invitation->wedding_end_time) - {{ \Carbon\Carbon::parse($invitation->wedding_end_time)->format('H:i') }} @endif WIB
                    </p>
                    @endif
                    @if($invitation->wedding_venue_name)
                    <p class="text-gray-800 font-medium">{{ $invitation->wedding_venue_name }}</p>
                    @endif
                    @if($invitation->wedding_venue_address)
                    <p class="text-gray-600 text-sm">{{ $invitation->wedding_venue_address }}</p>
                    @endif
                </div>
                @endif

                <!-- Resepsi -->
                @if($invitation->reception_date)
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <svg class="w-12 h-12 mx-auto mb-3 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                    <h3 class="text-xl font-semibold mb-4">Resepsi</h3>
                    <p class="text-gray-600">{{ \Carbon\Carbon::parse($invitation->reception_date)->isoFormat('dddd, D MMMM YYYY') }}</p>
                    @if($invitation->reception_time)
                    <p class="text-gray-600 mb-4">{{ \Carbon\Carbon::parse($invitation->reception_time)->format('H:i') }} 
                        @if($invitation->reception_end_time) - {{ \Carbon\Carbon::parse($invitation->reception_end_time)->format('H:i') }} @endif WIB
                    </p>
                    @endif
                    @if($invitation->venue_name)
                    <p class="text-gray-800 font-medium">{{ $invitation->venue_name }}</p>
                    @endif
                    @if($invitation->venue_address)
                    <p class="text-gray-600 text-sm mb-4">{{ $invitation->venue_address }}</p>
                    @endif
                    @if($invitation->venue_map_url)
                    <a href="{{ $invitation->venue_map_url }}" target="_blank" class="inline-block px-6 py-2 bg-rose-500 text-white rounded-full hover:bg-rose-600 transition duration-300">
                        Buka Google Maps
                    </a>
                    @endif
                </div>
                @endif
            </div>

            @if($invitation->additional_info)
            <div class="bg-rose-50 p-6 rounded-lg mb-8">
                <p class="text-gray-700">{{ $invitation->additional_info }}</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Gallery Section -->
    @if($invitation->enable_gallery && $invitation->galleries->count() > 0)
    <section class="py-16 px-4 bg-white">
        <div class="max-w-6xl mx-auto">
            <h2 class="font-script text-4xl md:text-5xl text-center mb-12">Galeri Foto</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($invitation->galleries as $gallery)
                <div class="relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition duration-300 aspect-square">
                    <img src="{{ Storage::url($gallery->image_path) }}" 
                         alt="{{ $gallery->caption }}" 
                         class="w-full h-full object-cover hover:scale-110 transition duration-300"
                         loading="lazy">
                    @if($gallery->caption)
                    <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 text-white p-2 text-sm">
                        {{ $gallery->caption }}
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- RSVP Section -->
    @if($invitation->enable_rsvp)
    <section class="py-16 px-4">
        <div class="max-w-2xl mx-auto">
            <h2 class="font-script text-4xl md:text-5xl text-center mb-12">Konfirmasi Kehadiran</h2>
            
            @if($invitation->rsvp_deadline && now()->greaterThan($invitation->rsvp_deadline))
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-6 rounded-lg text-center">
                <p class="text-lg">Mohon maaf, batas waktu konfirmasi kehadiran telah berakhir.</p>
            </div>
            @else
                @if(session()->has('message'))
                <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-lg mb-6">
                    {{ session('message') }}
                </div>
                @endif

                <form wire:submit.prevent="submitRsvp" class="bg-white p-8 rounded-lg shadow-md">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Nama Lengkap *</label>
                        <input type="text" wire:model="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent" required>
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="email" wire:model="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                        @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">No. Telepon</label>
                        <input type="tel" wire:model="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                        @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Status Kehadiran *</label>
                        <select wire:model="attendance_status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent" required>
                            <option value="">Pilih Status</option>
                            <option value="attending">Hadir</option>
                            <option value="not_attending">Tidak Hadir</option>
                            <option value="maybe">Belum Pasti</option>
                        </select>
                        @error('attendance_status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Jumlah Tamu</label>
                        <input type="number" wire:model="number_of_guests" min="1" max="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                        @error('number_of_guests') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-2">Pesan & Ucapan</label>
                        <textarea wire:model="message" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"></textarea>
                        @error('message') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="w-full bg-rose-500 text-white py-3 rounded-lg hover:bg-rose-600 transition duration-300 font-medium">
                        Kirim Konfirmasi
                    </button>
                </form>

                @if($invitation->rsvp_deadline)
                <p class="text-center text-gray-600 mt-4">
                    Batas konfirmasi: {{ \Carbon\Carbon::parse($invitation->rsvp_deadline)->isoFormat('D MMMM YYYY, HH:mm') }} WIB
                </p>
                @endif
            @endif
        </div>
    </section>
    @endif

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 text-center">
        <p class="mb-2">Created with ❤️ by DewaFilament</p>
        <p class="text-gray-400 text-sm">© {{ date('Y') }} All rights reserved</p>
    </footer>
</div>
