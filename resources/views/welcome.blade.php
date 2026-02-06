@extends('layouts.app')

@section('content')
<div style="min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div style="padding: 40px 20px; text-align: center; color: white;">
        <h1 style="font-size: 48px; font-weight: 700; margin: 0; letter-spacing: -0.5px;">Pengelolaan Basis Data</h1>

    </div>

    <div
        style="display: flex; justify-content: center; align-items: center; min-height: calc(100vh - 180px); padding: 20px 15px;">
        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; width: 100%; max-width: 1000px;">

            <div style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.2); transition: all 0.3s ease;"
                onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 30px 80px rgba(0,0,0,0.3)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 20px 60px rgba(0,0,0,0.2)'">
                <div
                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px 15px; text-align: center;">
                    <div style="font-size: 48px; margin: 0;">👥</div>
                </div>
                <div style="padding: 20px 15px; text-align: center;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #1a202c; margin: 0 0 15px 0;">Data Pelanggan
                    </h3>
                    <a href="{{ url('/pelanggan') }}"
                        style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 35px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; font-size: 14px;"
                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 20px rgba(102,126,234,0.4)'"
                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'">Kelola Data</a>
                </div>
            </div>

            <div style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.2); transition: all 0.3s ease;"
                onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 30px 80px rgba(0,0,0,0.3)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 20px 60px rgba(0,0,0,0.2)'">
                <div
                    style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 30px 15px; text-align: center;">
                    <div style="font-size: 48px; margin: 0;">📦</div>
                </div>
                <div style="padding: 20px 15px; text-align: center;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #1a202c; margin: 0 0 15px 0;">Data Produk</h3>
                    <a href="{{ url('/produk') }}"
                        style="display: inline-block; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 12px 35px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; font-size: 14px;"
                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 20px rgba(245,87,108,0.4)'"
                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'">Kelola Data</a>
                </div>
            </div>

            <div style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.2); transition: all 0.3s ease;"
                onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 30px 80px rgba(0,0,0,0.3)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 20px 60px rgba(0,0,0,0.2)'">
                <div
                    style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); padding: 30px 15px; text-align: center;">
                    <div style="font-size: 48px; margin: 0;">💰</div>
                </div>
                <div style="padding: 20px 15px; text-align: center;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #1a202c; margin: 0 0 15px 0;">Data Penjualan
                    </h3>
                    <a href="{{ url('/penjualan') }}"
                        style="display: inline-block; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 12px 35px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; font-size: 14px;"
                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 20px rgba(79,172,254,0.4)'"
                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'">Kelola Data</a>
                </div>
            </div>

            <div style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.2); transition: all 0.3s ease;"
                onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 30px 80px rgba(0,0,0,0.3)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 20px 60px rgba(0,0,0,0.2)'">
                <div
                    style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); padding: 30px 15px; text-align: center;">
                    <div style="font-size: 48px; margin: 0;">📊</div>
                </div>
                <div style="padding: 20px 15px; text-align: center;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #1a202c; margin: 0 0 10px 0;">Total Penjualan
                    </h3>
                    <div style="font-size: 24px; font-weight: 700; color: #667eea; margin: 0 0 15px 0;">
                        Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
</div>

<!-- Tabel Data Pelanggan -->
@if(isset($pelanggan) && count($pelanggan) > 0)
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <div style="background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); overflow: hidden;">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; color: white; display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleTable('pelangganTable')">
            <div>
                <h2 style="margin: 0; font-size: 28px; font-weight: 700; font-family: 'Poppins', sans-serif;">👥 Data Pelanggan</h2>
                <p style="margin: 8px 0 0 0; opacity: 0.9; font-family: 'Poppins', sans-serif;">Total: <strong>{{ count($pelanggan) }} Pelanggan</strong></p>
            </div>
            <div style="font-size: 24px; transition: transform 0.3s;" id="pelangganToggle">▼</div>
        </div>
        <div style="overflow-x: auto; display: block;" id="pelangganTable">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f7fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 15px 20px; text-align: left; color: #2d3748; font-weight: 600; font-size: 14px;">No</th>
                        <th style="padding: 15px 20px; text-align: left; color: #2d3748; font-weight: 600; font-size: 14px;">Nama Pelanggan</th>
                        <th style="padding: 15px 20px; text-align: left; color: #2d3748; font-weight: 600; font-size: 14px;">Alamat</th>
                        <th style="padding: 15px 20px; text-align: left; color: #2d3748; font-weight: 600; font-size: 14px;">No. Telepon</th>
                        <th style="padding: 15px 20px; text-align: center; color: #2d3748; font-weight: 600; font-size: 14px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pelanggan as $index => $data)
                    <tr style="border-bottom: 1px solid #e2e8f0; transition: all 0.3s ease;" 
                        onmouseover="this.style.background='#f7fafc'; this.style.boxShadow='inset 0 0 10px rgba(0,0,0,0.05)'"
                        onmouseout="this.style.background='white'; this.style.boxShadow='none'">
                        <td style="padding: 15px 20px; color: #4a5568; font-size: 14px;">{{ $index + 1 }}</td>
                        <td style="padding: 15px 20px; color: #2d3748; font-weight: 500; font-size: 14px;">{{ $data->nama_pelanggan }}</td>
                        <td style="padding: 15px 20px; color: #4a5568; font-size: 14px;">{{ $data->alamat }}</td>
                        <td style="padding: 15px 20px; color: #4a5568; font-size: 14px;">{{ $data->nomor_telepon }}</td>
                        <td style="padding: 15px 20px; text-align: center;">
                            <a href="{{ route('form_edit', $data->id) }}" style="display: inline-block; background: #4facfe; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; margin-right: 5px; transition: all 0.3s;" onmouseover="this.style.background='#2196F3'" onmouseout="this.style.background='#4facfe'">✏️ Edit</a>
                            <a href="{{ route('pelanggan.delete', $data->id) }}" style="display: inline-block; background: #f56565; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; transition: all 0.3s;" onclick="return confirm('Yakin ingin menghapus?');" onmouseover="this.style.background='#e53e3e'" onmouseout="this.style.background='#f56565'">🗑️ Hapus</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Tabel Data Produk -->
@if(isset($produk) && count($produk) > 0)
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <div style="background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); overflow: hidden;">
        <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 30px; color: white; display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleTable('produkTable')">
            <div>
                <h2 style="margin: 0; font-size: 28px; font-weight: 700; font-family: 'Poppins', sans-serif;">📦 Data Produk</h2>
                <p style="margin: 8px 0 0 0; opacity: 0.9; font-family: 'Poppins', sans-serif;">Total: <strong>{{ count($produk) }} Produk</strong></p>
            </div>
            <div style="font-size: 24px; transition: transform 0.3s;" id="produkToggle">▼</div>
        </div>
        <div style="overflow-x: auto; display: block;" id="produkTable">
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
                        <td style="padding: 15px 20px; text-align: right; color: #059669; font-weight: 600; font-size: 14px;">Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
                        <td style="padding: 15px 20px; text-align: center; color: #2d3748; font-weight: 600; font-size: 14px;">
                            <span style="display: inline-block; background: #fbbf24; color: #78350f; padding: 6px 12px; border-radius: 6px;">{{ $data->stok }} Units</span>
                        </td>
                        <td style="padding: 15px 20px; text-align: center;">
                            <a href="{{ route('form_update_produk', $data->id) }}" style="display: inline-block; background: #4facfe; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; margin-right: 5px; transition: all 0.3s;" onmouseover="this.style.background='#2196F3'" onmouseout="this.style.background='#4facfe'">✏️ Edit</a>
                            <a href="{{ route('produk.delete', $data->id) }}" style="display: inline-block; background: #f56565; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; transition: all 0.3s;" onclick="return confirm('Yakin ingin menghapus?');" onmouseover="this.style.background='#e53e3e'" onmouseout="this.style.background='#f56565'">🗑️ Hapus</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Tabel Data Penjualan -->
@if(isset($penjualan) && count($penjualan) > 0)
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <div style="background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); overflow: hidden;">
        <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); padding: 30px; color: white; display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleTable('penjualanTable')">
            <div>
                <h2 style="margin: 0; font-size: 28px; font-weight: 700; font-family: 'Poppins', sans-serif;">💳 Data Penjualan</h2>
                <p style="margin: 8px 0 0 0; opacity: 0.9; font-family: 'Poppins', sans-serif;">Total: <strong>{{ count($penjualan) }} Transaksi</strong></p>
            </div>
            <div style="font-size: 24px; transition: transform 0.3s;" id="penjualanToggle">▼</div>
        </div>
        <div style="overflow-x: auto; display: block;" id="penjualanTable">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f7fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 15px 20px; text-align: left; color: #2d3748; font-weight: 600; font-size: 14px;">No</th>
                        <th style="padding: 15px 20px; text-align: left; color: #2d3748; font-weight: 600; font-size: 14px;">Tanggal</th>
                        <th style="padding: 15px 20px; text-align: left; color: #2d3748; font-weight: 600; font-size: 14px;">Pelanggan</th>
                        <th style="padding: 15px 20px; text-align: left; color: #2d3748; font-weight: 600; font-size: 14px;">Produk</th>
                        <th style="padding: 15px 20px; text-align: center; color: #2d3748; font-weight: 600; font-size: 14px;">Jumlah</th>
                        <th style="padding: 15px 20px; text-align: right; color: #2d3748; font-weight: 600; font-size: 14px;">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualan as $index => $data)
                    <tr style="border-bottom: 1px solid #e2e8f0; transition: all 0.3s ease;" 
                        onmouseover="this.style.background='#f7fafc'; this.style.boxShadow='inset 0 0 10px rgba(0,0,0,0.05)'"
                        onmouseout="this.style.background='white'; this.style.boxShadow='none'">
                        <td style="padding: 15px 20px; color: #4a5568; font-size: 14px;">{{ $index + 1 }}</td>
                        <td style="padding: 15px 20px; color: #2d3748; font-weight: 500; font-size: 14px;">{{ \Carbon\Carbon::parse($data->TanggalPenjualan)->format('d M Y') }}</td>
                        <td style="padding: 15px 20px; color: #4a5568; font-size: 14px;">{{ $data->pelanggan->nama_pelanggan ?? 'N/A' }}</td>
                        <td style="padding: 15px 20px; color: #4a5568; font-size: 14px;">{{ $data->produk->nama_produk ?? 'N/A' }}</td>
                        <td style="padding: 15px 20px; text-align: center; color: #2d3748; font-weight: 600; font-size: 14px;">
                            <span style="display: inline-block; background: #dbeafe; color: #1e40af; padding: 6px 12px; border-radius: 6px;">{{ $data->detailpenjualan->first()->jumlah_produk ?? '0' }} Unit</span>
                        </td>
                        <td style="padding: 15px 20px; text-align: right; color: #059669; font-weight: 600; font-size: 14px;">Rp {{ number_format($data->TotalHarga, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<script>
    function toggleTable(tableId) {
        const table = document.getElementById(tableId);
        const toggleIcon = document.getElementById(tableId.replace('Table', 'Toggle'));
        
        if (table.style.display === 'none') {
            table.style.display = 'block';
            toggleIcon.style.transform = 'rotate(0deg)';
            toggleIcon.textContent = '▼';
        } else {
            table.style.display = 'none';
            toggleIcon.style.transform = 'rotate(-90deg)';
            toggleIcon.textContent = '▶';
        }
    }
</script>

@endsection