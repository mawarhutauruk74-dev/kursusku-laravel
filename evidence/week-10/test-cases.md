
# Test Cases - Praktikum Pertemuan 10

## Pengujian CRUD KursusKu

| No | Skenario Pengujian | Data Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| 1 | Menambahkan kursus dengan data valid | Semua kolom diisi dengan benar | Data berhasil disimpan | Berhasil |
| 2 | Kode kursus dikosongkan | Code kosong | Muncul pesan validasi | Belum diuji |
| 3 | Menggunakan kode kursus duplikat | WEB-101 | Muncul pesan kode sudah digunakan | Belum diuji |
| 4 | Nama kursus dikosongkan | Name kosong | Muncul pesan validasi | Belum diuji |
| 5 | Biaya kursus bernilai negatif | Fee = -10000 | Muncul pesan validasi | Belum diuji |
| 6 | Kuota peserta bernilai 0 | Quota = 0 | Muncul pesan validasi | Belum diuji |
| 7 | Menggunakan status tidak valid | Status = active | Muncul pesan validasi | Belum diuji |
| 8 | Memuat ulang halaman daftar kursus | Refresh halaman /courses | Data tetap tersimpan | Belum diuji |

## Kesimpulan

Pengujian dilakukan untuk memastikan proses penambahan data kursus dan validasi input berjalan sesuai ketentuan. Status pengujian akan diperbarui berdasarkan hasil percobaan secara langsung.
