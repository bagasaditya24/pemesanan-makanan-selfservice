<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi untuk mengambil nama makanan/minuman dari tabel menus
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}