<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KDS Premium - Pesan.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <meta http-equiv="refresh" content="10">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #0b0f19; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    </style>
</head>
<body class="text-slate-200 min-h-screen relative selection:bg-indigo-500/30">
    
    <!-- Ambient Background Glow -->
    <div class="fixed top-0 inset-x-0 h-[600px] bg-gradient-to-b from-indigo-900/20 via-[#0b0f19] to-[#0b0f19] pointer-events-none -z-10 blur-3xl"></div>

    <header class="bg-[#0b0f19]/80 backdrop-blur-2xl border-b border-white/5 px-8 py-5 flex justify-between items-center sticky top-0 z-40 shadow-2xl shadow-black">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-[0_0_20px_rgba(99,102,241,0.3)] text-2xl">
                👨‍🍳
            </div>
            <div>
                <h1 class="text-2xl font-black text-white tracking-tight">Pesan<span class="text-indigo-400">.in</span> KDS</h1>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mt-0.5">Kitchen Display System</p>
            </div>
        </div>
        <div class="flex items-center gap-3 bg-white/5 border border-white/10 px-5 py-2.5 rounded-full shadow-inner">
            <span class="flex h-2.5 w-2.5 relative">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.8)]"></span>
            </span>
            <span class="text-xs font-black text-slate-300 tracking-wider">SINKRONISASI AKTIF</span>
        </div>
    </header>

    <main class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-8 max-w-[1800px] mx-auto">
        @forelse($orders as $order)
            <div class="bg-[#111827]/90 backdrop-blur-xl border border-white/5 rounded-[2rem] overflow-hidden flex flex-col h-full shadow-2xl transition-all duration-300 hover:-translate-y-1 group">
                
                <!-- Status Glow Line -->
                <div class="h-1.5 w-full 
                    {{ $order->order_status === 'processing' ? 'bg-gradient-to-r from-amber-400 to-orange-500 shadow-[0_0_15px_rgba(245,158,11,0.5)]' : 
                      ($order->order_status === 'cooking' ? 'bg-gradient-to-r from-cyan-400 to-blue-500 shadow-[0_0_15px_rgba(6,182,212,0.5)]' : 
                      'bg-gradient-to-r from-emerald-400 to-green-500 shadow-[0_0_15px_rgba(16,185,129,0.5)]') }}">
                </div>
                
                <div class="p-7 border-b border-white/5 flex justify-between items-start bg-gradient-to-b from-white/[0.03] to-transparent">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <h2 class="text-4xl font-black text-white tracking-tighter">Meja {{ $order->table->table_number }}</h2>
                        </div>
                        <p class="text-sm font-bold text-slate-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            {{ $order->customer_name }}
                        </p>
                    </div>
                    
                    <!-- Status Badge -->
                    <div class="flex flex-col items-end gap-2">
                        <span class="text-[10px] font-black px-3 py-1.5 rounded-lg uppercase tracking-widest border
                            {{ $order->order_status === 'processing' ? 'bg-amber-500/10 text-amber-400 border-amber-500/20' : '' }}
                            {{ $order->order_status === 'cooking' ? 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20' : '' }}
                            {{ $order->order_status === 'ready' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : '' }}">
                            {{ $order->order_status === 'processing' ? 'Baru Masuk' : ($order->order_status === 'cooking' ? 'Sedang Dimasak' : 'Siap Diantar') }}
                        </span>
                        <span class="text-xs font-bold text-slate-500 font-mono">{{ $order->order_code }}</span>
                    </div>
                </div>

                <div class="flex-1 p-7 overflow-y-auto custom-scrollbar">
                    <ul class="space-y-4">
                        @foreach($order->items as $item)
                        <li class="flex items-start gap-4 p-3 rounded-2xl transition-colors hover:bg-white/5">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center font-black text-lg shrink-0 shadow-inner
                                {{ $order->order_status === 'processing' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 
                                  ($order->order_status === 'cooking' ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20' : 
                                  'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20') }}">
                                {{ $item->quantity }}<span class="text-xs ml-0.5 opacity-60">x</span>
                            </div>
                            <div class="pt-1.5">
                                <span class="font-bold text-slate-200 text-lg leading-snug">{{ $item->menu->name }}</span>
                                @if($item->notes)
                                    <p class="text-xs font-semibold text-slate-500 mt-1 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        {{ $item->notes }}
                                    </p>
                                @endif
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="p-6 bg-black/20 border-t border-white/5 mt-auto">
                    <form action="{{ route('kitchen.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        @if($order->order_status === 'processing')
                            <input type="hidden" name="status" value="cooking">
                            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-amber-950 font-black py-4 rounded-xl text-lg transition-all active:scale-95 shadow-[0_0_20px_rgba(245,158,11,0.2)] hover:shadow-[0_0_30px_rgba(245,158,11,0.4)] flex justify-center items-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path></svg>
                                Masak Sekarang
                            </button>
                        @elseif($order->order_status === 'cooking')
                            <input type="hidden" name="status" value="ready">
                            <button type="submit" class="w-full bg-cyan-500 hover:bg-cyan-400 text-cyan-950 font-black py-4 rounded-xl text-lg transition-all active:scale-95 shadow-[0_0_20px_rgba(6,182,212,0.2)] hover:shadow-[0_0_30px_rgba(6,182,212,0.4)] flex justify-center items-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                Siap Diantar
                            </button>
                        @elseif($order->order_status === 'ready')
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-400 text-emerald-950 font-black py-4 rounded-xl text-lg transition-all active:scale-95 shadow-[0_0_20px_rgba(16,185,129,0.2)] hover:shadow-[0_0_30px_rgba(16,185,129,0.4)] flex justify-center items-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                Selesaikan Pesanan
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full py-32 flex flex-col items-center justify-center text-center">
                <div class="relative w-32 h-32 flex items-center justify-center mb-8">
                    <div class="absolute inset-0 bg-indigo-500/10 rounded-full animate-ping"></div>
                    <div class="w-24 h-24 bg-[#111827] border border-white/5 rounded-full flex items-center justify-center shadow-[0_0_30px_rgba(0,0,0,0.5)] z-10">
                        <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                </div>
                <h3 class="text-3xl font-black text-white tracking-tight mb-3">Dapur Kosong</h3>
                <p class="text-slate-400 font-medium text-lg max-w-sm">Sistem sedang memantau pesanan baru secara real-time.</p>
            </div>
        @endforelse
    </main>
</body>
</html>