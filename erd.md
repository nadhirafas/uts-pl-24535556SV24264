# ERD: Peminjaman Buku

Fitur ini menambah satu tabel, `loans`, yang hanya menyimpan **pinjaman yang sedang aktif**. Saat buku dikembalikan, barisnya dihapus (riwayat termasuk out of scope, lihat `PRD.md`).

```mermaid
erDiagram
    USERS ||--o{ LOANS : "meminjam (maks 3 aktif)"
    BOOKS ||--o| LOANS : "sedang dipinjam (maks 1)"

    USERS {
        bigint id PK
        string name
        string email UK
    }
    BOOKS {
        bigint id PK
        string title
        string author
        smallint year
    }
    LOANS {
        bigint id PK
        bigint user_id FK
        bigint book_id FK, UK
        timestamp borrowed_at
        timestamp due_at
        timestamp created_at
        timestamp updated_at
    }
```

## Tabel `loans`

| Kolom | Tipe | Null | Aturan |
|-------|------|------|--------|
| `id` | bigint, PK | tidak | |
| `user_id` | bigint | tidak | FK ke `users.id`, hapus pengguna menghapus pinjamannya |
| `book_id` | bigint | tidak | FK ke `books.id`, **UNIQUE**, hapus buku menghapus pinjamannya |
| `borrowed_at` | timestamp | tidak | waktu pinjam |
| `due_at` | timestamp | tidak | batas kembali (7 hari setelah `borrowed_at`) |
| `created_at`, `updated_at` | timestamp | ya | bawaan Laravel |

## Relasi
- Satu `user` punya banyak `loans` (0 sampai 3 menurut aturan aplikasi).
- Satu `book` punya paling banyak satu `loans` (dijamin database lewat UNIQUE).

## Aturan: di database atau di aplikasi
| Aturan | Ditegakkan di | Cara |
|--------|---------------|------|
| Satu buku hanya satu peminjam aktif | **Database** | `UNIQUE(book_id)`; pelanggaran menjadi 409 |
| Pinjaman harus punya peminjam dan buku yang nyata | **Database** | foreign key `user_id` dan `book_id` |
| Waktu pinjam dan jatuh tempo wajib ada | **Database** | kolom `NOT NULL` |
| Maksimal 3 pinjaman aktif per anggota | Aplikasi | dihitung di controller dalam transaksi (database tidak bisa menghitung baris per pengguna lewat constraint sederhana) |
| Jatuh tempo = 7 hari | Aplikasi | dihitung di controller |
