# Panduan UI Pengelolaan Basis Data

## 📋 Daftar File & Struktur

### Layout Utama

```
resources/views/
├── layout.blade.php              ← Master layout dengan sidebar & navbar
├── dashboard.blade.php            ← Halaman dashboard utama
│
├── datapelanggan.blade.php        ← List pelanggan
├── pelanggan.blade.php            ← Form tambah pelanggan
├── form_update_pelanggan.blade.php ← Form edit pelanggan
│
├── dataproduk.blade.php           ← List produk
├── produk.blade.php               ← Form tambah produk
├── form_update_produk.blade.php   ← Form edit produk
│
└── penjualan.blade.php            ← List & form penjualan
```

## 🎨 Desain Visual

### Palet Warna

| Fungsi    | Warna  | Hex     |
| --------- | ------ | ------- |
| Primary   | Indigo | #4f46e5 |
| Secondary | Cyan   | #06b6d4 |
| Success   | Green  | #10b981 |
| Danger    | Red    | #ef4444 |
| Warning   | Amber  | #f59e0b |
| Info      | Blue   | #3b82f6 |

### Komponen Utama

#### 1. Sidebar Navigation (Fixed)

```
┌─────────────────────┐
│   Database          │
│   ▲ Dashboard       │
│   ▼ Pelanggan       │
│   ▼ Produk          │
│   ▼ Penjualan       │
└─────────────────────┘
```

#### 2. Top Navigation Bar

```
┌────────────────────────────────────────┐
│ Halaman Utama          Welcome, User  📧 │
└────────────────────────────────────────┘
```

#### 3. Card Layout

```
┌────────────────────────────────┐
│ ▲ Card Header (Gradient)        │
├────────────────────────────────┤
│ Card Body Content               │
├────────────────────────────────┤
│ Buttons & Actions              │
└────────────────────────────────┘
```

#### 4. Table Design

```
┌──────────────────────────────────────┐
│ Header (Gradient Background)         │
├──────────────────────────────────────┤
│ Row 1 (Hover: Light Background)      │
│ Row 2 (Hover: Light Background)      │
│ Row 3 (Hover: Light Background)      │
└──────────────────────────────────────┘
```

## 🚀 Fitur-Fitur Utama

### Dashboard

- [x] 4 Statistik Kartu (Pelanggan, Produk, Penjualan, Pendapatan)
- [x] Quick Access Menu
- [x] Informasi Sistem

### Pelanggan

- [x] CRUD Operations
- [x] Search & Filter
- [x] Form Validation
- [x] Edit/Delete Actions
- [x] Responsive Table

### Produk

- [x] CRUD Operations
- [x] Harga & Stok Display
- [x] Status Badge (Tersedia/Habis)
- [x] Search & Filter
- [x] Form Validation

### Penjualan

- [x] Data Table
- [x] 4 Statistik Kartu
- [x] Modal Form Input
- [x] Date Filter
- [x] Payment Method Display

## 📱 Responsive Design

### Breakpoints

| Device  | Width      | Layout                          |
| ------- | ---------- | ------------------------------- |
| Mobile  | < 768px    | Sidebar collapse, single column |
| Tablet  | 768-1024px | Flexible grid                   |
| Desktop | > 1024px   | Full sidebar, multi-column      |

## 🔧 Customization Guide

### 1. Mengubah Warna Primary

Edit di `layout.blade.php`:

```css
:root {
    --primary-color: #YOUR_COLOR;
}
```

### 2. Mengubah Sidebar Width

```css
.sidebar {
    width: 260px; /* Ubah nilai ini */
}

.main-content {
    margin-left: 260px; /* Sesuaikan dengan width sidebar */
}
```

### 3. Menambah Menu Baru

Di `layout.blade.php`, tambah item baru:

```blade
<li>
    <a href="{{ url('/menu-baru') }}" class="...">
        <i class="bi bi-icon-name"></i> Menu Baru
    </a>
</li>
```

### 4. Mengubah Font

```css
body {
    font-family: "Font Baru", sans-serif;
}
```

## 📊 Tabel Komparasi (Sebelum vs Sesudah)

| Aspek          | Sebelum      | Sesudah                       |
| -------------- | ------------ | ----------------------------- |
| Design         | Basic HTML   | Modern Bootstrap 5            |
| Styling        | Minimal      | Professional dengan gradients |
| Navigation     | Simple links | Sidebar dengan active state   |
| Responsiveness | ❌           | ✅ Mobile-friendly            |
| Accessibility  | Basic        | Semantic HTML                 |
| Icons          | Text         | Bootstrap Icons               |
| Colors         | Default      | Custom color scheme           |
| Animations     | None         | Hover effects & transitions   |

## 🎯 Flow Aplikasi

```
Dashboard (Home)
    ├── Pelanggan
    │   ├── List Pelanggan (datapelanggan)
    │   ├── Tambah Pelanggan (pelanggan)
    │   └── Edit Pelanggan (form_update_pelanggan)
    ├── Produk
    │   ├── List Produk (dataproduk)
    │   ├── Tambah Produk (produk)
    │   └── Edit Produk (form_update_produk)
    └── Penjualan
        ├── List Penjualan (penjualan)
        ├── Tambah Penjualan (modal)
        └── Detail Penjualan
```

## 💡 Tips Implementasi

1. **Pastikan CDN tersedia**: Aplikasi membutuhkan akses ke Bootstrap 5 dan Bootstrap Icons
2. **Validasi Form**: Server-side validation harus tetap dilakukan
3. **Error Handling**: Gunakan session flash untuk notifikasi
4. **Performance**: Optimize gambar dan asset tambahan
5. **Security**: Implementasi CSRF token (sudah ada di form)

## ✨ Highlight Fitur Baru

### 1. Gradient Sidebar

```css
background: linear-gradient(135deg, #4f46e5 0%, #667eea 100%);
```

### 2. Hover Card Effect

```css
card:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.12);
}
```

### 3. Active Navigation

```css
.sidebar-menu a.active {
    background-color: rgba(255, 255, 255, 0.1);
    border-left-color: white;
}
```

### 4. Status Badges

```css
.status-active {
    background-color: #dcfce7;
    color: #15803d;
}

.status-inactive {
    background-color: #fee2e2;
    color: #991b1b;
}
```

## 🔐 Security Notes

- CSRF tokens sudah included di semua form
- Method validation menggunakan @method() directive
- Form validation menggunakan @error directive
- Session flash untuk alert messages

## 📚 Resources

- Bootstrap 5: https://getbootstrap.com
- Bootstrap Icons: https://icons.getbootstrap.com
- Laravel Blade: https://laravel.com/docs/blade
- CSS Gradients: https://cssgradient.io

## 🆘 Troubleshooting

### CDN tidak loading

- Pastikan koneksi internet aktif
- Check browser console untuk error messages
- Gunakan CDN alternate jika yang satu down

### Layout berantakan di mobile

- Clear browser cache
- Check media queries
- Pastikan viewport meta tag ada

### Form tidak submit

- Check console untuk JavaScript errors
- Pastikan route sudah defined di web.php
- Verify CSRF token ada di form

---

**Dibuat untuk**: Pengelolaan Basis Data  
**Tanggal**: 4 Februari 2026  
**Versi**: 1.0
