<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Dashboard - Pesan.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <meta http-equiv="refresh" content="5">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #fcfcfd; 
        }
        .shadow-premium { box-shadow: 0 10px 40px -10px rgba(0,0,0,0.08); }
    </style>
</head>
<body class="text-gray-800 antialiased min-h-screen selection:bg-amber-200">

    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-xl border-b border-gray-100">
        <div class="px-6 py-4 max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex flex-col">
                <span class="text-[10px] font-black text-amber-500 uppercase tracking-widest mb-0.5">Point of Sales</span>
                <h1 class="text-xl font-black text-gray-900 tracking-tight flex items-center gap-1">
                    pesan<span class="text-amber-500">.in</span>
                </h1>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-2.5 bg-gray-50 border border-gray-200 px-4 py-2 rounded-full shadow-inner">
                    <span class="flex h-2.5 w-2.5 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
                    </span>
                    <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Auto-Refresh Aktif</span>
                </div>
                
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-600 rounded-full flex items-center justify-center border-2 border-white shadow-md text-white font-bold">
                    K
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto pt-8 px-6 pb-20">
        
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-[1.5rem] shadow-[0_4px_20px_rgba(16,185,129,0.1)] flex items-center gap-3 animate-pulse">
                <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Banner Diperkecil -->
        <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-[2rem] p-6 mb-8 text-white shadow-premium relative overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="absolute -right-10 -top-10 w-48 h-48 bg-amber-500 rounded-full mix-blend-screen filter blur-3xl opacity-20 pointer-events-none"></div>
            
            <div class="relative z-10">
                <h2 class="text-2xl font-black mb-1.5 tracking-tight">Antrean Pembayaran 💸</h2>
                <p class="text-sm text-gray-400 font-medium max-w-md">Daftar pesanan yang menunggu konfirmasi kasir sebelum diteruskan ke dapur.</p>
            </div>
            
            <div class="relative z-10 shrink-0">
                <div class="inline-flex items-center justify-center gap-3 bg-white/10 backdrop-blur-md border border-white/10 px-5 py-3 rounded-2xl">
                    <span class="text-2xl font-black text-amber-400">{{ $orders->count() }}</span>
                    <span class="text-[10px] font-bold text-gray-300 uppercase tracking-widest text-left leading-tight">Antrean<br>Aktif</span>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($orders as $order)
                <div class="bg-white rounded-[2rem] shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-premium border border-gray-100/50 overflow-hidden flex flex-col relative group transition-all duration-300 hover:-translate-y-1">
                    
                    <div class="absolute top-0 inset-x-0 h-1.5 {{ $order->payment_method === 'qris' ? 'bg-gradient-to-r from-emerald-400 to-emerald-500' : 'bg-gradient-to-r from-amber-400 to-amber-500' }}"></div>
                    
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex justify-between items-start mb-5 pt-2">
                            <span class="{{ $order->payment_method === 'qris' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-amber-50 text-amber-600 border-amber-100' }} font-black px-3 py-1.5 rounded-lg text-[9px] uppercase tracking-widest border flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full {{ $order->payment_method === 'qris' ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                                {{ $order->payment_method === 'qris' ? 'Digital QRIS' : 'Belum Lunas' }}
                            </span>
                            <span class="text-[10px] font-black text-gray-400 font-mono bg-gray-50 border border-gray-100 px-2 py-1 rounded-md">
                                {{ $order->order_code }}
                            </span>
                        </div>
                        
                        <div class="mb-5">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">{{ $order->customer_name }}</p>
                            <h3 class="text-4xl font-black text-gray-900 tracking-tighter">Meja {{ $order->table->table_number }}</h3>
                        </div>
                        
                        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100 mb-2 mt-auto group-hover:border-gray-200 transition-colors">
                            <div class="flex justify-between items-end mb-1">
                                <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest">Total Tagihan</p>
                                <p class="text-[10px] font-bold text-gray-400 uppercase">{{ $order->payment_method }}</p>
                            </div>
                            <p class="text-2xl font-black {{ $order->payment_method === 'qris' ? 'text-emerald-600' : 'text-amber-600' }}">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 mt-auto">
                        @if($order->payment_method === 'cash')
                            <form action="{{ route('cashier.confirmPayment', $order->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-black py-4 rounded-2xl transition-all duration-300 shadow-premium active:scale-95 flex items-center justify-center gap-2 text-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    Terima & Cetak Struk
                                </button>
                            </form>
                        @else
                            <form action="{{ route('cashier.confirmPayment', $order->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-400 text-white font-black py-4 rounded-2xl transition-all duration-300 shadow-[0_4px_15px_rgba(16,185,129,0.3)] active:scale-95 flex items-center justify-center gap-2 text-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                    Teruskan (QRIS)
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-[2.5rem] border border-gray-100 p-16 flex flex-col items-center justify-center text-center shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
                    <div class="relative w-24 h-24 flex items-center justify-center mb-6">
                        <div class="absolute inset-0 bg-emerald-500/10 rounded-full animate-ping"></div>
                        <div class="w-20 h-20 bg-emerald-50 border border-emerald-100 rounded-full flex items-center justify-center relative z-10">
                            <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2 tracking-tight">Semua Tagihan Lunas</h3>
                    <p class="text-sm text-gray-400 font-medium max-w-sm mx-auto">Saat ini tidak ada pelanggan yang mengantre. Sistem memantau pesanan baru secara otomatis.</p>
                </div>
            @endforelse
        </div>
    </main>
</body>
</html>