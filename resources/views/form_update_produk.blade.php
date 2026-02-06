@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 40px 20px; text-align: center;">
    <h1 style="font-size: 42px; color: white; margin: 0; font-weight: 700; font-family: 'Poppins', sans-serif;">Edit
        Data Produk</h1>
    <p style="color: rgba(255,255,255,0.9); margin-top: 10px; font-size: 16px; font-family: 'Poppins', sans-serif;">
        Perbarui informasi produk</p>
</div>

<div style="min-height: 100vh; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); padding: 40px 20px;">
    <div
        style="max-width: 600px; margin: 0 auto; background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); padding: 40px;">
        <h2
            style="font-size: 28px; color: #1a202c; margin: 0 0 10px 0; font-weight: 700; font-family: 'Poppins', sans-serif;">
            Update Produk</h2>
        <p style="color: #718096; margin: 0 0 30px 0; font-family: 'Poppins', sans-serif;">Ubah data produk di bawah ini
        </p>

        <form action="{{ route('produk.update', $data->id)}}" method="post"
            style="display: flex; flex-direction: column; gap: 25px;">
            @csrf

            <div>
                <label
                    style="display: block; color: #1a202c; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Nama
                    Produk *</label>
                <input type="text" name="nama_produk" placeholder="Masukkan nama produk"
                    value="{{ $data->nama_produk }}"
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px; transition: all 0.3s; box-sizing: border-box;"
                    onfocus="this.style.borderColor='#f5576c'; this.style.boxShadow='0 0 0 3px rgba(245,87,108,0.1)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'" required>
            </div>

            <div>
                <label
                    style="display: block; color: #1a202c; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Harga
                    Produk (Rp) *</label>
                <input type="number" name="harga" placeholder="Masukkan harga" step="0.01" value="{{ $data->harga }}"
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px; transition: all 0.3s; box-sizing: border-box;"
                    onfocus="this.style.borderColor='#f5576c'; this.style.boxShadow='0 0 0 3px rgba(245,87,108,0.1)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'" required>
            </div>

            <div>
                <label
                    style="display: block; color: #1a202c; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Stok
                    Produk (Unit) *</label>
                <input type="number" name="stok" placeholder="Masukkan stok" value="{{ $data->stok }}"
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px; transition: all 0.3s; box-sizing: border-box;"
                    onfocus="this.style.borderColor='#f5576c'; this.style.boxShadow='0 0 0 3px rgba(245,87,108,0.1)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'" required>
            </div>

            <div style="display: flex; gap: 15px; margin-top: 10px;">
                <button type="submit"
                    style="flex: 1; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 14px 20px; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; font-family: 'Poppins', sans-serif;"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 30px rgba(245,87,108,0.3)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                    ✅ Update Produk
                </button>
                <a href="{{ url('/produk') }}"
                    style="flex: 1; background: #cbd5e0; color: #2d3748; padding: 14px 20px; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; text-decoration: none; text-align: center; font-family: 'Poppins', sans-serif;"
                    onmouseover="this.style.background='#a0aec0'; this.style.transform='translateY(-2px)'"
                    onmouseout="this.style.background='#cbd5e0'; this.style.transform='translateY(0)'">
                    ❌ Batal
                </a>
            </div>
        </form>
    </div>
</div>



@endsection