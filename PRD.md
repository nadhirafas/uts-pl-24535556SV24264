# PRD: Peminjaman Buku di Pustaka

## 1. Masalah
Pustaka sekarang hanya mencatat koleksi buku. Belum ada cara mencatat siapa yang sedang membawa sebuah buku, sehingga satu buku bisa dijanjikan ke dua orang dan satu orang bisa membawa pulang terlalu banyak buku.

## 2. Penggunanya siapa
Anggota perpustakaan kecil (misalnya teman sekelas atau komunitas) yang punya akun Pustaka. Akun dibuat pengelola lewat seeder; belum ada pendaftaran mandiri. Setiap anggota meminjam atas namanya sendiri.

## 3. Out of scope
- Riwayat peminjaman (buku yang sudah dikembalikan tidak disimpan).
- Denda keterlambatan, perpanjangan, reservasi atau antrean, dan pengingat jatuh tempo.
- Peran admin khusus dan pendaftaran akun mandiri.

## 4. Acceptance criteria
Aturan bisnis yang ditetapkan di sini: lama pinjam **7 hari**, maksimal **3 pinjaman aktif** per anggota, dan **satu buku hanya boleh dipinjam satu orang** pada satu waktu.

| No | Kriteria | Hasil yang diharapkan |
|----|----------|-----------------------|
| AC1 | Anggota yang login meminjam buku yang tersedia | 201; `due_at` tepat 7 hari setelah `borrowed_at` |
| AC2 | Anggota yang sudah punya 3 pinjaman aktif meminjam buku ke-4 | 422; tidak ada pinjaman baru tersimpan |
| AC3 | Buku yang sedang dipinjam siapa pun dipinjam lagi | 409; pinjaman lama tidak berubah |
| AC4 | Permintaan pinjam tanpa token | 401 |
| AC5 | Anggota melihat daftar pinjamannya | 200; hanya berisi pinjaman miliknya sendiri |
| AC6 | Anggota mengembalikan buku | Peminjam: 200 dan buku bisa dipinjam lagi. Anggota lain: 403 dan pinjaman tetap ada |

Jika permintaan melanggar AC2 dan AC3 sekaligus, AC2 (422) didahulukan.
