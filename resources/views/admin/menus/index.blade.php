<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Admin Pesan.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #fcfcfd; 
        }
        .shadow-premium { box-shadow: 0 10px 40px -10px rgba(0,0,0,0.08); }
    </style>
</head>
<body class="text-gray-800 min-h-screen antialiased selection:bg-amber-200">

    <!-- Top Nav -->
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-xl border-b border-gray-100">
        <div class="px-6 py-4 max-w-6xl mx-auto flex justify-between items-center">
            <div class="flex flex-col">
                <span class="text-[10px] font-black text-indigo-500 uppercase tracking-widest mb-0.5">Admin Dashboard</span>
                <h1 class="text-xl font-black text-gray-900 tracking-tight flex items-center gap-1">
                    Pesan<span class="text-amber-500">.in</span>
                </h1>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-900">Halo, Admin</p>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sistem Pengelola</p>
                </div>
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-full flex items-center justify-center border-2 border-white shadow-md text-white font-bold">
                    A
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto pt-8 px-6 pb-20">
        
        <!-- Premium Banner -->
        <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-[2rem] p-8 mb-8 text-white shadow-premium relative overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="absolute -right-10 -top-10 w-64 h-64 bg-amber-500 rounded-full mix-blend-screen filter blur-3xl opacity-20 pointer-events-none"></div>
            
            <div class="relative z-10">
                <h2 class="text-3xl font-black mb-2 tracking-tight">Kelola Menu Restoran 🍔</h2>
                <p class="text-sm text-gray-400 font-medium max-w-md">Tambah, ubah, atau hapus daftar makanan dan minuman yang akan tampil di halaman pelanggan.</p>
            </div>
            
            <div class="relative z-10 shrink-0">
                <a href="/admin/menus/create" class="inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-400 text-white font-black px-6 py-3.5 rounded-2xl transition-all active:scale-95 shadow-[0_4px_20px_rgba(245,158,11,0.3)]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Menu Baru
                </a>
            </div>
        </div>

        <!-- Tabel Menu bergaya Card -->
        <div class="bg-white rounded-[2rem] shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-gray-100/50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                            <th class="px-6 py-5 rounded-tl-[2rem]">Menu & Kategori</th>
                            <th class="px-6 py-5">Harga</th>
                            <th class="px-6 py-5">Status</th>
                            <th class="px-6 py-5 text-right rounded-tr-[2rem]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($menus as $menu)
                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <!-- Thumbnail Gambar -->
                                        <div class="w-14 h-14 rounded-xl overflow-hidden bg-gray-100 shrink-0 border border-gray-200/50 shadow-inner">
                                            @if($menu->image)
                                                <img src="{{ asset('storage/' . $menu->image) }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-black text-gray-900 text-base mb-0.5">{{ $menu->name }}</p>
                                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $menu->category->name ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-black text-amber-600 text-base">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    @if($menu->is_available)
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-600 border border-emerald-100 px-3 py-1.5 rounded-lg text-[11px] font-black uppercase tracking-widest">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 bg-gray-50 text-gray-500 border border-gray-200 px-3 py-1.5 rounded-lg text-[11px] font-black uppercase tracking-widest">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Habis
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <!-- Logika Hover Dihapus Disini -->
                                    <div class="flex justify-end items-center gap-2">
                                        <!-- Tombol Edit -->
                                        <a href="/admin/menus/{{ $menu->id }}/edit" class="w-9 h-9 flex items-center justify-center text-gray-500 hover:text-indigo-600 bg-gray-50 hover:bg-indigo-50 font-bold rounded-xl border border-gray-200 hover:border-indigo-100 transition-all active:scale-95" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>
                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-9 h-9 flex items-center justify-center text-gray-500 hover:text-rose-600 bg-gray-50 hover:bg-rose-50 font-bold rounded-xl border border-gray-200 hover:border-rose-100 transition-all active:scale-95" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <p class="text-base font-bold text-gray-900 mb-1">Menu Kosong</p>
                                        <p class="text-sm text-gray-400 font-medium">Belum ada menu yang terdaftar di sistem.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>