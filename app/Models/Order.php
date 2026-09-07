<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Mengganti guarded dengan fillable yang sudah ditambahkan customer_name
    protected $fillable = [
        'order_code', 
        'table_id', 
        'customer_name', 
        'total_amount', 
        'payment_method', 
        'payment_status', 
        'order_status'
    ];
    
    // Relasi ke tabel order_items (Satu pesanan bisa punya banyak makanan)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relasi ke tabel tables (Pesanan ini milik meja nomor berapa)
    public function table()
    {
        return $this->belongsTo(Table::class);
    }
}