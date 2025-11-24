# Panduan Penggunaan Import dan Export

## Overview
Sistem HunianAparna sudah dilengkapi dengan fitur Import dan Export untuk data Kamar dan Bill (Tagihan). Fitur ini memungkinkan Anda untuk:

- **Export**: Mengunduh data dalam format Excel/CSV
- **Import**: Mengunggah data dari file Excel/CSV ke sistem

## Fitur yang Tersedia

### 1. Export Data Kamar
- **Lokasi**: Halaman Kamar → Tombol Export
- **Format**: Excel (.xlsx, .xls) atau CSV
- **Data yang diekspor**:
  - ID Kamar
  - Tower ID
  - Nomor Kamar
  - Tipe Kamar
  - Harga
  - Status
  - Tanggal Dibuat
  - Tanggal Diupdate

### 2. Import Data Kamar
- **Lokasi**: Halaman Kamar → Tombol Import
- **Format yang didukung**: Excel (.xlsx, .xls) atau CSV
- **Kolom yang diperlukan**:
  - `tower_id` (wajib) - ID Tower yang sudah ada di sistem
  - `nomer_kamar` (wajib) - Nomor kamar
  - `type_kamar` (wajib) - Tipe kamar
  - `harga` (wajib) - Harga sewa (angka)
  - `status` (wajib) - Status kamar (kosong/terisi)

### 3. Export Data Bill/Tagihan
- **Lokasi**: Halaman Tagihan → Tombol Export
- **Format**: Excel (.xlsx, .xls) atau CSV
- **Data yang diekspor**:
  - ID Bill
  - Penyewa ID
  - Kamar ID
  - Biaya Listrik
  - Biaya Air
  - Denda
  - Total Tagihan
  - Stand Meter Listrik (awal & akhir)
  - Stand Meter Air (awal & akhir)
  - Tanggal Jatuh Tempo
  - Tanggal Dibayar
  - Status
  - Metode Pembayaran
  - Nomor Kwitansi
  - Tanggal Dibuat/Diupdate

## Cara Menggunakan

### Export Data

1. **Buka halaman yang ingin diekspor** (Kamar atau Tagihan)
2. **Klik tombol "Export"** di bagian atas tabel
3. **Pilih format file** yang diinginkan (Excel atau CSV)
4. **Klik "Export"** untuk memulai proses
5. **Tunggu notifikasi** yang memberitahu bahwa export selesai
6. **File akan otomatis terdownload** ke komputer Anda

### Import Data

#### Untuk Data Kamar:

1. **Siapkan file Excel/CSV** dengan format yang benar
2. **Buka halaman Kamar**
3. **Klik tombol "Import"** di bagian atas tabel
4. **Upload file** yang sudah disiapkan
5. **Map kolom** (sistem akan otomatis mendeteksi kolom yang sesuai)
6. **Klik "Import"** untuk memulai proses
7. **Tunggu notifikasi** yang memberitahu hasil import

#### Format File Import Kamar:

| tower_id | nomer_kamar | type_kamar | harga | status |
|----------|-------------|------------|-------|--------|
| 1        | A101        | Standard   | 500000| kosong |
| 1        | A102        | Deluxe     | 750000| terisi |
| 2        | B201        | Standard   | 500000| kosong |

**Catatan Penting untuk Import Kamar:**
- `tower_id` harus sudah ada di sistem (cek di halaman Tower)
- `harga` harus berupa angka (tanpa titik atau koma untuk ribuan)
- `status` hanya bisa "kosong" atau "terisi"
- `nomer_kamar` harus unik per tower

## Troubleshooting

### Error Import Kamar

1. **"tower_id tidak ditemukan"**
   - Pastikan ID Tower sudah ada di sistem
   - Cek di halaman Tower untuk melihat ID yang tersedia

2. **"harga harus berupa angka"**
   - Pastikan kolom harga berisi angka saja
   - Hapus format mata uang (Rp, $, dll)
   - Hapus titik atau koma untuk pemisah ribuan

3. **"nomor kamar sudah ada"**
   - Pastikan nomor kamar unik per tower
   - Cek data yang sudah ada di sistem

4. **"status tidak valid"**
   - Pastikan status hanya berisi "kosong" atau "terisi"
   - Perhatikan huruf besar/kecil

### Tips Penggunaan

1. **Backup Data**: Selalu backup data sebelum melakukan import besar-besaran
2. **Test dengan Data Kecil**: Coba import dengan beberapa baris data terlebih dahulu
3. **Format Excel**: Gunakan format Excel (.xlsx) untuk hasil terbaik
4. **Validasi Data**: Pastikan data yang akan diimport sudah sesuai dengan format yang diminta
5. **Monitor Notifikasi**: Perhatikan notifikasi setelah import untuk mengetahui berapa data yang berhasil/gagal

## Contoh File Template

### Template Import Kamar (Excel/CSV)
```
tower_id,nomer_kamar,type_kamar,harga,status
1,A101,Standard,500000,kosong
1,A102,Deluxe,750000,terisi
1,A103,Standard,500000,kosong
2,B201,Deluxe,750000,kosong
2,B202,Standard,500000,terisi
```

### Template Export Kamar (akan otomatis dibuat saat export)
```
ID,Tower ID,Nomor Kamar,Tipe Kamar,Harga,Status,Created At,Updated At
1,1,A101,Standard,500000,kosong,2024-01-01 10:00:00,2024-01-01 10:00:00
2,1,A102,Deluxe,750000,terisi,2024-01-01 10:00:00,2024-01-01 10:00:00
```

## Dukungan Teknis

Jika mengalami masalah dengan fitur Import/Export:

1. **Periksa format file** - pastikan menggunakan format yang didukung
2. **Periksa data** - pastikan data sesuai dengan validasi yang diminta
3. **Periksa log error** - lihat notifikasi error yang muncul
4. **Hubungi administrator** jika masalah berlanjut

---

**Catatan**: Fitur Import/Export ini menggunakan Laravel Filament dan Laravel Excel. Pastikan server memiliki kapasitas yang cukup untuk memproses file besar.


