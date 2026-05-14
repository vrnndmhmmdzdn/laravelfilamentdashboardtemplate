<x-filament-panels::page>
    @include('booking-futsal::components.styles')

    <div>
        <x-filament::section>
            <div class="space-y-8">
                <!-- Calendar Navigation -->
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-6 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Kalender Booking Lapangan Futsal</h2>
                    <div class="flex flex-wrap items-center gap-2 md:gap-3 w-full md:w-auto">
                        <button id="prev-month" class="calendar-nav-button w-full md:w-auto">
                            ← Back
                        </button>
                        <select id="month-selector" class="calendar-selector w-full md:w-40">
                            <option value="0">Januari</option>
                            <option value="1">Februari</option>
                            <option value="2">Maret</option>
                            <option value="3">April</option>
                            <option value="4">Mei</option>
                            <option value="5">Juni</option>
                            <option value="6">Juli</option>
                            <option value="7">Agustus</option>
                            <option value="8">September</option>
                            <option value="9">Oktober</option>
                            <option value="10">November</option>
                            <option value="11">Desember</option>
                        </select>
                        <select id="year-selector" class="calendar-selector w-full md:w-28">
                            <!-- Years will be populated by JavaScript -->
                        </select>
                        <button id="next-month" class="calendar-nav-button w-full md:w-auto">
                            Next →
                        </button>
                    </div>
                </div>
                <!-- Calendar Container -->
                <div id="booking-calendar" class="calendar-container"></div>

                <!-- Selected Date Details -->
                <div id="selected-date-details" class="hidden detail-section">
                    <x-filament::section>
                        <x-slot name="heading">
                            <span id="selected-date-title">Booking Details</span>
                        </x-slot>
                        
                        <div id="selected-date-content" class="space-y-4">
                            <!-- Content will be populated by JavaScript -->
                        </div>
                    </x-filament::section>
                </div>
            </div>
        </x-filament::section>

        @push('scripts')
        <!-- FullCalendar JavaScript -->
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const calendarEl = document.getElementById('booking-calendar');
                const selectedDetailsEl = document.getElementById('selected-date-details');
                const selectedTitleEl = document.getElementById('selected-date-title');
                const selectedContentEl = document.getElementById('selected-date-content');
                const monthSelector = document.getElementById('month-selector');
                const yearSelector = document.getElementById('year-selector');
                const prevMonthBtn = document.getElementById('prev-month');
                const nextMonthBtn = document.getElementById('next-month');

                // Ambil data bookings dari Livewire
                const bookingsData = @js($this->bookings);

                // Populate year selector
                const currentYear = new Date().getFullYear();
                for (let year = currentYear - 5; year <= currentYear + 5; year++) {
                    const option = document.createElement('option');
                    option.value = year;
                    option.textContent = year;
                    if (year === currentYear) option.selected = true;
                    yearSelector.appendChild(option);
                }

                // Set current month in selector
                monthSelector.value = new Date().getMonth();

                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    locale: 'id', // Indonesian locale
                    headerToolbar: {
                        left: '',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    buttonText: {
                        today: 'Hari Ini',
                        month: 'Bulan',
                        week: 'Minggu',
                        day: 'Hari'
                    },
                    dayHeaderFormat: { weekday: 'long' },
                    height: 'auto',
                    selectable: true,
                    selectMirror: true,
                    dayMaxEvents: true,
                    
                    // Custom styling
                    themeSystem: 'standard',
                    
                    // Load events langsung dari data Livewire
                    events: bookingsData,

                    // Handle date selection
                    select: function(info) {
                        showDateDetails(info.startStr);
                    },

                    // Handle event click
                    eventClick: function(info) {
                        showEventDetails(info.event);
                    },

                    // Handle date click
                    dateClick: function(info) {
                        showDateDetails(info.dateStr);
                    }
                });

                calendar.render();

                // Event listeners untuk navigasi bulan
                monthSelector.addEventListener('change', function() {
                    const selectedMonth = parseInt(this.value);
                    const selectedYear = parseInt(yearSelector.value);
                    calendar.gotoDate(new Date(selectedYear, selectedMonth, 1));
                });

                yearSelector.addEventListener('change', function() {
                    const selectedMonth = parseInt(monthSelector.value);
                    const selectedYear = parseInt(this.value);
                    calendar.gotoDate(new Date(selectedYear, selectedMonth, 1));
                });

                prevMonthBtn.addEventListener('click', function() {
                    calendar.prev();
                    updateSelectors();
                });

                nextMonthBtn.addEventListener('click', function() {
                    calendar.next();
                    updateSelectors();
                });

                // Function to update selectors when calendar changes
                function updateSelectors() {
                    const currentDate = calendar.getDate();
                    monthSelector.value = currentDate.getMonth();
                    yearSelector.value = currentDate.getFullYear();
                }

                // Update selectors when calendar view changes
                calendar.on('datesSet', function() {
                    updateSelectors();
                });

                // Listen untuk event booking created dari Livewire
                window.addEventListener('booking-created', () => {
                    // Reload halaman untuk refresh data
                    window.location.reload();
                });

                // Function to show date details
                function showDateDetails(dateStr) {
                    const date = new Date(dateStr);
                    const formattedDate = date.toLocaleDateString('id-ID', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });

                    selectedTitleEl.textContent = `Booking untuk ${formattedDate}`;
                    
                    // Get events for the selected date - perbaiki filter untuk menampilkan semua booking
                    let events = bookingsData.filter(event => {
                        const eventDate = new Date(event.start).toISOString().split('T')[0];
                        return eventDate === dateStr;
                    });

                    // Sort events by start time (earliest first)
                    events.sort((a, b) => {
                        return new Date(a.start) - new Date(b.start);
                    });

                    if (events.length > 0) {
                        selectedContentEl.innerHTML = events.map(event => `
                            <div class="detail-card">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900 dark:text-white">${event.title}</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">${event.extendedProps?.time_range || 'Waktu tidak tersedia'}</p>
                                    </div>
                                    <div class="text-sm font-medium text-blue-600 dark:text-blue-400 bg-blue-100 dark:bg-blue-900/30 px-3 py-1 rounded-full">
                                        ${event.extendedProps?.duration || 0} jam
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4 mt-3 pt-3 border-t border-gray-200 dark:border-gray-600">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Lapangan:</span>
                                        <span class="text-sm text-gray-900 dark:text-white font-semibold">${event.extendedProps?.futsal_court || 'Tidak tersedia'}</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                        </svg>
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Total:</span>
                                        <span class="text-sm text-green-700 dark:text-green-400 font-bold">Rp ${event.extendedProps?.total_price ? new Intl.NumberFormat('id-ID').format(event.extendedProps.total_price) : '0'}</span>
                                    </div>
                                </div>
                            </div>
                        `).join('');
                    } else {
                        selectedContentEl.innerHTML = `
                            <div class="text-center py-12">
                                <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Tidak ada booking</h3>
                            </div>
                        `;
                    }

                    selectedDetailsEl.classList.remove('hidden');
                }

                // Function to show event details
                function showEventDetails(event) {
                    const eventDate = event.start.toLocaleDateString('id-ID', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });

                    selectedTitleEl.textContent = `Detail Booking - ${eventDate}`;
                    selectedContentEl.innerHTML = `
                        <div class="detail-card-orange">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h4 class="text-lg font-bold text-orange-900 dark:text-orange-100 mb-3">${event.title}</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                        <div class="flex items-center space-x-2">
                                           
                                            <span class="font-medium text-gray-700 dark:text-gray-300">Waktu:</span>
                                            <span class="text-gray-900 dark:text-white">${event.extendedProps?.time_range || 'Tidak tersedia'}</span>
                                        </div>
                                       
                                        <div class="flex items-center space-x-2">
                                           
                                            <span class="font-medium text-gray-700 dark:text-gray-300">Tanggal:</span>
                                            <span class="text-gray-900 dark:text-white">${eventDate}</span>
                                        </div>

                                        <div class="flex items-center space-x-2">
                                           
                                            <span class="font-medium text-gray-700 dark:text-gray-300">Lapangan:</span>
                                            <span class="text-gray-900 dark:text-white font-semibold">${event.extendedProps?.futsal_court || 'Tidak tersedia'}</span>
                                        </div>

                                        <div class="flex items-center space-x-2">
                                           
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Total:</span>
                                            <span class="text-sm text-green-700 dark:text-green-400 font-bold">Rp ${event.extendedProps?.total_price ? new Intl.NumberFormat('id-ID').format(event.extendedProps.total_price) : '0'}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    selectedDetailsEl.classList.remove('hidden');
                }

                // Custom CSS for better integration with Filament
                const style = document.createElement('style');
                style.textContent = `
                    /* FullCalendar Styling */
                    .fc-theme-standard .fc-scrollgrid {
                        border: 1px solid #e5e7eb;
                        border-radius: 0.75rem;
                        overflow: hidden;
                    }
                    .dark .fc-theme-standard .fc-scrollgrid {
                        border-color: #374151;
                    }
                    .fc-theme-standard td, .fc-theme-standard th {
                        border-color: #e5e7eb;
                    }
                    .dark .fc-theme-standard td, .dark .fc-theme-standard th {
                        border-color: #374151;
                    }
                    .fc-col-header-cell {
                        background-color: #f9fafb;
                        font-weight: 600;
                        color: #374151;
                        padding: 12px 8px;
                    }
                    .dark .fc-col-header-cell {
                        background-color: #1f2937;
                        color: #d1d5db;
                    }
                    .fc-daygrid-day {
                        min-height: 80px;
                        background-color: #ffffff;
                    }
                    .dark .fc-daygrid-day {
                        background-color: #111827;
                    }
                    .fc-daygrid-day-number {
                        font-weight: 500;
                        color: #374151;
                        padding: 8px;
                    }
                    .dark .fc-daygrid-day-number {
                        color: #d1d5db;
                    }
                    /* View buttons (Bulan/Minggu/Hari) to orange */
                    .fc-button-primary {
                        background-color: #f97316 !important; /* orange-500 */
                        border-color: #f97316 !important;
                        color: #ffffff !important;
                        font-weight: 500;
                        border-radius: 0.5rem;
                        padding: 8px 16px;
                    }
                    .fc-button-primary:hover,
                    .fc-button-primary.fc-button-active {
                        background-color: #ea580c !important; /* orange-600 */
                        border-color: #ea580c !important;
                        transform: translateY(-1px);
                        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                    }
                    .fc-today-button {
                        background-color: #6b7280 !important;
                        border-color: #6b7280 !important;
                        color: #ffffff !important;
                    }
                    .fc-today-button:hover {
                        background-color: #4b5563 !important;
                        border-color: #4b5563 !important;
                    }
                    .fc-daygrid-day.fc-day-today {
                        background-color: #fff7ed !important; /* orange-50 */
                    }
                    .dark .fc-daygrid-day.fc-day-today {
                        background-color: #7c2d12 !important; /* orange-900-ish background */
                    }
                    .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
                        background-color: #f97316;
                        color: white;
                        border-radius: 50%;
                        width: 32px;
                        height: 32px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 4px;
                    }
                    .fc-event {
                        cursor: pointer;
                        border-radius: 6px;
                        border: none;
                        font-weight: 500;
                        font-size: 12px;
                        padding: 2px 6px;
                        margin: 1px;
                        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
                    }
                    .fc-event:hover {
                        opacity: 0.9;
                        transform: translateY(-1px);
                        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                    }
                    .fc-event-title {
                        font-weight: 600;
                    }
                    .fc-toolbar-title {
                        font-size: 1.5rem !important;
                        font-weight: 700 !important;
                        color: #1f2937;
                    }
                    .dark .fc-toolbar-title {
                        color: #f9fafb;
                    }
                    .fc-header-toolbar {
                        margin-bottom: 1rem !important;
                    }

                    /* Orange detail card */
                    .detail-card-orange {
                        background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
                        border: 1px solid #fed7aa;
                        border-left-width: 4px;
                        border-left-color: #f97316;
                        border-radius: 0.75rem;
                        padding: 1rem;
                    }
                    
                    /* Responsive adjustments */
                    @media (max-width: 768px) {
                        .fc-toolbar-title {
                            font-size: 1.25rem !important;
                        }
                        .fc-daygrid-day {
                            min-height: 60px;
                        }
                        .calendar-nav-button,
                        .calendar-selector {
                            width: 100%;
                        }
                        .calendar-nav-button {
                            padding: 8px 12px;
                            font-size: 12px;
                        }
                    }
                `;
                document.head.appendChild(style);
            });
        </script>
        @endpush
    </div>
</x-filament-panels::page>