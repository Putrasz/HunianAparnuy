# Panduan Cetak PDF Rekap Pendapatan Bulanan

## Masalah yang Diperbaiki
Action "Cetak PDF" tidak muncul di table Monthly Income Reports karena ada masalah dalam konfigurasi table.

## Perbaikan yang Dilakukan

### 1. Perbaikan Konfigurasi Table
- **File**: `app/Filament/Resources/MonthlyIncomeReports/Tables/MonthlyIncomeReportsTable.php`
- **Masalah**: Ada duplikasi actions dan struktur yang tidak konsisten
- **Solusi**: Menghapus duplikasi dan menyederhanakan struktur actions

### 2. Pembuatan View Template PDF
- **File**: `resources/views/rekap.blade.php`
- **Fungsi**: Template untuk menampilkan data rekap dalam format PDF
- **Fitur**:
  - Header dengan nama perusahaan
  - Informasi periode dan tanggal cetak
  - Tabel detail tagihan
  - Ringkasan total pendapatan
  - Footer dengan informasi sistem

### 3. Perbaikan Controller
- **File**: `app/Http/Controllers/MonthlyIncomeReportController.php`
- **Masalah**: Import DomPDF tidak sesuai dengan versi terbaru
- **Solusi**: Menggunakan `Barryvdh\DomPDF\Facade\Pdf` yang benar

## Cara Menggunakan

### 1. Akses Halaman Monthly Income Reports
- Login ke admin panel
- Navigasi ke "Monthly Income Reports" di menu
- Pastikan sudah ada data rekap (gunakan tombol "Sync Rekap dari Bills" jika belum ada)

### 2. Cetak PDF
- Di setiap baris data rekap, akan muncul tombol "Cetak PDF" (ikon printer)
- Klik tombol tersebut
- PDF akan terbuka di tab baru browser
- File PDF dapat diunduh atau dicetak langsung

### 3. Data yang Ditampilkan dalam PDF
- **Header**: Nama perusahaan dan periode
- **Informasi**: Tanggal cetak dan jumlah data
- **Tabel Detail**:
  - Nomor urut
  - Nama penyewa
  - Nomor kamar
  - Harga kamar
  - Biaya listrik
  - Biaya air
  - Denda
  - Total tagihan
  - Status pembayaran
  - Tanggal pembayaran
- **Ringkasan**: Total pendapatan dan statistik pembayaran

## Troubleshooting

### Jika Tombol Cetak PDF Tidak Muncul
1. **Refresh halaman** - Pastikan perubahan sudah tersimpan
2. **Clear cache** - Jalankan `php artisan cache:clear`
3. **Periksa console browser** - Lihat apakah ada error JavaScript

### Jika PDF Tidak Terbuka
1. **Periksa route** - Pastikan route `rekap.cetak` terdaftar
2. **Periksa data** - Pastikan ada data untuk periode yang dipilih
3. **Periksa permission** - Pastikan user memiliki akses ke halaman

### Jika PDF Kosong atau Error
1. **Periksa view** - Pastikan file `resources/views/rekap.blade.php` ada
2. **Periksa DomPDF** - Pastikan package `barryvdh/laravel-dompdf` terinstall
3. **Periksa log** - Lihat file log Laravel untuk error detail

## File yang Terlibat

### Files yang Diperbaiki
- `app/Filament/Resources/MonthlyIncomeReports/Tables/MonthlyIncomeReportsTable.php`
- `app/Http/Controllers/MonthlyIncomeReportController.php`

### Files yang Dibuat
- `resources/views/rekap.blade.php`

### Files yang Sudah Ada
- `routes/web.php` (route sudah ada)
- `composer.json` (DomPDF sudah terinstall)

## Testing

Untuk memastikan fitur berfungsi dengan baik:

1. **Buat data test**:
   - Buat beberapa bill dengan status "paid"
   - Pastikan ada data untuk bulan/tahun tertentu

2. **Sync rekap**:
   - Gunakan tombol "Sync Rekap dari Bills"
   - Pastikan data muncul di table

3. **Test cetak PDF**:
   - Klik tombol "Cetak PDF" pada salah satu rekap
   - Pastikan PDF terbuka dengan data yang benar

## Catatan Teknis

- **Format PDF**: Menggunakan DomPDF untuk generate PDF dari HTML
- **Styling**: CSS inline untuk kompatibilitas dengan DomPDF
- **Data Source**: Mengambil data dari model Bill berdasarkan periode
- **Route Parameter**: Menggunakan `{bulan}/{tahun}` dalam URL
- **Security**: Tidak ada validasi khusus, mengandalkan Filament auth

---

**Status**: ✅ **SELESAI** - Action cetak PDF sekarang sudah muncul dan berfungsi dengan baik di table Monthly Income Reports.

