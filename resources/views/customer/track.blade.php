<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Lacak Pesanan - Pesan.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <meta http-equiv="refresh" content="5">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #fcfcfd; 
        }
        .bg-mesh { 
            background-image: radial-gradient(at 8% 10%, rgba(245, 158, 11, 0.1) 0px, transparent 50%), 
                              radial-gradient(at 89% 21%, rgba(99, 102, 241, 0.1) 0px, transparent 50%); 
        }
    </style>
</head>
<body class="bg-mesh min-h-screen pt-8 pb-20 px-5 flex items-center justify-center selection:bg-amber-200">
    
    <div class="w-full max-w-md relative">
        <div class="bg-white/80 backdrop-blur-xl p-8 sm:p-10 rounded-[2.5rem] shadow-[0_20px_40px_-15px_rgba(0,0,0,0.05)] border border-gray-100 relative z-10">
            
            <div class="text-center mb-10">
                <div class="inline-block bg-gray-900 text-white text-[10px] font-black uppercase tracking-widest px-4 py-1.5 rounded-full mb-6 shadow-md">
                    Live Tracking
                </div>
                <h1 class="text-4xl font-black text-gray-900 tracking-tighter mb-1">{{ $order->customer_name }}</h1>
                <p class="text-base font-bold text-gray-500 uppercase tracking-widest">Meja <span class="text-amber-500">{{ $order->table->table_number }}</span></p>
            </div>

            <!-- Dynamic Status Area -->
            <div class="relative py-12 mb-10 text-center flex flex-col items-center justify-center">
                
                @if($order->order_status === 'pending')
                    <div class="relative w-28 h-28 flex items-center justify-center mb-6">
                        <div class="absolute inset-0 bg-gray-200 rounded-full animate-ping opacity-20"></div>
                        <div class="absolute inset-2 bg-gray-100 rounded-full shadow-inner"></div>
                        <svg class="w-10 h-10 text-gray-400 relative z-10 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </div>
                    <h2 class="text-2xl font-black text-gray-800 tracking-tight">Menunggu Kasir</h2>
                    <p class="text-sm font-medium text-gray-500 mt-2">Mohon selesaikan pembayaran agar pesanan diteruskan.</p>
                    
                @elseif($order->order_status === 'processing')
                    <div class="relative w-28 h-28 flex items-center justify-center mb-6">
                        <div class="absolute inset-0 bg-amber-200 rounded-full animate-ping opacity-30"></div>
                        <div class="absolute inset-2 bg-gradient-to-br from-amber-100 to-amber-200 rounded-full shadow-inner"></div>
                        <svg class="w-10 h-10 text-amber-500 relative z-10 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-black text-amber-600 tracking-tight">Antrean Dapur</h2>
                    <p class="text-sm font-medium text-gray-500 mt-2">Pesananmu sudah masuk antrean untuk dimasak.</p>
                    
                @elseif($order->order_status === 'cooking')
                    <div class="relative w-28 h-28 flex items-center justify-center mb-6">
                        <div class="absolute inset-0 bg-cyan-200 rounded-full animate-pulse opacity-40"></div>
                        <div class="absolute inset-2 bg-gradient-to-br from-cyan-100 to-cyan-200 rounded-full shadow-[0_0_30px_rgba(6,182,212,0.3)]"></div>
                        <span class="text-5xl relative z-10 animate-pulse">🔥</span>
                    </div>
                    <h2 class="text-2xl font-black text-cyan-600 tracking-tight">Sedang Dimasak</h2>
                    <p class="text-sm font-medium text-gray-500 mt-2">Koki kami sedang meracik pesanan spesialmu.</p>
                    
                @elseif($order->order_status === 'ready')
                    <div class="relative w-28 h-28 flex items-center justify-center mb-6">
                        <div class="absolute inset-0 bg-emerald-200 rounded-full animate-ping opacity-30"></div>
                        <div class="absolute inset-2 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-full shadow-[0_0_30px_rgba(16,185,129,0.3)]"></div>
                        <svg class="w-10 h-10 text-emerald-500 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-black text-emerald-600 tracking-tight">Siap Diantar!</h2>
                    <p class="text-sm font-medium text-gray-500 mt-2">Tunggu sebentar, pesanan sedang menuju mejamu.</p>
                    
                @elseif($order->order_status === 'completed')
                    <div class="relative w-28 h-28 flex items-center justify-center mb-6">
                        <div class="absolute inset-2 bg-gradient-to-br from-gray-800 to-gray-900 rounded-full shadow-[0_0_30px_rgba(0,0,0,0.2)]"></div>
                        <svg class="w-12 h-12 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h2 class="text-2xl font-black text-gray-900 tracking-tight">Pesanan Selesai</h2>
                    <p class="text-sm font-medium text-gray-500 mt-2">Terima kasih. Selamat menikmati hidanganmu!</p>
                @endif
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="/order/menu" class="flex-1 flex items-center justify-center w-full bg-white hover:bg-gray-50 text-gray-700 font-bold py-4 rounded-2xl transition-all shadow-[0_5px_15px_rgba(0,0,0,0.05)] border border-gray-100">
                    Kembali ke Menu
                </a>
                
                <!-- Tombol E-Struk Hanya muncul jika QRIS -->
                @if($order->payment_method === 'qris')
                    <a href="{{ route('customer.receipt', $order->order_code) }}" class="flex-1 flex items-center justify-center gap-2 w-full bg-amber-500 hover:bg-amber-600 text-white font-black py-4 rounded-2xl transition-all shadow-[0_5px_20px_rgba(245,158,11,0.3)]">
                        Lihat E-Struk
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </a>
                @endif
            </div>
        </div>
    </div>

</body>
</html>