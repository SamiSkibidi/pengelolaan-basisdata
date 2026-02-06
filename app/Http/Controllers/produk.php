<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\produkmodel;

class produk extends Controller
{
    public function proses_produk_pelanggan(Request $request) {
    try {
        $validation = $request->validate([
            'nama_produk' => 'required|string',
            'harga' => 'required|numeric',
            'stok' => 'required|integer|min:1',               
        ]);
    
        produkmodel::create($validation);

        return redirect()->back()->with('success', 'Data pelanggan berhasil disimpan.');
        }catch (\Exception $e) {
        return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data pelanggan: ' . $e->getMessage());
        
        }
    }

    public function lihat_data_produk() {
        // 1. panggil semua data produk dari model
        $produk = produkmodel::all();

        // 2. tampilkan view daftar_produk dan kirim data produk ke view
        return view('dataproduk', compact('produk'));
    }

    public function form_update_produk($id) {
        $data = produkmodel::findorfail($id);
        return view('form_update_produk', compact('data'));
    }


    public function update_data_produk(Request $request, $id) {
        try {
            $request->validate([
                'nama_produk' => 'required|string',
                'harga' => 'required|numeric',
                'stok' => 'required|integer',               
            ]);
        
            $data_id = produkmodel::findorfail($id);
            $data_id->update([
                'nama_produk' => $request->nama_produk,
                'harga' => $request->harga,
                'stok' => $request->stok,
            ]);
    
            return redirect('/')->with('success', 'Data produk berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Terjadi kesalahan saat memperbarui data produk: ' . $e->getMessage());
        }
    }

    public function delete_data_produk($id) {
        try {
            $data_id = produkmodel::findorfail($id);
            $data_id->delete();
    
            return redirect('/')->with('success', 'Data produk berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Terjadi kesalahan saat menghapus data produk: ' . $e->getMessage());
        }
    }

}