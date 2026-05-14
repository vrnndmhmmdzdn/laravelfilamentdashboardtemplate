<div
    id="floating-button-container"
    class="fixed z-50"
    style="right: max(1rem, env(safe-area-inset-right)); bottom: max(1rem, env(safe-area-inset-bottom));"
>
    <div class="relative">
        <button
            id="close-floating-btn"
            type="button"
            class="absolute -top-2 -right-2 flex h-5 w-5 items-center justify-center rounded-full border border-white/80 bg-white text-[11px] font-semibold text-slate-500 shadow-sm transition hover:text-slate-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:text-white"
            onclick="closeFloatingButton()"
            title="Sembunyikan tombol"
            aria-label="Sembunyikan tombol"
        >
            ×
        </button>

        <button
            type="button"
            onclick="window.open('https://dewakoding.com/tutorial/dewafilament-kumpulan-plugin-laravel-filament-siap-pakai', '_blank')"
            class="group inline-flex items-center gap-2 rounded-full bg-orange-500 px-4 py-3 text-sm font-semibold text-white shadow-lg ring-1 ring-orange-400/40 transition hover:bg-orange-600 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
            title="Download Source Code"
            aria-label="Download Source Code"
        >
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v12m0 0l4-4m-4 4l-4-4m-3 9h14" />
            </svg>
            <span class="leading-none">Download Source Code</span>
        </button>
    </div>
</div>

<button
    id="show-floating-btn"
    type="button"
    class="fixed z-50 hidden h-12 w-12 items-center justify-center rounded-full bg-orange-500 text-white shadow-lg ring-1 ring-orange-400/40 transition hover:bg-orange-600"
    style="right: max(1rem, env(safe-area-inset-right)); bottom: max(1rem, env(safe-area-inset-bottom));"
    onclick="showFloatingButton()"
    title="Tampilkan tombol"
    aria-label="Tampilkan tombol"
>
    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v10m0 0l4-4m-4 4l-4-4m-3 10h14" />
    </svg>
</button>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('floating-button-container');
        const showBtn = document.getElementById('show-floating-btn');

        container.classList.remove('hidden');
        showBtn.classList.add('hidden');
        showBtn.classList.remove('flex');
    });

    function closeFloatingButton() {
        const container = document.getElementById('floating-button-container');
        const showBtn = document.getElementById('show-floating-btn');

        container.classList.add('hidden');
        showBtn.classList.remove('hidden');
        showBtn.classList.add('flex');
    }

    function showFloatingButton() {
        const container = document.getElementById('floating-button-container');
        const showBtn = document.getElementById('show-floating-btn');

        container.classList.remove('hidden');
        showBtn.classList.add('hidden');
        showBtn.classList.remove('flex');
    }
</script>
