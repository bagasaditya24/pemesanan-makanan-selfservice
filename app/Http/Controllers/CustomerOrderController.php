<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class CustomerOrderController extends Controller
{
    public function index()
    {
        // Ambil semua daftar meja untuk dropdown
        $tables = Table::orderBy('table_number', 'asc')->get();
        // Ambil semua kategori dan menu
        $categories = Category::with('menus')->get();

        return view('customer.menu', compact('tables', 'categories'));
    }

    public function processPayment(Request $request)
    {
        $cart = json_decode($request->cart_data, true);
        
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        $orderCode = 'ORD-' . strtoupper(Str::random(6));
        
        $order = Order::create([
            'order_code' => $orderCode,
            'table_id' => $request->table_id,
            'customer_name' => $request->customer_name,
            'total_amount' => $totalAmount,
            'payment_method' => $request->payment_method ?? 'cash',
            'payment_status' => 'unpaid',
            'order_status' => 'pending' 
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity']
            ]);
        }

        if ($request->payment_method === 'qris') {
            return redirect()->route('customer.qris', ['orderCode' => $order->order_code]);
        }

        return redirect('/order/track/' . $orderCode);
    }
    
    public function track($orderCode)
    {
        $order = Order::with(['items.menu', 'table'])->where('order_code', $orderCode)->firstOrFail();
        return view('customer.track', compact('order'));
    }

    public function showQris($orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        if ($order->payment_status == 'paid') {
            return redirect('/order/track/' . $orderCode);
        }
        return view('customer.qris', compact('order'));
    }

    public function simulateQrisSuccess($orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        $order->update(['payment_status' => 'paid']);
        return redirect('/order/track/' . $orderCode)->with('success', 'Pembayaran QRIS berhasil dikonfirmasi!');
    }

    public function receipt($orderCode)
    {
        $order = Order::with(['items.menu', 'table'])->where('order_code', $orderCode)->firstOrFail();
        if ($order->payment_status !== 'paid') {
            return redirect('/order/track/' . $orderCode);
        }
        return view('customer.receipt', compact('order'));
    }

    public function searchHistory(Request $request)
    {
        $request->validate([
            'table_id' => 'required'
        ]);

        // Cari pesanan di meja yang dipilih yang statusnya BELUM 'completed'
        $order = Order::where('table_id', $request->table_id)
                      ->where('order_status', '!=', 'completed')
                      ->latest() // Ambil yang paling baru dibuat
                      ->first();

        // Jika tidak ada pesanan aktif di meja tersebut
        if (!$order) {
            return back()->with('error_history', 'Meja ini kosong atau pesanan sudah selesai.');
        }

        // Jika ketemu, arahkan ke URL pelacakan yang benar (menghindari 404)
        return redirect('/order/track/' . $order->order_code);
    }
}