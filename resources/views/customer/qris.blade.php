<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRIS - Pesan.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-sm w-full bg-white rounded-3xl shadow-xl border border-slate-200 p-8 text-center">
        <h1 class="text-xl font-extrabold text-slate-900 mb-1">Pembayaran QRIS</h1>
        <p class="text-sm text-slate-500 mb-6 font-mono">Order: {{ $order->order_code }}</p>

        <!-- Kotak QR Code Dummy -->
        <div class="bg-indigo-50 p-6 rounded-2xl inline-block mb-6 border-2 border-dashed border-indigo-200">
            <!-- Pakai gambar placeholder QR Code -->
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=SIMULASI-QRIS-{{ $order->order_code }}" alt="QRIS" class="w-48 h-48 rounded-xl mix-blend-multiply">
        </div>

        <div class="mb-8">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Total Pembayaran</p>
            <p class="text-3xl font-black text-indigo-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
        </div>

        <!-- Tombol Simulasi (Hanya untuk keperluan development/portofolio) -->
        <form action="{{ route('customer.qris.success', $order->order_code) }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3.5 rounded-xl transition shadow-lg shadow-emerald-200 flex justify-center items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Simulasikan Pembayaran Berhasil
            </button>
        </form>
        
        <p class="text-[10px] text-slate-400 mt-4 leading-relaxed">
            *Tombol ini hanya muncul di mode pengembangan untuk mensimulasikan callback/webhook dari Payment Gateway.
        </p>
    </div>

</body>
</html>