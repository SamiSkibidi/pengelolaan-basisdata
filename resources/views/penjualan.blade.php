@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); padding: 40px 20px; text-align: center;">
    <h1 style="font-size: 42px; color: white; margin: 0; font-weight: 700; font-family: 'Poppins', sans-serif;">
        Manajemen Data Penjualan</h1>
    <p style="color: rgba(255,255,255,0.9); margin-top: 10px; font-size: 16px; font-family: 'Poppins', sans-serif;">
        Catat dan kelola transaksi penjualan
        Anda</p>
</div>

<div style="min-height: 100vh; background: linear-gradient(135deg, #e0e7ff 0%, #cffafe 100%); padding: 40px 20px;">
    <div
        style="max-width: 600px; margin: 0 auto; background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); padding: 40px;">
        <h2
            style="font-size: 28px; color: #1a202c; margin: 0 0 10px 0; font-weight: 700; font-family: 'Poppins', sans-serif;">
            Penjualan Baru</h2>
        <p style="color: #718096; margin: 0 0 30px 0; font-family: 'Poppins', sans-serif;">Catat data penjualan terbaru
            Anda di sini</p>

        @if ($errors->any())
        <div
            style="background: #fed7d7; border: 1px solid #f5a5a5; border-radius: 10px; padding: 15px; margin-bottom: 20px; color: #c53030;">
            <strong style="display: block; margin-bottom: 10px;">⚠️ Kesalahan Validasi:</strong>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                <li style="margin: 5px 0;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if (session('success'))
        <div
            style="background: #c6f6d5; border: 1px solid #9ae6b4; border-radius: 10px; padding: 15px; margin-bottom: 20px; color: #22543d;">
            ✅ {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div
            style="background: #fed7d7; border: 1px solid #f5a5a5; border-radius: 10px; padding: 15px; margin-bottom: 20px; color: #c53030;">
            ❌ {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('penjualan.store') }}" method="POST"
            style="display: flex; flex-direction: column; gap: 25px;">
            @csrf

            <div>
                <label for="tanggal_penjualan"
                    style="display: block; color: #1a202c; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Tanggal
                    Penjualan *</label>
                <input type="date" name="tanggal_penjualan" id="tanggal_penjualan"
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px; transition: all 0.3s; box-sizing: border-box;"
                    onfocus="this.style.borderColor='#4facfe'; this.style.boxShadow='0 0 0 3px rgba(79,172,254,0.1)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'" required>
            </div>

            <div>
                <label for="pelanggan_id"
                    style="display: block; color: #1a202c; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Pilih
                    Pelanggan *</label>
                <select name="pelanggan_id" id="pelanggan_id"
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px; transition: all 0.3s; box-sizing: border-box; cursor: pointer;"
                    onfocus="this.style.borderColor='#4facfe'; this.style.boxShadow='0 0 0 3px rgba(79,172,254,0.1)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggan as $p)
                    <option value="{{ $p->id }}">{{ $p->nama_pelanggan }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="produk_id"
                    style="display: block; color: #1a202c; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Pilih
                    Produk *</label>
                <select name="produk_id" id="produk_id"
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px; transition: all 0.3s; box-sizing: border-box; cursor: pointer;"
                    onfocus="this.style.borderColor='#4facfe'; this.style.boxShadow='0 0 0 3px rgba(79,172,254,0.1)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'" required
                    onchange="updateHarga()">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($produk as $p)
                    <option value="{{ $p->id }}" data-harga="{{ $p->harga }}">{{ $p->nama_produk }} - Rp
                        {{ number_format($p->harga, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="JumlahProduk"
                    style="display: block; color: #1a202c; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Jumlah
                    Produk (Unit) *</label>
                <input type="number" name="JumlahProduk" id="JumlahProduk" placeholder="Contoh: 5"
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px; transition: all 0.3s; box-sizing: border-box;"
                    onfocus="this.style.borderColor='#4facfe'; this.style.boxShadow='0 0 0 3px rgba(79,172,254,0.1)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'" oninput="updateHarga()"
                    required>
            </div>

            <div>
                <label for="harga"
                    style="display: block; color: #1a202c; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Total
                    Harga (Rp) *</label>
                <input type="number" name="harga" id="harga" step="0.01" placeholder="Otomatis terisi"
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px; transition: all 0.3s; box-sizing: border-box; background-color: #f8fafc;"
                    onfocus="this.style.borderColor='#4facfe'; this.style.boxShadow='0 0 0 3px rgba(79,172,254,0.1)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'" readonly>
            </div>

            <script>
            function updateHarga() {
                const produkSelect = document.getElementById('produk_id');
                const jumlahInput = document.getElementById('JumlahProduk');
                const hargaInput = document.getElementById('harga');

                const selectedOption = produkSelect.options[produkSelect.selectedIndex];
                const hargaSatuan = selectedOption.dataset.harga;
                const jumlah = jumlahInput.value || 0;

                if (hargaSatuan && jumlah > 0) {
                    const totalHarga = hargaSatuan * jumlah;
                    hargaInput.value = Math.round(totalHarga);
                } else {
                    hargaInput.value = '';
                }
            }
            </script>

            <button type="submit"
                style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 14px 20px; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; margin-top: 10px;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 30px rgba(79,172,254,0.3)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                💳 Simpan Penjualan
            </button>
        </form>
    </div>
</div>

@endsection