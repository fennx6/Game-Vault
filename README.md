# Game Vault

Website koleksi game berbasis Laravel dengan database MySQL dan styling Tailwind CSS. Fitur utama yang tersedia:

- Lihat daftar game
- Tambah game
- Edit data game
- Hapus game

Field data game:

- Nama
- Genre
- Platform
- Rating

## Stack

- Backend: Laravel
- Frontend: Blade + Tailwind CSS + Vite
- Database: MySQL

## Konfigurasi database

Template `.env` sudah diarahkan ke MySQL dengan nilai default berikut:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=game_vault
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nilainya jika konfigurasi MySQL lokal Anda berbeda.

## Menjalankan project

1. Pastikan server MySQL aktif.
2. Buat database bernama `game_vault`.
3. Jalankan migrasi:

```bash
php artisan migrate
```

4. Jalankan server Laravel:

```bash
php artisan serve
```

5. Jalankan Vite untuk mode development:

```bash
npm run dev
```

6. Buka aplikasi di browser melalui URL yang diberikan `php artisan serve`.

## Catatan verifikasi

Perintah berikut sudah berhasil diverifikasi di workspace ini:

- `php artisan route:list`
- `npm install`
- `npm run build`

Migrasi belum bisa dijalankan penuh di environment ini karena MySQL lokal di `127.0.0.1:3306` belum aktif.
