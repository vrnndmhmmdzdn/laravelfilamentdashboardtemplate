<x-filament-panels::page>
    {{-- Custom Toast Notifications --}}
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

    <div class="space-y-6">
        {{-- Main Content --}}
        @if($currentStep == 1)
            {{-- Step 1: Product Selection --}}
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                {{-- Product Selection Area --}}
                <div class="lg:col-span-3 space-y-6">
                    {{-- Search and Filter --}}
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            {{-- Search Product --}}
                            <div>
                                <label for="searchProduct" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Cari Produk
                                </label>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        id="searchProduct"
                                        wire:model.live.debounce.300ms="searchProduct"
                                        placeholder="Ketik nama produk..."
                                        class="w-full px-4 py-3 pr-10 text-lg border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                                    />
                                    @if($searchProduct)
                                        <button
                                            wire:click="$set('searchProduct', '')"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors duration-150"
                                            type="button"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                            
                            {{-- Category Filter --}}
                            <div>
                                <label for="categorySelect" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Kategori
                                </label>
                                <select 
                                    id="categorySelect"
                                    wire:model.live="selectedCategory"
                                    class="w-full px-4 py-3 text-lg border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                                >
                                    <option value="">Semua Kategori</option>
                                    @foreach($this->categories as $category)
                                        <option value="{{ $category }}">{{ $category }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Product Grid --}}
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white">Pilih Produk</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 max-h-96 overflow-y-auto" wire:key="product-grid">
                            @forelse($this->availableSkus as $sku)
                                <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-shadow duration-150" wire:key="sku-{{ $sku->id }}">
                                    <div class="space-y-2">
                                        <h4 class="font-medium text-gray-900 dark:text-white text-sm">{{ $sku->product->name }}</h4>
                                        @if($sku->variant_info)
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $sku->variant_info }}</p>
                                        @endif
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm font-semibold text-primary-600 dark:text-primary-400">
                                                Rp {{ number_format($sku->price, 0, ',', '.') }}
                                            </span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                Stok: {{ $sku->stock }}
                                            </span>
                                        </div>
                                        <button
                                            wire:click="addToCart({{ $sku->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="addToCart({{ $sku->id }})"
                                            class="w-full px-3 py-2 bg-primary-600 text-white text-sm rounded-md hover:bg-primary-700 transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed {{ $sku->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                            {{ $sku->stock <= 0 ? 'disabled' : '' }}
                                        >
                                            <span wire:loading.remove wire:target="addToCart({{ $sku->id }})">
                                                {{ $sku->stock <= 0 ? 'Stok Habis' : 'Tambah ke Keranjang' }}
                                            </span>
                                            <span wire:loading wire:target="addToCart({{ $sku->id }})" class="flex items-center justify-center">
                                                <svg class="animate-spin h-4 w-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                Menambah...
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-8 text-gray-500 dark:text-gray-400">
                                    Tidak ada produk yang tersedia
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Compact Shopping Cart --}}
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 sticky top-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Keranjang</h3>
                            @if(!empty($cartItems))
                                <button
                                    wire:click="clearCart"
                                    class="text-xs text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300"
                                >
                                    Kosongkan
                                </button>
                            @endif
                        </div>
                        
                        <div class="space-y-2 max-h-64 overflow-y-auto mb-4" wire:key="cart-items">
                            @forelse($cartItems as $index => $item)
                                <div class="flex items-center justify-between p-2 border border-gray-200 dark:border-gray-600 rounded text-xs" wire:key="cart-item-{{ $index }}">
                                    <div class="flex-1 min-w-0 pr-2">
                                        <p class="font-medium text-gray-900 dark:text-white truncate text-xs">
                                            {{ $item['product_name'] }}
                                        </p>
                                        @if($item['variant_info'])
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $item['variant_info'] }}</p>
                                        @endif
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <button
                                            wire:click="updateCartQuantity({{ $index }}, {{ $item['quantity'] - 1 }})"
                                            class="w-5 h-5 flex items-center justify-center bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded text-xs hover:bg-gray-300 dark:hover:bg-gray-500"
                                        >
                                            -
                                        </button>
                                        <span class="text-xs font-medium text-gray-900 dark:text-white w-6 text-center">
                                            {{ $item['quantity'] }}
                                        </span>
                                        <button
                                            wire:click="updateCartQuantity({{ $index }}, {{ $item['quantity'] + 1 }})"
                                            class="w-5 h-5 flex items-center justify-center bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded text-xs hover:bg-gray-300 dark:hover:bg-gray-500"
                                        >
                                            +
                                        </button>
                                        <button
                                            wire:click="removeFromCart({{ $index }})"
                                            class="w-5 h-5 flex items-center justify-center bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-400 rounded text-xs hover:bg-red-200 dark:hover:bg-red-800"
                                        >
                                            ×
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6 text-gray-500 dark:text-gray-400">
                                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                    <p class="text-xs">Keranjang kosong</p>
                                </div>
                            @endforelse
                        </div>
                        
                        @if(!empty($cartItems))
                            <div class="border-t border-gray-200 dark:border-gray-600 pt-3">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-sm font-semibold text-gray-900 dark:text-white">Total:</span>
                                    <span class="text-lg font-bold text-primary-600 dark:text-primary-400">
                                        Rp {{ number_format($totalAmount, 0, ',', '.') }}
                                    </span>
                                </div>
                                <button
                                    wire:click="proceedToPayment"
                                    wire:loading.attr="disabled"
                                    wire:target="proceedToPayment"
                                    class="w-full px-3 py-2 bg-primary-600 text-white text-sm rounded-lg hover:bg-primary-700 transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <span wire:loading.remove wire:target="proceedToPayment">
                                        Checkout ({{ $this->cartCount }})
                                    </span>
                                    <span wire:loading wire:target="proceedToPayment" class="flex items-center justify-center">
                                        <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Memproses...
                                    </span>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Step 2: Payment & Confirmation --}}
        @if($currentStep == 2)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Payment Form --}}
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white">Informasi Pembayaran</h3>
                    
                    <div class="space-y-4">
                        {{-- Customer Name --}}
                        <div>
                            <label for="customerName" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Nama Customer (Opsional)
                            </label>
                            <input 
                                type="text" 
                                id="customerName"
                                wire:model="customerName"
                                placeholder="Masukkan nama customer..."
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                            />
                        </div>
                        
                        {{-- Payment Method --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Metode Pembayaran
                            </label>
                            <div class="space-y-2">
                                @foreach($this->paymentMethods as $method => $label)
                                    <label class="flex items-center">
                                        <input 
                                            type="radio" 
                                            wire:model="paymentMethod" 
                                            value="{{ $method }}"
                                            class="text-primary-600 focus:ring-primary-500 border-gray-300 dark:border-gray-600"
                                        />
                                        <span class="ml-2 text-sm text-gray-900 dark:text-white">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('paymentMethod')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mt-6 flex space-x-3">
                        <button
                            wire:click="backToProducts"
                            class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200"
                        >
                            Kembali
                        </button>
                        <button
                            wire:click="processTransaction"
                            wire:loading.attr="disabled"
                            wire:target="processTransaction"
                            class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span wire:loading.remove wire:target="processTransaction">
                                Proses Transaksi
                            </span>
                            <span wire:loading wire:target="processTransaction" class="flex items-center justify-center">
                                <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Memproses...
                            </span>
                        </button>
                    </div>
                </div>
                
                {{-- Order Summary --}}
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white">Ringkasan Pesanan</h3>
                    
                    <div class="space-y-3 max-h-64 overflow-y-auto">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $item['product_name'] }}</p>
                                    @if($item['variant_info'])
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $item['variant_info'] }}</p>
                                    @endif
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-600">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-900 dark:text-white">Total Pembayaran:</span>
                            <span class="text-xl font-bold text-green-600 dark:text-green-400">
                                Rp {{ number_format($totalAmount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($showConfirmation && $transactionData)
            <div class="fixed inset-0 bg-gray-100 bg-opacity-75 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 max-w-md w-full mx-4">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Transaksi Berhasil!</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            Kode Transaksi: <span class="font-semibold">{{ $transactionData->transaction_code }}</span>
                        </p>
                        <p class="text-lg font-semibold text-green-600 dark:text-green-400 mb-4">
                            Total: Rp {{ number_format($transactionData->total, 0, ',', '.') }}
                        </p>
                        
                        <div class="mb-6">
                            <label for="whatsapp_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Nomor WhatsApp (Opsional)
                            </label>
                            <input 
                                type="text" 
                                id="whatsapp_number"
                                wire:model="whatsappNumber"
                                placeholder="Contoh: 628123456789"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-white text-sm"
                            >
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Masukan format 628123456789
                            </p>
                        </div>
                        
                        <div class="flex space-x-3">
                            <button
                                wire:click="sendWhatsAppReceipt"
                                wire:loading.attr="disabled"
                                wire:target="sendWhatsAppReceipt"
                                class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-150 disabled:opacity-50"
                            >
                                <span wire:loading.remove wire:target="sendWhatsAppReceipt" class="flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.787"/>
                                    </svg>
                                    Kirim via WhatsApp
                                </span>
                                <span wire:loading wire:target="sendWhatsAppReceipt" class="flex items-center justify-center">
                                    <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Menyiapkan...
                                </span>
                            </button>
                            <button
                                wire:click="newTransaction"
                                wire:loading.attr="disabled"
                                wire:target="newTransaction"
                                class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-150 disabled:opacity-50"
                            >
                                <span wire:loading.remove wire:target="newTransaction">Transaksi Baru</span>
                                <span wire:loading wire:target="newTransaction">Memproses...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div wire:loading.delay.longer wire:target="processTransaction,printReceipt" class="fixed inset-0 bg-black bg-opacity-25 flex items-center justify-center z-40 transition-opacity duration-300">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-xl transform transition-transform duration-300 scale-100">
            <div class="flex items-center space-x-3">
                <svg class="animate-spin h-5 w-5 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-gray-900 dark:text-white">Memproses...</span>
            </div>
        </div>
    </div>

    <div wire:loading.delay wire:target="addToCart,updateCartQuantity,removeFromCart" class="fixed top-4 right-4 z-50">
        <div class="bg-primary-600 text-white px-3 py-2 rounded-lg shadow-lg flex items-center space-x-2 transform transition-all duration-300">
            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-sm">Loading...</span>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('show-notification', (data) => {
                showToast(data[0].type, data[0].title, data[0].message);
            });
        });

        function showToast(type, title, message) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            const bgColor = {
                'success': 'bg-green-500',
                'error': 'bg-red-500',
                'warning': 'bg-yellow-500',
                'info': 'bg-blue-500'
            }[type] || 'bg-gray-500';
            
            toast.className = `${bgColor} text-white px-4 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full opacity-0`;
            toast.innerHTML = `
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-sm">${title}</div>
                        <div class="text-xs opacity-90">${message}</div>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-3 text-white hover:text-gray-200">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            `;
            
            container.appendChild(toast);
            
            setTimeout(() => {
                toast.classList.remove('translate-x-full', 'opacity-0');
            }, 10);
            
            setTimeout(() => {
                toast.classList.add('translate-x-full', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        document.addEventListener('livewire:init', () => {
            Livewire.hook('morph.updated', ({ el, component }) => {
                const firstError = el.querySelector('.text-red-600, .text-red-400');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });

            // Handler untuk membuka WhatsApp
            Livewire.on('open-whatsapp', (data) => {
                console.log('Data received from Livewire:', data);
                console.log('Data type:', typeof data);
                console.log('Data structure:', JSON.stringify(data));
                let url = '';
                
                if (Array.isArray(data) && data.length > 0) {
                    console.log('Data is array, first element:', data[0]);
                    if (data[0] && data[0].url) {
                        url = data[0].url;
                    } else if (typeof data[0] === 'string') {
                        url = data[0];
                    }
                } else if (typeof data === 'string') {
                    url = data;
                } else if (data && data.url) {
                    url = data.url;
                }
                
                console.log('Extracted URL:', url);
                
                if (url && typeof url === 'string' && url.length > 0) {
                    // Validasi URL WhatsApp
                    if (url.startsWith('https://wa.me/')) {
                        console.log('Opening WhatsApp with URL:', url);
                        
                        try {
                            const newWindow = window.open(url, '_blank');
                            if (!newWindow || newWindow.closed || typeof newWindow.closed == 'undefined') {
                                window.location.href = url;
                            }
                        } catch (e) {
                            console.error('Error opening WhatsApp:', e);
                            window.location.href = url;
                        }
                    } else {
                        alert('URL WhatsApp tidak valid. Silakan coba lagi.');
                    }
                } else {
                    
                    const fallbackUrl = 'https://wa.me/?text=Test%20dari%20POS%20System';
                    window.open(fallbackUrl, '_blank');
                }
            });
        });
    </script>
    @endpush
</x-filament-panels::page>