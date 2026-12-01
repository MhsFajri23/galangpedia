# Galangpedia

Folder utama proyek. Strukturnya mengikuti pbp-uas: satu folder aplikasi Laravel dan satu folder backend.

```
galangpedia/
├── galangpedia-web/        Aplikasi Laravel (setara mlbb-draft)
│   └── /draft              3 tab: Saran Draft Pick | Build Item | Hero Encyclopedia
│                           (/heroes dan /heroes/{id} otomatis diarahkan ke tab Hero Encyclopedia)
└── galangpedia-backend/    Setara mlbb-backend
    ├── python/             Service FastAPI (saran draft, item, build, ensiklopedia)
    └── sql/                Seed data hero (galangpedia_seed*.sql)
```

## Menjalankan

1. Nyalakan **MySQL** di XAMPP. Database: `galangpedia` (tabel heroes, skills, items, hero_traits, recommended_builds, dst.).
2. Terminal 1, service Python:
   ```
   cd galangpedia-backend\python
   python -m venv .venv
   .venv\Scripts\activate
   pip install -r requirements.txt
   copy .env.example .env        (lewati jika .env sudah ada, lalu isi DATABASE_URL)
   uvicorn main:app --host 127.0.0.1 --port 8001
   ```
   Cek `http://127.0.0.1:8001/health`, hasilnya harus `"source":"database"`.
3. Terminal 2, Laravel:
   ```
   cd galangpedia-web
   composer install
   copy .env.example .env        (lewati jika .env sudah ada)
   php artisan key:generate      (hanya untuk .env baru)
   php artisan config:clear
   php artisan serve
   ```
4. Buka `http://localhost:8000/draft`, lalu pilih tab **Hero Encyclopedia**.

## Catatan
- `.venv` dibuat ulang setiap folder dipindah, karena menyimpan path lengkap.
- `.env` di `galangpedia-web` memakai MySQL (`DB_DATABASE=galangpedia`) dan `DRAFT_API_URL=http://127.0.0.1:8001`.
- Gambar hero ada di `galangpedia-web/public/img/heroes`, gambar skill di `.../img/skills`, gambar item di `.../img/items`.
- Data Hero Encyclopedia dibaca oleh service Python (bukan oleh PHP), jadi tab ini tidak butuh ekstensi `pdo_mysql` di PHP.
  Kalau `.env` Laravel memakai `SESSION_DRIVER=database` atau `CACHE_STORE=database` dengan MySQL, aktifkan `extension=pdo_mysql`
  di `php.ini`, atau ganti keduanya menjadi `file`.
- `HeroController` dan view `resources/views/heroes/*` versi lama tetap ada di folder, tetapi tidak dipakai lagi oleh route.

## Joki Rank + Midtrans (sandbox)
1. Jalankan `joki_schema.sql` di phpMyAdmin (database `molepedia`). Tabel joki lama dihapus dan dibuat ulang (aman, masih kosong).
2. Daftar di https://dashboard.sandbox.midtrans.com, lalu salin Server Key dan Client Key (Settings > Access Keys) ke `galangpedia-web/.env`:
   ```
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxx
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxx
   MIDTRANS_IS_PRODUCTION=false
   ```
   Lalu `php artisan config:clear`.
3. Buka `http://localhost:8000/joki` (atau tab **Joki Rank** di /draft). Pesanan wajib login ke website.
4. Admin mengelola pesanan di `/admin/joki`.
5. Webhook (opsional): Midtrans Dashboard > Settings > Payment > Notification URL = `https://<domain-publik>/midtrans/notification`.
   Di localhost tidak perlu: status otomatis dicek ke Midtrans saat popup ditutup dan saat halaman pesanan dibuka.
