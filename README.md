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
cp .env.example .env   # sesuaikan DB_DATABASE / DB_USERNAME / DB_PASSWORD (MySQL), buat database `modul_4` terlebih dahulu
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Server backend berjalan pada port `8000` (`127.0.0.1:8000`).

> Catatan jika folder baru dipindahkan: hapus junction `backend/public/storage` yang mengarah ke path lama lalu jalankan ulang `php artisan storage:link` di dalam `backend/`.

### 2. Frontend (`frontend/`)
Jalankan folder `frontend/` menggunakan server statis lokal pada port `3000` (misalnya `localhost:3000` atau `127.0.0.1:3000`, sesuai origin yang terdaftar di `backend/config/cors.php`). Jika menggunakan port lain (seperti Live Server port `5500`), tambahkan origin tersebut ke `allowed_origins` di `backend/config/cors.php` lalu jalankan `php artisan config:clear`.

## Daftar Fitur & Cara Penggunaan
1. **Autentikasi JWT (`register.html`, `login.html`)**
   - Register: buka halaman **Register**, isi nama, email, password (minimal 6 karakter), dan konfirmasi password. Akun baru otomatis mendapat role `user`.
   - Login: masuk dengan akun terdaftar atau akun demo di bawah. Token JWT, role, nama, dan ID user disimpan di `localStorage`.
   - Logout: klik tombol **Logout** di navbar untuk memanggil `POST /api/auth/logout` (mem-blacklist token di server) dan menghapus sesi di browser.
   - Penanganan sesi kedaluwarsa (`401`): otomatis mengosongkan sesi dan mengarahkan kembali ke `login.html`.
2. **Katalog Media (`index.html`)**
   - Menampilkan daftar film/anime dari `GET /api/media` lengkap dengan cover (`file_url`), loading state, dan pagination.
   - Gunakan kolom pencarian untuk filter berdasarkan judul, atau tombol filter **Semua / Film / Anime**.
3. **Koleksi Saya (`collection.html`)**
   - Setelah login, tombol **`+ Koleksi`** muncul pada setiap kartu media di halaman katalog dan menu **Koleksi Saya** muncul di navbar.
   - Klik **`+ Koleksi`** untuk menambahkan media ke koleksi (`POST /api/users/{user}/collection`). Media duplikat akan ditolak dengan peringatan (`409`).
   - Buka **Koleksi Saya** untuk melihat daftar media tersimpan dan menghapus item (`DELETE /api/users/{user}/collection/{media}`) dengan konfirmasi.
4. **Creator Studio (`creator.html`)**
   - Khusus pengguna dengan role `creator`. Menu disembunyikan untuk guest/`user` dan halaman memiliki route guard yang mengarahkan ke `login.html`.
   - Mendukung tambah media (`POST /api/media`), ubah media (`POST` + `_method=PATCH`), upload/ganti cover via `FormData` dengan preview gambar, validasi error per field (`422`), dan hapus media (`DELETE /api/media/{id}`).

## Akun Demo
| Role | Email | Password | Keterangan |
| --- | --- | --- | --- |
| `creator` | `creator@gmail.com` | `123456` | Dibuat otomatis oleh `CreatorSeeder` (akses penuh Creator Studio) |
| `user` | `fiqri@gmail.com` | `123456` | Dibuat oleh `DatabaseSeeder` (tidak punya akses Creator Studio) |
| `user` | Registrasi via `/api/auth/register` | sesuai input (min. 6 karakter) | Default role `user` |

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
File: `Web-D4.postman_collection.json` (37 request dengan test script).

**Cara pakai**
1. Jalankan backend (`php artisan serve`, port `8000`) dengan database sudah di-seed.
2. Postman → **Import** → pilih `Web-D4.postman_collection.json`.
3. Variabel collection sudah terisi: `web` (`http://127.0.0.1:8000/api`), `user_email`, `creator_email`, `password`, `seed_media_id`. Ubah di tab **Variables** bila perlu.
4. Jalankan folder berurutan dari atas: **Auth** → **Public** → **User** → **Creator** → **Session** (atau **Run collection**).
   - `Login User` dan `Login Creator` menyimpan token ke `token_user` / `token_creator` otomatis; folder User dan Creator memakai token masing-masing.
   - `user_id`, `creator_id`, `media_id` diisi otomatis oleh test script.
   - Request **Create Media (Upload Cover, form-data)**: pilih file gambar pada field `file_path` sebelum dikirim.
   - **Session** (Logout) dijalankan paling akhir karena token user di-blacklist.

| Folder | Isi |
| --- | --- |
| Auth | Register, validasi 422, login user/creator, login gagal 401, `me`, `me` tanpa token 401 |
| Public | Daftar media, pagination, filter `title`, filter `type`, detail media, 404 |
| User | Detail user, akses user lain 403, tambah koleksi (201/409/422/403), hapus koleksi (200/404) |
| Creator | Create (JSON & upload), validasi 422, role `user` 403, tanpa token 401, update, detail kolektor, delete (200/404) |
| Session | Logout dan `me` setelah logout 401 |