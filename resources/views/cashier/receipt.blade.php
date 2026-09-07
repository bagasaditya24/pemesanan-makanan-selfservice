<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Struk - {{ $order->order_code }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Mono', monospace; }
        /* Sembunyikan tombol aksi saat dicetak ke kertas */
        @media print {
            .no-print { display: none !important; }
            body { background-color: white; }
        }
    </style>
</head>
<body class="bg-slate-800 flex items-center justify-center min-h-screen p-4 text-sm text-slate-800" onload="window.print()">

    <div class="max-w-xs w-full">
        <!-- Area Kertas Struk -->
        <div class="bg-white p-6 shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-2 bg-[radial-gradient(circle,transparent_4px,#ffffff_4px)] bg-[length:12px_10px] -mt-2"></div>
            
            <div class="text-center mb-6 mt-2">
                <h1 class="text-xl font-bold">PESAN.IN</h1>
                <p class="text-xs">Jl. Restoran Enak No. 123</p>
                <p class="text-xs">Telp: 0812-3456-7890</p>
            </div>

            <div class="border-b-2 border-dashed border-slate-300 pb-3 mb-3 text-xs">
                <div class="flex justify-between">
                    <span>No. Order</span>
                    <span>{{ $order->order_code }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Tanggal</span>
                    <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Kasir</span>
                    <span>Admin/Staff</span>
                </div>
                <div class="flex justify-between">
                    <span>Meja</span>
                    <span class="font-bold text-sm">{{ $order->table->table_number }}</span>
                </div>
            </div>

            <div class="border-b-2 border-dashed border-slate-300 pb-3 mb-3">
                @foreach($order->items as $item)
                    <div class="mb-2 text-xs">
                        <div class="font-bold">{{ $item->menu->name }}</div>
                        <div class="flex justify-between">
                            <span>{{ $item->quantity }} x {{ number_format($item->price, 0, ',', '.') }}</span>
                            <span>{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-xs font-bold">
                <div class="flex justify-between text-sm">
                    <span>TOTAL TUNAI</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="text-center mt-8 text-xs">
                <p>--- LUNAS ---</p>
                <p class="mt-2 text-[10px] text-slate-500">Terima kasih atas kunjungannya!</p>
            </div>
        </div>

        <!-- Tombol Aksi (Tidak ikut tercetak) -->
        <div class="mt-6 flex flex-col gap-3 no-print">
            <button onclick="window.print()" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 rounded-xl transition shadow-lg flex justify-center items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Ulang
            </button>
            <a href="/cashier/dashboard" class="w-full bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 rounded-xl transition text-center shadow-lg">
                Kembali ke Dashboard Kasir
            </a>
        </div>
    </div>

</body>
</html>