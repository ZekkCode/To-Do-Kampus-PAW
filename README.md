# To-Do Kampus (PHP + MySQL)

Fitur:

- Login dengan session, password BCRYPT.
- CRUD To-Do per user (isolasi data).
- CSRF token untuk POST (create/update/delete).
- Validasi backend (tanggal valid, catatan wajib).

## Struktur

```
/app
  config.php
  auth.php
  index.php
  login.php
  logout.php
  todo_list.php
  todo_create.php
  todo_edit.php
  todo_delete.php
  schema.sql
  seed.php
  partials/
    header.php
    footer.php
    nav_login_state.php
```

## Setup

1. Import schema:
   - Buka phpMyAdmin, jalankan isi file `schema.sql`.
2. Konfigurasi koneksi DB di `config.php` jika perlu.
3. Seed 3 user (opsional, jalankan via browser sekali):
   - Buka `http://localhost/app/seed.php`.
4. Akses aplikasi:
   - `http://localhost/app/` → redirect login.
   - Login pakai salah satu user (misal zakaria/password1).

## Catatan Keamanan

- session_regenerate_id(true) saat login.
- CSRF token di semua form POST.
- Prepared statements (PDO) untuk semua query.
- Ownership check di UPDATE/DELETE.
- Output escaped (helper `h()`).

## Acceptance Check

- A bisa login, tambah to-do, muncul di list A.
- B tidak melihat data A.
- Salah password → tetap di login + pesan error.
- Akses tanpa login → redirect ke login.
- CSRF salah/hilang → 403.
