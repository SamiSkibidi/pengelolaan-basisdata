# Dokumentasi UI Pengelolaan Basis Data

## Overview
Sistem Pengelolaan Basis Data yang telah diupgrade dengan UI modern, responsif, dan user-friendly menggunakan Bootstrap 5 dan custom styling.

## Fitur UI

### 1. **Layout Utama** (`layout.blade.php`)
- **Sidebar Navigation**: Menu navigasi tetap di sebelah kiri dengan ikon Bootstrap Icons
- **Top Navbar**: Menampilkan judul halaman dan informasi user
- **Alert System**: Menampilkan notifikasi sukses/error
- **Responsive Design**: Kompatibel dengan desktop, tablet, dan mobile

### 2. **Dashboard** (`dashboard.blade.php`)
Halaman utama dengan:
- Statistik 4 kartu (Total Pelanggan, Produk, Penjualan, Pendapatan)
- Menu akses cepat ke fitur utama
- Informasi sistem

### 3. **Manajemen Pelanggan**
- **`datapelanggan.blade.php`**: List pelanggan dengan fitur:
  - Tabel responsif
  - Search/Filter
  - Button Edit & Delete
  - Breadcrumb navigation
  
- **`pelanggan.blade.php`**: Form tambah pelanggan
  - Field: Nama, Email, No Telepon, Alamat
  - Validasi form
  - Sidebar dengan petunjuk
  
- **`form_update_pelanggan.blade.php`**: Form edit pelanggan
  - Pre-filled data
  - Informasi sidebar
  - Validasi form

### 4. **Manajemen Produk**
- **`dataproduk.blade.php`**: List produk dengan:
  - Tabel dengan harga & stok
  - Status badge (Tersedia/Habis)
  - Search & Filter
  
- **`produk.blade.php`**: Form tambah produk
  - Field: Nama, Harga, Stok
  - Petunjuk input
  
- **`form_update_produk.blade.php`**: Form edit produk
  - Pre-filled data produk
  - Informasi sidebar

### 5. **Manajemen Penjualan** (`penjualan.blade.php`)
- Tabel penjualan dengan filter
- 4 kartu statistik (Total, Pendapatan, Rata-rata, Bulan Ini)
- Modal form untuk input penjualan
- Detail transaksi

## Struktur CSS

### Warna Utama (CSS Variables)
```css
--primary-color: #4f46e5 (Indigo)
--secondary-color: #06b6d4 (Cyan)
--success-color: #10b981 (Green)
--danger-color: #ef4444 (Red)
--warning-color: #f59e0b (Amber)
--info-color: #3b82f6 (Blue)
```

### Komponen UI Utama

#### 1. Sidebar
- Gradient background (Indigo)
- Fixed position di kiri
- Width: 260px
- Menu items dengan hover effect
- Responsive (collapse di mobile)

#### 2. Card
- Border radius: 10px
- Box shadow subtle
- Hover effect (elevate)
- Header dengan gradient

#### 3. Table
- Header dengan gradient background
- Row hover effect
- Responsive design
- Badge status

#### 4. Form
- Input dengan border subtle
- Focus state dengan shadow
- Error state styling
- Button dengan hover animation

#### 5. Button
- Primary: Indigo gradient
- Success: Green
- Danger: Red
- Info: Blue
- Hover effect dengan shadow & transform

## Navigasi & Routing

```
/ → Dashboard
/pelanggan → Form Tambah Pelanggan
/datapelanggan → List Pelanggan
/datapelanggan/{id} → Edit Pelanggan
/produk → Form Tambah Produk
/dataproduk → List Produk
/dataproduk/{id} → Edit Produk
/penjualan → List Penjualan
```

## Fitur Responsive

### Desktop (>768px)
- Sidebar tetap visible
- Full layout dengan sidebar
- Multi-column forms

### Tablet & Mobile (<768px)
- Sidebar collapse
- Single column layout
- Touch-friendly buttons
- Optimized spacing

## Template Sections

Semua view menggunakan `layout.blade.php` sebagai base:

```blade
@extends('layout')

@section('title', 'Halaman Title')
@section('page_title', 'Display Title')

@section('content')
    <!-- Konten halaman -->
@endsection
```

## Alert & Notification

Terdapat 4 tipe alert:
- **Success**: Background hijau, text dark green
- **Danger**: Background merah, text dark red
- **Warning**: Background kuning, text dark amber
- **Info**: Background biru, text dark blue

## Ikon Menggunakan Bootstrap Icons

```html
<i class="bi bi-house-fill"></i> <!-- Home -->
<i class="bi bi-people-fill"></i> <!-- Users -->
<i class="bi bi-box-seam"></i> <!-- Products -->
<i class="bi bi-receipt"></i> <!-- Sales -->
<i class="bi bi-pencil"></i> <!-- Edit -->
<i class="bi bi-trash"></i> <!-- Delete -->
<i class="bi bi-plus-circle"></i> <!-- Add -->
<i class="bi bi-search"></i> <!-- Search -->
```

## Font & Typography

- Font Family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif
- Headings: Font weight 600-700
- Labels: Font weight 600
- Body: Font size 14px
- Buttons: Font size 14px

## Customization

Untuk mengubah warna utama, edit CSS variables di `:root` dalam `layout.blade.php`:

```css
:root {
    --primary-color: #4f46e5;
    --secondary-color: #06b6d4;
    --success-color: #10b981;
    --danger-color: #ef4444;
    --warning-color: #f59e0b;
    --info-color: #3b82f6;
}
```

## Browser Support

- Chrome/Edge: ✅ Full support
- Firefox: ✅ Full support
- Safari: ✅ Full support
- IE11: ⚠️ Limited support

## Kebutuhan Dependencies

1. Bootstrap 5.3.0 (dari CDN)
2. Bootstrap Icons 1.11.0 (dari CDN)
3. Laravel Framework

Tidak memerlukan instalasi tambahan karena menggunakan CDN.

## Tips & Best Practices

1. **Form Validation**: Gunakan `@error` directive untuk menampilkan error message
2. **Session Messages**: Otomatis ditampilkan di top content via `layout.blade.php`
3. **Breadcrumb**: Selalu include breadcrumb untuk UX yang baik
4. **Icons**: Gunakan Bootstrap Icons untuk konsistensi visual
5. **Mobile First**: Test di mobile device untuk memastikan responsiveness

---

**Versi**: 1.0  
**Last Updated**: 2026-02-04  
**Framework**: Laravel with Bootstrap 5
