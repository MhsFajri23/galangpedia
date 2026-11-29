# Galangpedia

Folder utama proyek. Strukturnya mengikuti pbp-uas: satu folder aplikasi Laravel dan satu folder backend.

```
galangpedia/
├── galangpedia-web/        Aplikasi Laravel (setara mlbb-draft)
│   ├── /heroes             Hero Encyclopedia (daftar hero + detail skill)
│   └── /draft              Saran Draft Pick + Build Item
└── galangpedia-backend/    Setara mlbb-backend
    ├── python/             Service FastAPI (saran draft, item, build)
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
4. Buka `http://localhost:8000/heroes` dan `http://localhost:8000/draft`.

## Catatan
- `.venv` dibuat ulang setiap folder dipindah, karena menyimpan path lengkap.
- `.env` di `galangpedia-web` memakai MySQL (`DB_DATABASE=galangpedia`) dan `DRAFT_API_URL=http://127.0.0.1:8001`.
- Gambar hero ada di `galangpedia-web/public/img/heroes`, gambar skill di `.../img/skills`, gambar item di `.../img/items`.
