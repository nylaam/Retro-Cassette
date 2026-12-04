# Retro Cassette Club

Aplikasi mixtape dengan style kaset retro, disini user bisa membuat kaset, isi lagu dari YouTube, tulis catatan di label, dan putar lagunya lewat tape player.

**Stack:** PHP 8.2+ · Laravel 12 · Blade · Alpine.js · Tailwind CSS 3 · Vite · SQLite (default).
Fitur: autentikasi + profil, CRUD kaset, pencarian lagu YouTube, waiting list, pengaturan urutan lagu dan sisi A/B, tape player dengan lirik, serta fitur teman (visibilitas `private` / `friends` / `public`).

Tidak ada Inertia, Vue, atau Ziggy: semua halaman dirender server-side dengan Blade, JavaScript hanya dipakai untuk interaksi kecil (modal, preview live, tape player).

## Requirement

| Kebutuhan | Versi |
|---|---|
| PHP | ^8.2 (ext: pdo_sqlite, mbstring, openssl, tokenizer, xml, ctype, json) |
| Composer | 2.x |
| Node.js + npm | 20+ (hanya untuk build CSS/JS lewat Vite) |

## Konfigurasi opsional

| Env | Fungsi |
|---|---|
| `YOUTUBE_API_KEY` | Mengaktifkan pencarian lagu (YouTube Data API v3, tier gratis). Tanpa key, pencarian nonaktif tapi menempel URL/ID video YouTube tetap bisa. |

Lirik memakai [lyrics.ovh](https://lyrics.ovh) (tanpa key). Lirik tidak disimpan di database, hanya di-cache sementara.

## Instalasi

```bash
composer run setup      # install composer + npm, buat .env, key:generate, migrate, build asset
php artisan db:seed     # opsional: akun demo demo@retrovibe.test / password + 3 kaset contoh
composer run dev        # server, queue, log, dan vite sekaligus
```

Atau manual:

```bash
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
npm install && npm run build      # npm run dev untuk mode development
php artisan serve
```

## Struktur

```
app/Http/Controllers/CassetteController.php   CRUD kaset + lagu
app/Http/Controllers/FriendController.php     teman: kirim/terima/tolak, rak teman
app/Http/Controllers/{SongSearch,Lyrics}Controller.php   endpoint JSON untuk form dan tape player
app/Services/YouTubeSearch.php                pencarian lagu via YouTube Data API
app/Policies/CassettePolicy.php               pemilik boleh edit/hapus; privat hanya pemilik, publik semua user login
resources/views/
  components/layouts/{base,app,guest}.blade.php
  components/{field,cassette-svg}.blade.php
  cassettes/{index,show,form}.blade.php       rak, tape player, form buat/edit
  friends/{index,shelf}.blade.php             daftar teman dan rak teman
  auth/*.blade.php  profile/edit.blade.php  welcome.blade.php
resources/js/
  app.js  tape-player.js  cassette-form.js    komponen Alpine
```

## Test

```bash
composer test
```
