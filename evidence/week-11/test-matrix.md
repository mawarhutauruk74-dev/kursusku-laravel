# Test Matrix Praktikum 11
## Laravel CRUD Lanjutan - KursusKu

| No | Skenario Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|
| 1 | Menambahkan kursus dengan kode duplikat | Sistem menolak data | Isi setelah pengujian | Pending |
| 2 | Mengosongkan nama kursus | Sistem menampilkan validasi wajib diisi | Isi setelah pengujian | Pending |
| 3 | Mengisi nama kurang dari 3 karakter | Sistem menolak data | Isi setelah pengujian | Pending |
| 4 | Mengisi biaya -1000 | Sistem menolak data | Isi setelah pengujian | Pending |
| 5 | Mengisi biaya dengan huruf | Sistem menolak data | Isi setelah pengujian | Pending |
| 6 | Mengisi kuota 0 | Sistem menolak data | Isi setelah pengujian | Pending |
| 7 | Mengisi kuota 501 | Sistem menolak data | Isi setelah pengujian | Pending |
| 8 | Mengisi kuota 1 | Sistem menerima data | Isi setelah pengujian | Pending |
| 9 | Mengisi kuota 500 | Sistem menerima data | Isi setelah pengujian | Pending |
| 10 | Mengisi tanggal tidak valid | Sistem menolak data | Isi setelah pengujian | Pending |
| 11 | Mengisi status tidak valid | Sistem menolak data | Isi setelah pengujian | Pending |
| 12 | Mengedit tanpa mengubah kode sendiri | Sistem menerima perubahan | Isi setelah pengujian | Pending |
| 13 | Mengubah kode menjadi kode kursus lain | Sistem menolak perubahan | Isi setelah pengujian | Pending |
| 14 | Memperbarui kursus dengan data valid | Data berhasil diperbarui | Isi setelah pengujian | Pending |
| 15 | Menghapus kursus dummy | Data berhasil dihapus | Isi setelah pengujian | Pending |

## Kesimpulan

Pengujian dilakukan untuk memastikan fitur CRUD lanjutan pada aplikasi KursusKu berjalan sesuai kebutuhan. Pengujian mencakup validasi data, proses pembaruan, dan penghapusan kursus.