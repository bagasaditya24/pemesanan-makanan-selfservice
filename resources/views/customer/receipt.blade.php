<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>E-Struk {{ $order->order_code }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f3f4f6; }
        .receipt-edge {
            background-image: radial-gradient(circle at 10px 0, transparent 10px, #ffffff 11px);
            background-size: 20px 20px;
            background-repeat: repeat-x;
            height: 20px;
        }
        @media print {
            body { background-color: #ffffff; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="py-10 px-5 flex items-center justify-center min-h-screen antialiased">

    <div class="w-full max-w-sm">
        
        <!-- Header Struk -->
        <div class="bg-gray-900 text-white rounded-t-[2rem] p-8 text-center relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-32 h-32 bg-amber-500 rounded-full mix-blend-screen filter blur-2xl opacity-40"></div>
            
            <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4 backdrop-blur-md border border-white/20">
                <svg class="w-7 h-7 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h1 class="text-xl font-black tracking-tight">Pembayaran Berhasil</h1>
            <p class="text-xs font-medium text-gray-400 mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>

        <!-- Body Struk -->
        <div class="bg-white p-8 relative shadow-[0_10px_40px_rgba(0,0,0,0.05)]">
            
            <!-- Stempel Lunas (Watermark) -->
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-[0.03] z-0">
                <h2 class="text-8xl font-black -rotate-12 uppercase text-gray-900">LUNAS</h2>
            </div>

            <div class="relative z-10">
                <div class="flex justify-between items-center mb-6 pb-6 border-b border-dashed border-gray-200">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nama</p>
                        <p class="font-bold text-gray-900">{{ $order->customer_name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Meja</p>
                        <p class="font-black text-amber-500 text-lg leading-none">{{ $order->table->table_number }}</p>
                    </div>
                </div>

                <div class="space-y-4 mb-6">
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-start">
                            <div class="flex gap-3">
                                <span class="font-black text-gray-900">{{ $item->quantity }}x</span>
                                <div>
                                    <p class="font-bold text-gray-700">{{ $item->menu->name }}</p>
                                </div>
                            </div>
                            <span class="font-bold text-gray-900 whitespace-nowrap ml-4">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-dashed border-gray-200 pt-6 space-y-3">
                    <div class="flex justify-between items-center">
                        <p class="text-sm font-bold text-gray-500">Metode Bayar</p>
                        <p class="text-sm font-black text-gray-900 uppercase bg-gray-100 px-3 py-1 rounded-md">{{ $order->payment_method }}</p>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="text-sm font-bold text-gray-500">Kode Transaksi</p>
                        <p class="text-sm font-bold text-gray-900 font-mono">{{ $order->order_code }}</p>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-2xl p-5 mt-6 border border-gray-100 flex justify-between items-center">
                    <p class="text-xs font-black text-gray-500 uppercase tracking-widest">Total Bayar</p>
                    <p class="text-2xl font-black text-amber-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <!-- Footer Bergerigi -->
        <div class="receipt-edge rotate-180 drop-shadow-[0_10px_10px_rgba(0,0,0,0.02)]"></div>

        <!-- Tombol Aksi (Disembunyikan saat dicetak) -->
        <div class="mt-8 flex gap-3 no-print">
            <button onclick="window.print()" class="flex-1 bg-white border border-gray-200 text-gray-700 font-bold py-3.5 rounded-2xl hover:bg-gray-50 active:scale-95 transition-all flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Simpan
            </button>
            <a href="/order/track/{{ $order->order_code }}" class="flex-1 bg-gray-900 text-white font-bold py-3.5 rounded-2xl hover:bg-black active:scale-95 transition-all shadow-[0_4px_20px_rgba(0,0,0,0.1)] flex items-center justify-center text-center">
                Tutup Struk
            </a>
        </div>
        
    </div>

</body>
</html>