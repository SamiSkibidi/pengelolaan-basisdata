<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\penjualanmodel;
use App\Models\detailmodel;
use App\Models\produkmodel;
use App\Models\pelangganmodel;
use Illuminate\Support\Facades\DB;

class penjualan extends Controller
{

    public function index() {
        $pelanggan = pelangganmodel::all();
        $produk = produkmodel::all();
        $penjualan = penjualanmodel::with(['pelanggan', 'produk'])->get();
        return view('penjualan', compact('pelanggan', 'produk', 'penjualan'));
    }

    public function proses_data_penjualan(Request $request) {
        try {
            $validated = $request->validate([
                'pelanggan_id' => 'required|exists:pelanggan,id',
                'tanggal_penjualan' => 'required|date',
                'harga' => 'required|numeric',
                'produk_id' => 'required|exists:produk,id',
                'JumlahProduk' => 'required|numeric|min:1',               
            ]);

            $penjualan = penjualanmodel::create([
                'pelanggan_id' => $validated['pelanggan_id'],
                'TanggalPenjualan' => $validated['tanggal_penjualan'],
                'TotalHarga' => $validated['harga'],
            ]);

            detailmodel::create([
                'penjualan_id' => $penjualan->id,
                'produk' => $validated['produk_id'],
                'jumlah_produk' => $validated['JumlahProduk'],
                'subtotal' => $validated['harga'],
            ]);

            return redirect('/penjualan')->with('success', 'Data penjualan berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect('/penjualan')->with('error', 'Error: ' . $e->getMessage());
        }
    }
}