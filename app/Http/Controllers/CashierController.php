<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function index()
    {
        // Menampilkan SEMUA pesanan baru (pending), baik yang Cash (unpaid) maupun QRIS (paid)
        $orders = Order::with('table')->where('order_status', 'pending')->get();
        return view('cashier.dashboard', compact('orders'));
    }

    public function confirmPayment($id)
    {
        $order = Order::findOrFail($id);
        
        // Ubah status pembayaran jadi lunas (berguna untuk Cash)
        // dan ubah status pesanan jadi processing (meneruskan notifikasi ke dapur)
        $order->update([
            'payment_status' => 'paid',
            'order_status' => 'processing' 
        ]);

        // Jika Cash, buka halaman cetak struk. Jika QRIS, cukup refresh halaman.
        if ($order->payment_method === 'cash') {
            return redirect()->route('cashier.receipt', $order->order_code);
        }
        
        return back()->with('success', 'Pesanan QRIS atas nama ' . $order->customer_name . ' berhasil diteruskan ke dapur!');
    }

    public function receipt($orderCode)
    {
        $order = Order::with(['items.menu', 'table'])->where('order_code', $orderCode)->firstOrFail();
        return view('cashier.receipt', compact('order'));
    }
}