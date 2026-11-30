# Daftar Tugas

Aplikasi web sederhana dengan Laravel dan SQLite.

## Fitur
- Daftar akun, login, dan logout
- Tambah, edit, hapus, dan tandai tugas selesai
- Deadline dan peringatan terlambat
- Filter tugas
- Mode gelap

## Menjalankan
    composer install
    cp -n .env.example .env
    grep -q "^APP_KEY=base64" .env || php artisan key:generate
    php artisan migrate
    php artisan serve
