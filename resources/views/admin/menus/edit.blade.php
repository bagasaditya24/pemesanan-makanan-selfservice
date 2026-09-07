<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Admin Pesan.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen p-8 flex items-center justify-center">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <h1 class="text-xl font-extrabold text-slate-900 mb-1">Edit Menu Restoran</h1>
        <p class="text-xs text-slate-500 mb-6">Ubah informasi detail atau ganti foto menu.</p>

        <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Menu</label>
                <input type="text" name="name" value="{{ $menu->name }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-600 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori</label>
                <select name="category_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-600 transition">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $menu->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ $menu->price }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-600 transition">
            </div>

            <!-- Preview Foto Lama & Input Foto Baru -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Foto Menu</label>
                @if($menu->image)
                    <div class="mb-2 flex items-center gap-3 bg-slate-50 p-2 rounded-xl border border-slate-200">
                        <img src="{{ asset('storage/' . $menu->image) }}" class="w-12 h-12 object-cover rounded-lg">
                        <span class="text-xs text-slate-500">Foto saat ini (biarkan kosong jika tidak ingin mengubah)</span>
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-600 transition">{{ $menu->description }}</textarea>
            </div>

            <!-- Input Status Ketersediaan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Status Ketersediaan</label>
                <select name="is_available" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-600 transition">
                    <option value="1" {{ $menu->is_available ? 'selected' : '' }}>Tersedia (Ready)</option>
                    <option value="0" {{ !$menu->is_available ? 'selected' : '' }}>Habis (Kosong)</option>
                </select>
            </div>

            <div class="pt-4 flex gap-3">
                <a href="/admin/menus" class="w-1/2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-3 rounded-xl text-center text-sm transition">Batal</a>
                <button type="submit" class="w-1/2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl text-sm transition shadow-lg shadow-indigo-200">Perbarui Menu</button>
            </div>
        </form>
    </div>

</body>
</html>