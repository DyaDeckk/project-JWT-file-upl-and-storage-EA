# Laravel + JWT Auth + File Upload + File Storage

Paket ini berisi file kode yang di-overlay ke project Laravel 12 baru.

## Persyaratan
PHP >= 8.2, Composer, ekstensi PHP: mbstring, openssl, pdo_sqlite (atau pdo_mysql), fileinfo.

## Langkah instalasi (Windows PowerShell / terminal VS Code)

```bash
# 1. Buat project Laravel baru
composer create-project laravel/laravel laravel-jwt-upload
cd laravel-jwt-upload

# 2. Install paket JWT
composer require php-open-source-saver/jwt-auth
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret

# 3. Salin isi folder zip ini (app, bootstrap, config, database, routes, api-tests.http)
#    ke folder laravel-jwt-upload, pilih "Replace" kalau ditanya.
#    (bootstrap/app.php dan config/auth.php akan menimpa file bawaan - memang disengaja)

# 4. Migrasi database & jalankan
php artisan migrate
php artisan serve
```

API berjalan di http://127.0.0.1:8000/api

## Endpoint

| Method | URL | Auth | Keterangan |
|---|---|---|---|
| POST | /api/auth/register | - | name, email, password, password_confirmation |
| POST | /api/auth/login | - | email, password -> access_token |
| GET | /api/auth/me | Bearer | profil user |
| POST | /api/auth/refresh | Bearer | token baru |
| POST | /api/auth/logout | Bearer | token di-blacklist |
| GET | /api/files | Bearer | list file milik sendiri (paginate) |
| POST | /api/files | Bearer | upload, form-data field `file` (maks 5 MB) |
| GET | /api/files/{id} | Bearer | metadata file |
| GET | /api/files/{id}/download | Bearer | download file |
| DELETE | /api/files/{id} | Bearer | hapus file |

Header wajib: `Accept: application/json` dan `Authorization: Bearer <token>`.

Test cepat: buka `api-tests.http` di VS Code (extension REST Client) atau pakai Postman.

## Catatan
- File disimpan di disk `local` (private): `storage/app/private/uploads/{user_id}/`, nama acak, hanya bisa diakses pemilik lewat endpoint download.
- Ubah batas ukuran/tipe file di `FileController@store`.
- Ubah masa berlaku token lewat `JWT_TTL` (menit) di `.env`.
- Kalau pakai MySQL, atur DB_* di `.env` sebelum `php artisan migrate`.
