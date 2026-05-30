<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    // Tambahkan baris 5
    use HasFactory;

    // Kolom yang boleh diisi melalui form
    protected $fillable = ['kategori_id', 'nama_barang', 'harga', 'stok'];

    public function kategori()
    {
        return $this->belongsTo(kategori::Class);
    }
}
