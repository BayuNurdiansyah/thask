# Thask

Aplikasi manajemen task dan proyek berbasis web yang dibangun untuk membantu pengelolaan pekerjaan klien secara terstruktur. Mulai dari pencatatan klien, pembuatan proyek, pembagian task, hingga pemantauan deadline — semuanya dalam satu tampilan yang bersih dan responsif.

---

## Tentang Aplikasi

Thask dirancang sebagai platform sederhana namun lengkap untuk mengelola alur kerja proyek. Pengguna dapat mendaftarkan klien, membuat proyek yang terhubung ke klien tersebut, lalu mengisi task-task di dalamnya beserta deadline dan jadwal meeting. Dashboard menampilkan ringkasan status proyek aktif dan task yang mendekati tenggat waktu.

**Fitur utama:**

| Modul | Keterangan |
|---|---|
| Autentikasi | Login, register, dan logout dengan session |
| Dashboard | Ringkasan proyek aktif dan deadline terdekat |
| Klien | Tambah, edit, hapus, dan lihat detail klien beserta proyeknya |
| Proyek | Manajemen proyek per klien lengkap dengan status dan deadline |
| Task | Checklist task per proyek, toggle selesai, deadline, jadwal meeting |
| Catatan | Catatan bebas per proyek |
| Semua Task | Halaman lintas proyek dengan filter klien, proyek, status, dan pencarian |

---

## Tech Stack

```
Backend      PHP 8.4 · CodeIgniter 4.7.3
Frontend     Tailwind CSS v4 · Vanilla JS
Database     MySQL
Templating   CodeIgniter Views (PHP native)
Auth         Session-based · password_hash / password_verify
Build Tool   @tailwindcss/cli
```

---

## Cara Install

**Prasyarat:** PHP 8.1+, Composer, MySQL, Node.js

**1. Clone repositori**

```bash
git clone https://github.com/BayuNurdiansyah/thask.git
cd thask
```

**2. Install dependensi PHP**

```bash
composer install
```

**3. Salin file environment**

```bash
cp env .env
```

**4. Konfigurasi `.env`**

Buka file `.env` dan sesuaikan bagian berikut:

```
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = db_thask
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

**5. Buat database**

Buat database baru di MySQL dengan nama `db_thask`, lalu jalankan migrasi:

```bash
php spark migrate
```

**6. (Opsional) Isi data awal**

```bash
php spark db:seed MainSeeder
```

**7. Jalankan server**

```bash
php spark serve
```

Akses aplikasi di `http://localhost:8080`

---

## Cara Login

Setelah menjalankan seeder, gunakan akun berikut untuk masuk:

```
Email     : bayu@thask.dev
Password  : password123
```

Atau daftar akun baru melalui halaman `/register`.

---

## Build CSS (jika ada perubahan tampilan)

```bash
npm install
npm run build
```

---

## Struktur Folder Utama

```
app/
  Controllers/    AuthController, DashboardController, ClientController,
                  ProjectController, TaskController, NoteController
  Models/         UserModel, ClientModel, ProjectModel, TaskModel, NoteModel
  Views/          auth/, dashboard/, clients/, projects/, tasks/, layouts/
  Database/       Migrations/, Seeds/
  Filters/        AuthFilter.php
public/
  css/            output.css (hasil build Tailwind)
```
