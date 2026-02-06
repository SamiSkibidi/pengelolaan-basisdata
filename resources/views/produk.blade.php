@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 40px 20px; text-align: center;">
    <h1 style="font-size: 42px; color: white; margin: 0; font-weight: 700; font-family: 'Poppins', sans-serif;">Manajemen Data Produk</h1>
    <p style="color: rgba(255,255,255,0.9); margin-top: 10px; font-size: 16px; font-family: 'Poppins', sans-serif;">Tambah, kelola, dan pantau seluruh produk Anda</p>
</div>

<div style="min-height: 100vh; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); padding: 40px 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); padding: 40px;">
        <h2 style="font-size: 28px; color: #1a202c; margin: 0 0 10px 0; font-weight: 700; font-family: 'Poppins', sans-serif;">Produk Baru</h2>
        <p style="color: #718096; margin: 0 0 30px 0; font-family: 'Poppins', sans-serif;">Isi form di bawah untuk menambahkan produk</p>

        @if ($errors->any())
        <div style="background: #fed7d7; border: 1px solid #f5a5a5; border-radius: 10px; padding: 15px; margin-bottom: 20px; color: #c53030;">
            <strong style="display: block; margin-bottom: 10px;">⚠️ Kesalahan Validasi:</strong>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                <li style="margin: 5px 0;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if (session('success'))
        <div style="background: #c6f6d5; border: 1px solid #9ae6b4; border-radius: 10px; padding: 15px; margin-bottom: 20px; color: #22543d;">
            ✅ {{ session('success') }}
        </div>
        @endif

        <form action='/produk' method="post" style="display: flex; flex-direction: column; gap: 25px;">
            @csrf

            <div>
                <label style="display: block; color: #1a202c; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Nama Produk *</label>
                <input type="text" name="nama_produk" placeholder="Contoh: Laptop Dell XPS 13"
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px; transition: all 0.3s; box-sizing: border-box;"
                    onfocus="this.style.borderColor='#f5576c'; this.style.boxShadow='0 0 0 3px rgba(245,87,108,0.1)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'"
                    required>
            </div>

            <div>
                <label style="display: block; color: #1a202c; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Harga Produk (Rp) *</label>
                <input type="number" name="harga" placeholder="Contoh: 15000000" step="0.01"
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px; transition: all 0.3s; box-sizing: border-box;"
                    onfocus="this.style.borderColor='#f5576c'; this.style.boxShadow='0 0 0 3px rgba(245,87,108,0.1)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'"
                    required>
            </div>

            <div>
                <label style="display: block; color: #1a202c; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Stok Produk (Unit) *</label>
                <input type="number" name="stok" placeholder="Contoh: 50"
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px; transition: all 0.3s; box-sizing: border-box;"
                    onfocus="this.style.borderColor='#f5576c'; this.style.boxShadow='0 0 0 3px rgba(245,87,108,0.1)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'"
                    required>
            </div>

            <button type="submit"
                style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 14px 20px; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; margin-top: 10px;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 30px rgba(245,87,108,0.3)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                💾 Simpan Produk
            </button>
        </form>
    </div>
</div>

@if(isset($produk) && count($produk) > 0)
<div style="max-width: 1200px; margin: 0 auto; padding: 40px 20px;">
    <div style="background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); overflow: hidden;">
        <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 30px; color: white;">
            <h2 style="margin: 0; font-size: 28px; font-weight: 700;">📦 Data Produk</h2>
            <p style="margin: 8px 0 0 0; opacity: 0.9;">Total: <strong>{{ count($produk) }} Produk</strong></p>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f7fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 15px 20px; text-align: left; color: #2d3748; font-weight: 600; font-size: 14px;">No</th>
                        <th style="padding: 15px 20px; text-align: left; color: #2d3748; font-weight: 600; font-size: 14px;">Nama Produk</th>
                        <th style="padding: 15px 20px; text-align: right; color: #2d3748; font-weight: 600; font-size: 14px;">Harga</th>
                        <th style="padding: 15px 20px; text-align: center; color: #2d3748; font-weight: 600; font-size: 14px;">Stok</th>
                        <th style="padding: 15px 20px; text-align: center; color: #2d3748; font-weight: 600; font-size: 14px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produk as $index => $data)
                    <tr style="border-bottom: 1px solid #e2e8f0; transition: all 0.3s ease;" 
                        onmouseover="this.style.background='#f7fafc'; this.style.boxShadow='inset 0 0 10px rgba(0,0,0,0.05)'"
                        onmouseout="this.style.background='white'; this.style.boxShadow='none'">
                        <td style="padding: 15px 20px; color: #4a5568; font-size: 14px;">{{ $index + 1 }}</td>
                        <td style="padding: 15px 20px; color: #2d3748; font-weight: 500; font-size: 14px;">{{ $data->nama_produk }}</td>
                        <td style="padding: 15px 20px; color: #4a5568; font-size: 14px; text-align: right;">Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
                        <td style="padding: 15px 20px; text-align: center; color: #2d3748; font-weight: 600; font-size: 14px;">
                            <span style="display: inline-block; background: #c6f6d5; color: #22543d; padding: 6px 12px; border-radius: 6px;">{{ $data->stok }} Unit</span>
                        </td>
                        <td style="padding: 15px 20px; text-align: center; font-size: 14px;">
                            <a href="{{ route('form_update_produk', $data->id)}}" 
                                style="display: inline-block; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 600; margin: 0 5px; transition: all 0.3s;"
                                onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 12px rgba(245,87,108,0.4)'"
                                onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'">✏️ Edit</a>
                            <a href="{{ route('produk.delete', $data->id)}}" 
                                style="display: inline-block; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 600; margin: 0 5px; transition: all 0.3s;"
                                onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 12px rgba(250,112,154,0.4)'"
                                onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'"
                                onclick="return confirm('Yakin ingin menghapus?')">🗑️ Hapus</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection