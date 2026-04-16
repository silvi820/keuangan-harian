<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk "mengunci" nama tabelnya
    protected $table = 'transaksi'; 

    // Dan pastikan ini juga ada agar bisa simpan data
    protected $fillable = ['tanggal', 'keterangan', 'jumlah', 'jenis'];
}