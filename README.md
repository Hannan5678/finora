# 💰 Finora — Personal Finance Manager

Aplikasi manajemen keuangan pribadi berbasis web. Kelola pemasukan, pengeluaran, tabungan, dan target keuangan dalam satu tempat, lengkap dengan laporan visual.

## ✨ Fitur

**User**
- 🔐 Autentikasi (register, login, logout) dengan role
- 💸 Kelola transaksi (income & expense) — search, filter, sorting, pagination
- 🏷️ Kategori dengan warna otomatis
- 🏦 Tabungan dengan progress bar
- 🎯 Financial goals dengan prioritas
- 📊 Laporan + grafik + filter periode custom
- 📄 Export laporan ke PDF & Excel

**Admin**
- 👑 Dashboard statistik seluruh sistem
- 👥 User management (kelola role & user)

## 🛠️ Tech Stack

- Backend: Laravel 12
- Database: MySQL
- Frontend: Blade, Tailwind CSS v4, JavaScript
- Chart: Chart.js
- Export: DomPDF, Laravel Excel

## 🚀 Cara Install

1. composer install
2. npm install
3. cp .env.example .env
4. php artisan key:generate
5. Buat database `finora` di MySQL, atur di `.env`
6. php artisan migrate --seed
7. php artisan serve  (+  npm run dev di terminal lain)
8. Buka http://localhost:8000

## 👤 Demo Account

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@finora.test | password123 |
| User | user@finora.test | password123 |

## 📝 Lisensi

Project pembelajaran — bebas digunakan.