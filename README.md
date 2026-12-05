# Retro Cassette Club

Aplikasi mixtape dengan style kaset retro, disini user bisa membuat kaset, isi lagu dari link YouTube, tulis catatan di label, dan putar lagunya lewat tape player.

**Stack:** PHP 8.2+ · Laravel 12 · Blade · Alpine.js · Tailwind CSS 3 · Vite · SQLite (default).
Fitur: autentikasi + profil, CRUD kaset dengan wizard (detail, tambah lagu, urutan & sisi, simpan), pengaturan urutan lagu dengan tombol naik/turun dan sisi A/B, tape player global, dan fitur teman (visibilitas `private` / `friends` / `public`).


Semua halaman nya dirender server-side dengan Blade, JavaScript dipakai untuk interaksi kecil (modal, preview live, tape player).

## Requirement

| Kebutuhan | Versi |
|---|---|
| PHP | ^8.2 (ext: pdo_sqlite, mbstring, openssl, tokenizer, xml, ctype, json) |
| Composer | 2.x |
| Node.js + npm | 20+ (hanya untuk build CSS/JS lewat Vite) |

## Lirik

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
app/Http/Controllers/LyricsController.php     endpoint JSON lirik untuk tape player
app/Support/Duration.php                      format durasi (detik → m:ss)
app/Policies/CassettePolicy.php               pemilik boleh edit/hapus; privat hanya pemilik, publik semua user login
resources/views/
  components/layouts/{base,app,guest}.blade.php
  components/{field,cassette-svg,cassette-card,badge,brand,site-header,player-bar}.blade.php
  cassettes/{index,show,form}.blade.php       rak, tape player, form buat/edit
  friends/{index,shelf}.blade.php             daftar teman dan rak teman
  auth/*.blade.php  profile/edit.blade.php  welcome.blade.php
resources/js/
  app.js  tape-player.js (store pemutar global)  cassette-form.js (wizard)
  navigation.js (pindah halaman tanpa putus musik)  prefs.js  landing.js
```

## Test

```bash
composer test
```
