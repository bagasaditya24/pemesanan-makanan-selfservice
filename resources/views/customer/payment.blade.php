<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Pembayaran - Pesan.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen p-4 flex items-center justify-center" x-data="{ selectedMethod: 'cash' }">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100 p-6">
        <h1 class="text-xl font-extrabold text-slate-900 mb-2">Pilih Metode Pembayaran</h1>
        <p class="text-xs text-slate-500 mb-6">Pilih salah satu metode pembayaran di bawah untuk memproses pesananmu ke dapur.</p>

        <form action="/order/process-payment" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="table_id" value="{{ $tableId }}">
            <input type="hidden" name="cart_data" value="{{ $cartData }}">

            <!-- Opsi Bayar di Kasir -->
            <label class="flex items-center gap-4 p-4 border rounded-2xl cursor-pointer transition"
                   :class="selectedMethod === 'cash' ? 'border-indigo-600 bg-indigo-50/30' : 'border-slate-200'">
                <input type="radio" name="payment_method" value="cash" x-model="selectedMethod" class="w-4 h-4 text-indigo-600">
                <div>
                    <p class="font-bold text-slate-800">💵 Bayar di Kasir</p>
                    <p class="text-xs text-slate-500">Bayar tunai langsung ke kasir setelah selesai makan.</p>
                </div>
            </label>

            <!-- Opsi QRIS -->
            <label class="flex items-center gap-4 p-4 border rounded-2xl cursor-pointer transition"
                   :class="selectedMethod === 'qris' ? 'border-indigo-600 bg-indigo-50/30' : 'border-slate-200'">
                <input type="radio" name="payment_method" value="qris" x-model="selectedMethod" class="w-4 h-4 text-indigo-600">
                <div>
                    <p class="font-bold text-slate-800">📱 QRIS (Simulasi)</p>
                    <p class="text-xs text-slate-500">Scan QR Code via Mobile Banking / E-Wallet.</p>
                </div>
            </label>

            <!-- Kotak Simulasi Gambar QRIS (Hanya muncul jika QRIS dipilih) -->
            <div x-show="selectedMethod === 'qris'" x-transition class="p-4 bg-white border border-indigo-100 rounded-2xl text-center space-y-3 shadow-sm">
                <p class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Scan QRIS di Bawah Ini</p>
                <div class="w-48 h-48 mx-auto bg-slate-100 rounded-xl flex items-center justify-center p-2 border border-slate-200">
                    <!-- Placeholder Gambar QR Code Statis -->
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=SIMULASI-QRIS-PESANIN" alt="QRIS Code" class="rounded-lg">
                </div>
                <p class="text-[10px] text-slate-400">Scan menggunakan GoPay, OVO, Dana, BCA, atau Mobile Banking lainnya.</p>
            </div>

            <button type="submit" class="w-full mt-6 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl transition shadow-lg shadow-indigo-200">
                Konfirmasi & Pesan Sekarang
            </button>
        </form>
    </div>
</body>
</html>