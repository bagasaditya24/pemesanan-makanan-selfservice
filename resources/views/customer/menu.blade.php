<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Pesan.in - Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #fcfcfd; 
            -webkit-tap-highlight-color: transparent;
        }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }
        .shadow-premium { box-shadow: 0 10px 40px -10px rgba(0,0,0,0.08); }
        .shadow-float { box-shadow: 0 20px 40px -10px rgba(245, 158, 11, 0.4); }
    </style>
</head>
<body class="text-gray-800 pb-32 antialiased selection:bg-amber-200" x-data="cartSystem()">
    
    <!-- Top Nav -->
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-xl border-b border-gray-100">
        <div class="px-5 py-3.5 max-w-5xl mx-auto flex justify-between items-center">
            <div class="flex flex-col">
                <span class="text-[9px] font-black text-amber-500 uppercase tracking-widest mb-0.5">Makan di Tempat</span>
                <h1 class="text-xl font-black text-gray-900 tracking-tight flex items-center gap-1">
                    Pesan<span class="text-amber-500">.in</span>
                    <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                </h1>
            </div>
            
            <!-- Grup Tombol Kanan (Riwayat & Avatar) -->
            <div class="flex items-center gap-2.5">
                
                <!-- Tombol Riwayat Pesanan -->
                <button @click="showHistoryModal = true" type="button" class="flex items-center gap-1.5 bg-white border border-gray-200 px-3 py-1.5 rounded-full shadow-sm hover:border-amber-200 hover:bg-amber-50 transition-all active:scale-95 group cursor-pointer">
                    <div class="w-5 h-5 bg-amber-100 rounded-full flex items-center justify-center group-hover:bg-amber-200 transition-colors">
                        <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <span class="text-[11px] font-black text-gray-700 group-hover:text-amber-700 transition-colors">Riwayat</span>
                </button>

                <!-- Avatar Default -->
                <div class="w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center border border-gray-200 shadow-inner">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto pt-6 px-5">
        
        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-2xl p-6 mb-8 text-white shadow-premium relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-48 h-48 bg-amber-500 rounded-full mix-blend-screen filter blur-3xl opacity-30"></div>
            <h2 class="text-xl md:text-2xl font-black mb-1.5 relative z-10">Mau makan apa hari ini? 🤤</h2>
            <p class="text-sm text-gray-300 font-medium relative z-10">Pilih menu favoritmu, biar kami yang siapkan.</p>
        </div>

        @foreach($categories as $category)
            <div class="mb-10">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">{{ $category->name }}</h2>
                    <span class="text-xs font-bold text-gray-400 bg-gray-100 px-3 py-1 rounded-full">{{ $category->menus->count() }} Menu</span>
                </div>
                
                <!-- Layout 2 Kolom -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($category->menus as $menu)
                        <!-- Kartu Menu -->
                        <div class="bg-white p-3.5 rounded-[1.5rem] shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-gray-100/50 flex flex-row gap-4 items-center group transition-all duration-300 hover:shadow-premium hover:border-amber-100">
                            
                            <!-- KIRI: Gambar -->
                            <div class="relative w-24 h-24 sm:w-28 sm:h-28 shrink-0">
                                <div class="w-full h-full rounded-[1.2rem] overflow-hidden bg-gray-50 shadow-inner">
                                    @if($menu->image)
                                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 {{ !$menu->is_available ? 'grayscale opacity-50' : '' }}">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                @if(!$menu->is_available)
                                    <div class="absolute inset-0 bg-white/50 backdrop-blur-[2px] rounded-[1.2rem] flex items-center justify-center">
                                        <span class="bg-gray-900 text-white text-[9px] font-black px-2.5 py-1 rounded-md uppercase tracking-widest">Habis</span>
                                    </div>
                                @endif
                            </div>

                            <!-- TENGAH: Info Nama & Harga -->
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-black text-gray-900 truncate mb-1 {{ !$menu->is_available ? 'text-gray-400' : '' }}">{{ $menu->name }}</h3>
                                <p class="text-xs text-gray-500 line-clamp-2 font-medium leading-relaxed mb-2.5">{{ $menu->description }}</p>
                                <p class="text-base font-black text-amber-600 {{ !$menu->is_available ? 'opacity-50 grayscale' : '' }}">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </p>
                            </div>

                            <!-- KANAN: Tombol Tambah/Cekout -->
                            <div class="shrink-0 flex items-center justify-end w-24 sm:w-28" x-data="{ id: {{ $menu->id }}, name: '{{ addslashes($menu->name) }}', price: {{ $menu->price }} }">
                                @if($menu->is_available)
                                    <template x-if="getItemQuantity(id) === 0">
                                        <button @click="addToCart(id, name, price)" class="h-10 w-full rounded-full bg-white text-amber-600 font-bold text-[13px] border-2 border-amber-100 shadow-[0_4px_15px_rgba(0,0,0,0.04)] flex items-center justify-center hover:bg-amber-50 hover:border-amber-200 transition-all active:scale-95">
                                            Tambah
                                        </button>
                                    </template>

                                    <template x-if="getItemQuantity(id) > 0">
                                        <div class="flex items-center justify-between w-full bg-amber-500 rounded-full h-10 p-1 shadow-[0_4px_15px_rgba(245,158,11,0.3)]">
                                            <button @click="decreaseQuantity(id)" class="w-8 h-8 flex items-center justify-center rounded-full bg-amber-400 text-white font-black active:scale-90 transition-transform">-</button>
                                            <span class="text-sm font-black text-white" x-text="getItemQuantity(id)"></span>
                                            <button @click="addToCart(id, name, price)" class="w-8 h-8 flex items-center justify-center rounded-full bg-white text-amber-500 font-black active:scale-90 transition-transform">+</button>
                                        </div>
                                    </template>
                                @else
                                    <button disabled class="h-10 w-full rounded-full bg-gray-100 text-gray-400 font-bold text-[13px] border-2 border-gray-200 cursor-not-allowed">Habis</button>
                                @endif
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </main>

    <!-- Floating Cart -->
    <div x-show="cart.length > 0" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-16"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-16"
         x-cloak class="fixed bottom-6 left-0 right-0 z-40 px-5 flex justify-center pointer-events-none">
        
        <div class="w-full max-w-3xl bg-gray-900 text-white rounded-full p-2.5 pl-6 shadow-float border border-gray-800 flex justify-between items-center cursor-pointer pointer-events-auto hover:bg-black transition-colors" @click="showCheckoutModal = true">
            <div class="flex flex-col py-1">
                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-0.5"><span x-text="totalItems"></span> Item Terpilih</span>
                <span class="text-xl font-black text-white tracking-wide" x-text="formatRupiah(totalAmount)"></span>
            </div>
            <button class="bg-amber-500 hover:bg-amber-400 text-white h-12 px-6 rounded-full font-black text-sm flex items-center gap-2 active:scale-95 transition-all">
                Lanjut Bayar
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>
    </div>

    <!-- Modal Checkout -->
    <div x-show="showCheckoutModal" x-cloak class="fixed inset-0 z-[60] flex items-end sm:items-center justify-center sm:p-5">
        <div x-show="showCheckoutModal" x-transition.opacity class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="showCheckoutModal = false"></div>
        <div x-show="showCheckoutModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-full"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-full"
             class="bg-white w-full max-w-md rounded-t-[2rem] sm:rounded-[2rem] p-6 sm:p-7 shadow-2xl relative z-10 flex flex-col max-h-[90vh]">
            
            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden"></div>
            
            <div class="mb-6">
                <h3 class="text-2xl font-black text-gray-900 mb-1">Detail Pemesanan</h3>
                <p class="text-xs font-medium text-gray-500">Isi data di bawah untuk memproses pesananmu.</p>
            </div>
            
            <form action="/order/process" method="POST" class="overflow-y-auto hide-scrollbar pb-2">
                @csrf
                <input type="hidden" name="cart_data" :value="JSON.stringify(cart)">
                
                <div class="space-y-4 mb-8">
                    <div class="bg-gray-50 rounded-2xl p-3.5 border border-gray-100 focus-within:border-amber-400 focus-within:ring-4 focus-within:ring-amber-50 transition-all">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Nama Pemesan</label>
                        <input type="text" name="customer_name" required class="w-full bg-transparent text-gray-900 font-bold text-base focus:outline-none placeholder:text-gray-300" placeholder="Cth: Bagas">
                    </div>
                    
                    <div class="bg-gray-50 rounded-2xl p-3.5 border border-gray-100 focus-within:border-amber-400 focus-within:ring-4 focus-within:ring-amber-50 transition-all relative">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Duduk di Meja Berapa?</label>
                        <select name="table_id" required class="w-full bg-transparent text-gray-900 font-bold text-base focus:outline-none appearance-none cursor-pointer">
                            <option value="" disabled selected>Pilih Nomor Meja...</option>
                            @foreach($tables as $table)
                                <option value="{{ $table->id }}">Meja {{ $table->table_number }}</option>
                            @endforeach
                        </select>
                        <div class="absolute right-4 top-1/2 mt-0.5 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 rounded-2xl p-3.5 border border-gray-100 focus-within:border-amber-400 focus-within:ring-4 focus-within:ring-amber-50 transition-all relative">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Metode Pembayaran</label>
                        <select name="payment_method" required class="w-full bg-transparent text-gray-900 font-bold text-base focus:outline-none appearance-none cursor-pointer">
                            <option value="cash">Tunai (Bayar ke Kasir)</option>
                            <option value="qris">QRIS (Dompet Digital / M-Banking)</option>
                        </select>
                        <div class="absolute right-4 top-1/2 mt-0.5 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="button" @click="showCheckoutModal = false" class="w-16 bg-white border border-gray-200 text-gray-600 font-bold rounded-2xl flex items-center justify-center hover:bg-gray-50 active:scale-95 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                    <button type="submit" class="flex-1 bg-gray-900 hover:bg-black text-white font-black py-3.5 rounded-2xl transition-all active:scale-95 shadow-premium flex items-center justify-center gap-2 text-base">
                        Pesan Sekarang
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Riwayat / Lacak Pesanan (Menggunakan Pilihan Meja) -->
    <div x-show="showHistoryModal" x-cloak class="fixed inset-0 z-[60] flex items-end sm:items-center justify-center sm:p-5">
        <div x-show="showHistoryModal" x-transition.opacity class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="showHistoryModal = false"></div>
        <div x-show="showHistoryModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-full"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-full"
             class="bg-white w-full max-w-md rounded-t-[2rem] sm:rounded-[2.5rem] p-6 sm:p-8 shadow-2xl relative z-10 flex flex-col">
            
            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden"></div>
            
            <div class="mb-6">
                <h3 class="text-2xl font-black text-gray-900 mb-1">Cek Pesananku</h3>
                <p class="text-xs font-medium text-gray-500">Pilih nomor mejamu untuk melihat status pesanan aktif.</p>
            </div>
            
            <!-- Menggunakan POST ke /order/search-history agar terhindar dari Error 404 -->
            <form action="/order/search-history" method="POST" class="pb-2">
                @csrf
                <div class="bg-gray-50 rounded-2xl p-3.5 border border-gray-100 focus-within:border-amber-400 focus-within:ring-4 focus-within:ring-amber-50 transition-all relative mb-8">
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Duduk di Meja Berapa?</label>
                    <select name="table_id" required class="w-full bg-transparent text-gray-900 font-bold text-base focus:outline-none appearance-none cursor-pointer">
                        <option value="" disabled selected>Pilih Nomor Meja...</option>
                        @foreach($tables as $table)
                            <option value="{{ $table->id }}">Meja {{ $table->table_number }}</option>
                        @endforeach
                    </select>
                    <div class="absolute right-4 top-1/2 mt-0.5 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="button" @click="showHistoryModal = false" class="w-16 bg-white border border-gray-200 text-gray-600 font-bold rounded-2xl flex items-center justify-center hover:bg-gray-50 active:scale-95 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                    <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-black py-3.5 rounded-2xl transition-all active:scale-95 shadow-premium flex items-center justify-center gap-2 text-base">
                        Lacak Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('cartSystem', () => ({
                cart: [],
                showCheckoutModal: false,
                showHistoryModal: false, // State untuk membuka modal riwayat pesanan
                addToCart(id, name, price) {
                    let item = this.cart.find(i => i.id === id);
                    if (item) {
                        item.quantity++;
                    } else {
                        this.cart.push({ id, name, price, quantity: 1 });
                    }
                },
                getItemQuantity(id) {
                    let item = this.cart.find(i => i.id === id);
                    return item ? item.quantity : 0;
                },
                decreaseQuantity(id) {
                    let item = this.cart.find(i => i.id === id);
                    if (item) {
                        item.quantity--;
                        if (item.quantity === 0) {
                            this.cart = this.cart.filter(i => i.id !== id);
                        }
                    }
                },
                get totalAmount() {
                    return this.cart.reduce((total, item) => total + (item.price * item.quantity), 0);
                },
                get totalItems() {
                    return this.cart.reduce((total, item) => total + item.quantity, 0);
                },
                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
                }
            }))
        })
    </script>
</body>
</html>