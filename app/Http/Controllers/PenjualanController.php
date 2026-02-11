<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\Barang;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with(['pelanggan', 'barang'])
            ->simplePaginate(5);

        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $barangs = Barang::all();

        return view('penjualan.create', compact('pelanggans', 'barangs'));
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'no_pelanggan' => 'required',
            'kode_barang'  => 'required'
        ]);

        Penjualan::create([
            'no_pelanggan'       => $request->no_pelanggan,
            'kode_barang'        => $request->kode_barang,
            'tanggal_penjualan'  => now()
        ]);

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Penjualan berhasil disimpan');
    }
}
