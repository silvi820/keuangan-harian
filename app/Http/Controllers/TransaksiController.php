<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi; // Ini penting untuk panggil datanya

class TransaksiController extends Controller
{
    // Ini fungsi index yang tadi dibilang "Undefined"
    public function index()
    {
        $data = Transaksi::all();
        
        // Logika sederhana untuk hitung saldo
        $saldo = Transaksi::where('jenis', 'masuk')->sum('jumlah') - 
                 Transaksi::where('jenis', 'keluar')->sum('jumlah');

        return view('index', compact('data', 'saldo'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        // Menyimpan data dari form ke tabel transaksi
        Transaksi::create([
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah,
            'jenis' => $request->jenis,
        ]);

        return redirect('/transaksi');
    }
}