# Plan: Fitur Peminjaman Buku

Dokumen yang sudah ada sebelum rencana ini ditulis (masing-masing satu commit): `PRD.md`, `erd.md` beserta migrasi `loans`, dan `openapi.yaml`.

Tiap langkah di bawah menjadi **satu commit** dan bisa diperiksa selesai atau gagal tanpa membuka langkah lain. Perintah uji dijalankan dari folder `backend/`.

## Langkah 1: Tes merah untuk AC2 (pinjaman ke-4 ditolak 422)
- **Pekerjaan:** tulis `LoanLimitTest`; belum ada kode fiturnya.
- **Selesai bila:** `php artisan test --filter=LoanLimitTest` **gagal** (merah) karena endpoint belum ada.
- **Commit:** `test: tulis tes batas 3 pinjaman aktif (merah)`

## Langkah 2: Endpoint pinjam buku
- **Pekerjaan:** model `Loan`, `POST /api/books/{book}/loans`, aturan maksimal 3 pinjaman aktif, jatuh tempo 7 hari; tambah `LoanCreateTest` (AC1 dan AC4).
- **Selesai bila:** `LoanLimitTest` dan `LoanCreateTest` **hijau** tanpa mengubah `LoanLimitTest`.
- **Commit:** `feat: endpoint pinjam buku dengan batas 3 pinjaman aktif`

## Langkah 3: Tolak buku yang sedang dipinjam
- **Pekerjaan:** tangkap pelanggaran `UNIQUE(book_id)` menjadi respons 409 (AC3); tambah `LoanConflictTest`.
- **Selesai bila:** `LoanConflictTest` hijau dan tabel `loans` tetap berisi satu baris.
- **Commit:** `feat: tolak pinjaman buku yang sedang dipinjam (409)`

## Langkah 4: Daftar pinjaman milik sendiri
- **Pekerjaan:** `GET /api/loans` yang hanya memuat pinjaman pengguna yang login (AC5); tambah `LoanListTest`.
- **Selesai bila:** `LoanListTest` hijau.
- **Commit:** `feat: daftar pinjaman milik pengguna`

## Langkah 5: Kembalikan buku
- **Pekerjaan:** `DELETE /api/loans/{loan}`; hanya peminjam yang boleh, orang lain 403 (AC6); tambah `LoanReturnTest`.
- **Selesai bila:** `LoanReturnTest` hijau (200 oleh peminjam, 403 oleh orang lain, buku bisa dipinjam lagi).
- **Commit:** `feat: kembalikan buku (hanya peminjam)`

## Langkah 6: Tombol di frontend dan jalan lewat Docker Compose
- **Pekerjaan:** tombol Pinjam dan Kembalikan, keterangan jatuh tempo, serta pesan galat pada halaman buku.
- **Selesai bila:** setelah `docker compose up -d --build`, di `http://localhost:8080` tombol Pinjam menampilkan "Dipinjam sampai ...", pinjaman ke-4 menampilkan pesan batas, dan Kembalikan memulihkan tombol Pinjam.
- **Commit:** `feat(frontend): tombol pinjam dan kembalikan buku`
