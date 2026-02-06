<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pelangganmodel;

class pelanggan extends Controller
{
    public function proses_data_pelanggan(Request $request) {
    try {
        $validation = $request->validate([
            'nama_pelanggan' => 'required|string',
            'alamat' => 'required|string',
            'nomor_telepon' => 'required|digits_between:10,12',               
        ]);
    
        pelangganmodel::create($validation);

        return redirect()->back()->with('success', 'Data pelanggan berhasil disimpan.');
    }catch (\Exception $e) {
        return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data pelanggan: ' . $e->getMessage());
    
        }

    }

    public function tampilkan_pelanggan() {
        // 1. panggil semua data pelanggan dari model
        $pelanggan = pelangganmodel::all();

        // 2. tampilkan view daftar_pelanggan dan kirim data pelanggan ke view
        return view('datapelanggan', compact('pelanggan'));
    }

    public function form_edit_pelanggan($id) {
        $data = pelangganmodel::findorfail($id);
        return view('form_update_pelanggan', compact('data'));
    }

    public function update_data_pelanggan(Request $request, $id) {
        try {
            $request->validate([
                'nama_pelanggan' => 'required|string',
                'alamat' => 'required|string',
                'nomor_telepon' => 'required|digits_between:10,12',               
            ]);
        
            $data_id = pelangganmodel::findorfail($id);
            $data_id->update([
                'nama_pelanggan' => $request->nama_pelanggan,
                'alamat' => $request->alamat,
                'nomor_telepon' => $request->nomor_telepon,
            ]);
    
            return redirect('/')->with('success', 'Data pelanggan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Terjadi kesalahan saat memperbarui data pelanggan: ' . $e->getMessage());
        }
    }

    public function delete_data_pelanggan($id) {
        try {
            $data = pelangganmodel::findorFail($id);
            $data->delete();
    
            return redirect('/')->with('success', 'Data pelanggan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Terjadi kesalahan saat menghapus data pelanggan: ' . $e->getMessage());
        }
    }
}