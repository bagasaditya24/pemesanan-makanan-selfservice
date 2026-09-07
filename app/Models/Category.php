<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Tambahkan relasi ini: Satu kategori memiliki banyak menu (One-to-Many)
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}