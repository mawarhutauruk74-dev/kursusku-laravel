# TEST MATRIX PRAKTIKUM 13
## Pengujian Pencarian, Filter, dan Pagination KursusKu

| No. | Skenario Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|
| 1 | Membuka halaman daftar kursus | Semua kursus ditampilkan | Sesuai | Berhasil |
| 2 | Mencari kursus dengan kata kunci `laravel` | Kursus yang sesuai ditampilkan | 2 kursus ditemukan | Berhasil |
| 3 | Mencari kursus dengan kata kunci `a` | Kursus yang sesuai ditampilkan | Lebih dari 10 hasil | Berhasil |
| 4 | Mencari kata kunci yang tidak tersedia | Pesan kursus tidak ditemukan | Pesan ditampilkan | Berhasil |
| 5 | Membuka daftar kursus tanpa kata kunci | Semua kursus ditampilkan | 21 kursus tersedia | Berhasil |
| 6 | Membuka daftar dengan semua status | Semua status kursus ditampilkan | Sesuai | Berhasil |
| 7 | Memilih filter status Open | Hanya kursus berstatus Open ditampilkan | Belum diuji | Belum diuji |
| 8 | Memilih filter status Closed | Hanya kursus berstatus Closed ditampilkan | Belum diuji | Belum diuji |
| 9 | Memilih filter status Draft | Hanya kursus berstatus Draft ditampilkan | Belum diuji | Belum diuji |
| 10 | Membuka halaman pertama | Maksimal 10 kursus ditampilkan | Berhasil | Berhasil |
| 11 | Berpindah ke halaman kedua | Kursus berikutnya ditampilkan | Berhasil | Berhasil |
| 12 | Mempertahankan kata kunci saat berpindah halaman | Parameter pencarian tetap terbawa | `q=a&page=2` | Berhasil |
| 13 | Menguji pencarian tanpa JavaScript | Pencarian tetap berjalan | Berhasil | Berhasil |
| 14 | Menguji pagination tanpa JavaScript | Pagination tetap berjalan | Berhasil | Berhasil |

**Catatan:** Skenario yang belum diuji akan diperbarui setelah pengujian dilakukan.