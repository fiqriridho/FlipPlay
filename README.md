# FlipPlay

Aplikasi web katalog dan manajemen konten film/anime (**FlipPlay**) berbasis arsitektur REST API (Laravel) dan frontend JavaScript murni.

## Teknologi yang Digunakan
- **Backend**: Laravel, PHP 8.3+, MySQL, `php-open-source-saver/jwt-auth`
- **Frontend**: HTML, CSS, JavaScript (Fetch API)
- **Pengujian API**: Postman

## Struktur Folder
```text
modul_4/
├── backend/       # REST API Laravel (Auth JWT, RBAC, CRUD Media, File Storage, CORS)
├── frontend/      # Antarmuka web statis (HTML/CSS/JS murni)
└── README.md      # Dokumentasi utama proyek & endpoint API
```

## Cara Instalasi & Menjalankan

### 1. Backend (`backend/`)
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Server backend berjalan pada port `8000` (`127.0.0.1:8000`).

> Catatan jika folder baru dipindahkan: hapus junction `backend/public/storage` yang mengarah ke path lama lalu jalankan ulang `php artisan storage:link` di dalam `backend/`.

### 2. Frontend (`frontend/`)
Buka folder `frontend/` menggunakan **Live Server** (default port `5500`) atau server statis lokal lain. Pastikan origin frontend sudah terdaftar di `backend/config/cors.php` pada bagian `allowed_origins`.

## Akun Demo
| Role | Email | Password | Keterangan |
| --- | --- | --- | --- |
| `creator` | `creator@gmail.com` | `123456` | Dibuat otomatis oleh `CreatorSeeder` (akses penuh Creator Studio) |
| `user` | Registrasi via `/api/auth/register` atau `fiqri@gmail.com` | — | Default role `user` (tidak punya akses Creator Studio) |

## Dokumentasi Endpoint API
| Method | Endpoint | Auth | Role | Deskripsi |
| --- | --- | --- | --- | --- |
| `POST` | `/api/auth/register` | Tidak | Public | Mendaftarkan akun baru (role otomatis `user`) |
| `POST` | `/api/auth/login` | Tidak | Public | Login dan mendapatkan token JWT |
| `GET` | `/api/auth/me` | Ya (Bearer) | `user`, `creator` | Menampilkan profil pengguna aktif |
| `POST` | `/api/auth/logout` | Ya (Bearer) | `user`, `creator` | Mengakhiri sesi dan mem-blacklist token JWT |
| `GET` | `/api/media` | Tidak | Public | Menampilkan daftar media dengan pagination (`?title=`, `?type=`) |
| `GET` | `/api/media/{id}` | Tidak | Public | Menampilkan detail satu media beserta relasi kolektor |
| `POST` | `/api/media` | Ya (Bearer) | `creator` | Menambah media baru (mendukung `FormData` upload `file_path`) |
| `PATCH` | `/api/media/{id}` | Ya (Bearer) | `creator` | Mengubah data media (gunakan `POST` + `_method=PATCH` saat upload file) |
| `DELETE` | `/api/media/{id}` | Ya (Bearer) | `creator` | Menghapus media beserta file gambarnya dari storage |
| `GET` | `/api/users/{id}` | Ya (Bearer) | `user`, `creator` | Menampilkan profil pengguna beserta koleksi media |
| `POST` | `/api/users/{user}/collection` | Ya (Bearer) | `user`, `creator` | Menambahkan media ke koleksi pengguna |
| `DELETE` | `/api/users/{user}/collection/{media}` | Ya (Bearer) | `user`, `creator` | Menghapus media dari koleksi pengguna |

## Postman Collection
Letakkan hasil export Postman Collection (`.json`) di root folder proyek ini agar mudah diakses saat pengujian.
