@if(isset($produk) && count($produk) > 0)
<div style="max-width: 1200px; margin: 0 auto; padding: 40px 20px;">
    <div style="background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); overflow: hidden;">
        <div
            style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 30px; color: white;">
            <h2 style="margin: 0; font-size: 28px; font-weight: 700; font-family: 'Poppins', sans-serif;">📦 Data Produk (Lihat di halaman Produk)</h2>
        </div>
    </div>
</div>
@else
<div style="max-width: 1200px; margin: 0 auto; padding: 40px 20px; text-align: center;">
    <div style="background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); padding: 60px 20px;">
        <h3 style="color: #2d3748; margin: 0 0 10px 0; font-size: 22px;">Belum Ada Data Produk</h3>
        <p style="color: #718096; margin: 0;">Mulai dengan menambahkan data produk baru</p>
    </div>
</div>
@endif