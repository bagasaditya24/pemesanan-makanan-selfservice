<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class KitchenOrderController extends Controller
{
    public function index()
    {
        // Ambil pesanan yang sudah di-acc kasir (processing) sampai yang siap diantar (ready)
        $orders = Order::with(['items.menu', 'table'])
            ->whereIn('order_status', ['processing', 'cooking', 'ready'])
            ->oldest()
            ->get();
            
        return view('kitchen.dashboard', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        // Menggunakan metode save() biasa agar terhindar dari error Mass-Assignment
        $order->order_status = $request->status;
        $order->save();

        return back()->with('success', 'Status makanan Meja ' . $order->table->table_number . ' berhasil diperbarui!');
    }
}