<x-filament-panels::page>
    {{-- Product Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $product)
            <div
                class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border border-gray-200 dark:border-gray-700">
                {{-- Product Image --}}
                <div class="aspect-video overflow-hidden">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover">
                </div>

                {{-- Product Info --}}
                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">
                        {{ $product['name'] }}
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">
                        {{ $product['description'] }}
                    </p>

                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xl font-bold text-primary-600 dark:text-primary-400">
                            Rp {{ number_format($product['price'], 0, ',', '.') }}
                        </span>
                    </div>

                    <button wire:click="buyProduct('{{ $product['id'] }}')" wire:loading.attr="disabled"
                        class="w-full px-4 py-2 bg-primary-600 hover:bg-primary-700 disabled:opacity-50 text-white font-medium rounded-lg">
                        <span wire:loading.remove wire:target="buyProduct('{{ $product['id'] }}')">Beli Sekarang</span>
                        <span wire:loading wire:target="buyProduct('{{ $product['id'] }}')">Memproses...</span>
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Payment Info Demo --}}
    <div
        class="mt-8 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-xl p-6">
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-emerald-900 dark:text-emerald-100 mb-3">
                    Informasi Demo Xendit
                </h3>
                <div class="space-y-3 text-sm text-emerald-800 dark:text-emerald-200">
                    <p>
                        <strong>Page ini menggunakan Sandbox Xendit Payment Gateway.</strong><br>
                        Setelah klik "Beli Sekarang", Anda akan diarahkan ke halaman invoice Xendit untuk menyelesaikan
                        pembayaran.
                    </p>
                    <div class="mt-3 p-3 bg-emerald-100 dark:bg-emerald-900/40 rounded-lg">
                        <p class="font-semibold mb-2">Test Payment Methods:</p>
                        <ul class="list-disc list-inside space-y-1 text-xs">
                            <li>Virtual Account: Gunakan nomor VA yang digenerate</li>
                            <li>E-Wallet: OVO, Dana, LinkAja, ShopeePay</li>
                            <li>Credit Card: 4000000000000002 (Success)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment Popup Modal --}}
    <div x-data="{ showModal: false, invoiceUrl: '' }"
        @open-xendit-modal.window="showModal = true; invoiceUrl = $event.detail.url">
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true" style="display: none;">

            {{-- Backdrop --}}
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showModal = false"></div>

            {{-- Modal Content --}}
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    class="relative transform overflow-hidden rounded-lg bg-white dark:bg-gray-800 shadow-xl transition-all w-full max-w-4xl max-h-[90vh]">
                    {{-- Close Button --}}
                    <button @click="showModal = false"
                        class="absolute top-4 right-4 z-10 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>

                    {{-- Iframe --}}
                    <div class="h-[80vh]">
                        <iframe :src="invoiceUrl" class="w-full h-full border-0" frameborder="0">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @script
    <script>
        window.currentOrderId = null;

        $wire.on('openXenditInvoice', (data) => {
            const { invoiceUrl, externalId } = data[0];
            window.currentOrderId = externalId;

            // Option 1: Open in new tab (simpler)
            const paymentWindow = window.open(invoiceUrl, '_blank');

            // Option 2: Open in modal (uncomment to use)
            // window.dispatchEvent(new CustomEvent('open-xendit-modal', {
            //     detail: { url: invoiceUrl }
            // }));

            // Check status periodically
            const statusInterval = setInterval(() => {
                if (window.currentOrderId) {
                    $wire.checkTransactionStatus(window.currentOrderId).then(() => {
                        console.log('Status check completed');
                    }).catch((error) => {
                        console.error('Status check error:', error);
                    });
                } else {
                    clearInterval(statusInterval);
                }
            }, 10000); // Check every 10 seconds

            // Clear interval after 5 minutes
            setTimeout(() => {
                clearInterval(statusInterval);
            }, 300000);
        });
    </script>
    @endscript
</x-filament-panels::page>