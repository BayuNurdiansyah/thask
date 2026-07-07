# Tutorial Pembuatan Aplikasi Thask — CodeIgniter 4 + Tailwind CSS v4

> Aplikasi manajemen task personal untuk developer. Stack: PHP 8.4, CodeIgniter 4.7, MySQL, Tailwind CSS v4, Node.js.

---

## Daftar Isi

1. [Persiapan & Setup Awal](#1-persiapan--setup-awal)
2. [Konfigurasi Database & Migrasi](#2-konfigurasi-database--migrasi)
3. [Seeder — Data Dummy](#3-seeder--data-dummy)
4. [Auth — Filter, Controller & Register](#4-auth--filter--controller)
5. [Layout Utama & CSS Tailwind](#5-layout-utama--css-tailwind)
6. [Dashboard](#6-dashboard)
7. [Fitur Klien](#7-fitur-klien)
8. [Fitur Proyek](#8-fitur-proyek)
9. [Fitur Task](#9-fitur-task)
10. [Fitur Catatan](#10-fitur-catatan)
11. [Git & Push ke GitHub](#11-git--push-ke-github)

---

## 1. Persiapan & Setup Awal

### 1.1 Install CodeIgniter 4 via Composer

```bash
composer create-project codeigniter4/appstarter thask
cd thask
```

### 1.2 Buat Database

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_thask CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 1.3 Konfigurasi `.env`

Salin file `.env.example` menjadi `.env`, lalu isi seperti berikut:

```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080'

database.default.hostname = localhost
database.default.database = db_thask
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port     = 3306
```

### 1.4 Hilangkan `index.php` dari URL

Edit **`app/Config/App.php`**, cari baris `$indexPage` dan ubah menjadi:

```php
public string $indexPage = '';
```

### 1.5 Setup Tailwind CSS v4

```bash
npm init -y
npm install -D tailwindcss @tailwindcss/cli @tailwindcss/forms
```

Edit **`package.json`** — ubah bagian `scripts`:

```json
{
  "name": "thask",
  "version": "1.0.0",
  "scripts": {
    "build": "tailwindcss -i ./public/css/app.css -o ./public/css/output.css --minify",
    "dev": "tailwindcss -i ./public/css/app.css -o ./public/css/output.css --watch"
  },
  "devDependencies": {
    "@tailwindcss/cli": "^4.3.2",
    "@tailwindcss/forms": "^0.5.11",
    "tailwindcss": "^4.3.2"
  }
}
```

Buat file **`public/css/app.css`**:

```css
@import "tailwindcss";

@custom-variant dark (&:where(.dark, .dark *));

@theme {
  --color-primary:       #2962FF;
  --color-primary-dark:  #1a3fb5;
  --color-primary-light: #e8eeff;
  --color-secondary:     #00C853;
  --color-accent-yellow: #FFD600;
  --color-accent-red:    #D32F2F;
  --font-sans: 'Inter', sans-serif;
}
```

---

## 2. Konfigurasi Database & Migrasi

### 2.1 Migration: Users

Buat file **`app/Database/Migrations/2024-01-01-000001_CreateUsersTable.php`**:

```php
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
```

### 2.2 Migration: Clients

Buat file **`app/Database/Migrations/2024-01-01-000002_CreateClientsTable.php`**:

```php
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClientsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'company'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('clients');
    }

    public function down()
    {
        $this->forge->dropTable('clients');
    }
}
```

### 2.3 Migration: Projects

Buat file **`app/Database/Migrations/2024-01-01-000003_CreateProjectsTable.php`**:

```php
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProjectsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'client_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'description' => ['type' => 'TEXT', 'null' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['active', 'done', 'on_hold'], 'default' => 'active'],
            'deadline'    => ['type' => 'DATE', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('client_id', 'clients', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('projects');
    }

    public function down()
    {
        $this->forge->dropTable('projects');
    }
}
```

### 2.4 Migration: Tasks

Buat file **`app/Database/Migrations/2024-01-01-000004_CreateTasksTable.php`**:

```php
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTasksTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 200],
            'is_done'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'deadline'   => ['type' => 'DATE', 'null' => true],
            'meeting_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('tasks');
    }

    public function down()
    {
        $this->forge->dropTable('tasks');
    }
}
```

### 2.5 Migration: Notes

Buat file **`app/Database/Migrations/2024-01-01-000005_CreateNotesTable.php`**:

```php
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNotesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'content'    => ['type' => 'TEXT'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notes');
    }

    public function down()
    {
        $this->forge->dropTable('notes');
    }
}
```

### 2.6 Jalankan Migrasi

```bash
php spark migrate
```

---

## 3. Seeder — Data Dummy

Buat file **`app/Database/Seeds/MainSeeder.php`**:

```php
<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // ── User ────────────────────────────────────────────────────────────
        $this->db->table('users')->insert([
            'name'       => 'Ahmad Bayu',
            'email'      => 'bayu@thask.dev',
            'password'   => password_hash('password123', PASSWORD_BCRYPT),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // ── Clients (Perguruan Tinggi) ────────────────────────────────────
        $clientsData = [
            ['name' => 'UM Palembang',        'company' => 'Universitas Muhammadiyah Palembang',        'email' => 'it@um-palembang.ac.id',   'phone' => '0711-512144'],
            ['name' => 'UM Cirebon',           'company' => 'Universitas Muhammadiyah Cirebon',           'email' => 'it@umc.ac.id',             'phone' => '0231-209490'],
            ['name' => 'UNIMAR',               'company' => 'Universitas Maritim Raja Ali Haji',           'email' => 'it@umrah.ac.id',           'phone' => '0771-4500099'],
            ['name' => 'Unmuh Bangka Belitung','company' => 'Universitas Muhammadiyah Bangka Belitung',   'email' => 'it@unmuhbabel.ac.id',      'phone' => '0717-422145'],
            ['name' => 'UM Pringsewu Lampung', 'company' => 'Universitas Muhammadiyah Pringsewu Lampung', 'email' => 'it@umpri.ac.id',           'phone' => '0729-22401'],
            ['name' => 'ITESA',                'company' => 'Institut Teknologi dan Sains Nahdlatul Ulama','email' => 'it@itesa.ac.id',           'phone' => '024-8316921'],
            ['name' => 'ITNY',                 'company' => 'Institut Teknologi Nasional Yogyakarta',      'email' => 'it@itny.ac.id',            'phone' => '0274-623310'],
            ['name' => 'UM Tangerang',         'company' => 'Universitas Muhammadiyah Tangerang',         'email' => 'it@umt.ac.id',             'phone' => '021-5537198'],
        ];

        $clientIds = [];
        foreach ($clientsData as $c) {
            $this->db->table('clients')->insert(array_merge($c, ['created_at' => $now, 'updated_at' => $now]));
            $clientIds[] = $this->db->insertID();
        }

        // ── Project pool (SIMAKAD wajib ada, sisanya random) ─────────────
        $allProjects = ['PENMARU','ADMIN-PENMARU','SIM-KEUANGAN','PAYROLL','SIM-SDM','SIM-MAHASISWA','SIM-DOSEN'];
        $statuses    = ['active','active','active','on_hold','done'];
        $descriptions = [
            'SIMAKAD'       => 'Sistem Informasi Akademik terintegrasi untuk manajemen data akademik mahasiswa.',
            'PENMARU'       => 'Sistem Penerimaan Mahasiswa Baru berbasis web untuk seleksi dan registrasi online.',
            'ADMIN-PENMARU' => 'Panel administrasi back-office untuk pengelolaan proses penerimaan mahasiswa.',
            'SIM-KEUANGAN'  => 'Sistem Informasi Keuangan untuk manajemen anggaran, pembayaran, dan laporan keuangan.',
            'PAYROLL'       => 'Sistem penggajian otomatis untuk dosen dan tenaga kependidikan.',
            'SIM-SDM'       => 'Sistem Informasi SDM untuk manajemen kepegawaian dan rekrutmen.',
            'SIM-MAHASISWA' => 'Portal mahasiswa untuk akses informasi akademik, nilai, dan transkrip.',
            'SIM-DOSEN'     => 'Portal dosen untuk manajemen mengajar, penelitian, dan pengabdian masyarakat.',
        ];

        $projectIds = [];
        foreach ($clientIds as $cid) {
            $pool = $allProjects;
            shuffle($pool);
            $picked = array_slice($pool, 0, rand(2, 4));
            $clientProjects = array_merge(['SIMAKAD'], $picked);

            foreach ($clientProjects as $pname) {
                $status   = $statuses[array_rand($statuses)];
                $deadline = date('Y-m-d', strtotime('+' . rand(7, 120) . ' days'));
                $this->db->table('projects')->insert([
                    'client_id'   => $cid,
                    'name'        => $pname,
                    'description' => $descriptions[$pname] ?? '',
                    'status'      => $status,
                    'deadline'    => $deadline,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
                $projectIds[] = ['id' => $this->db->insertID(), 'name' => $pname, 'status' => $status];
            }
        }

        // ── Tasks per project ─────────────────────────────────────────────
        $taskTemplates = [
            'SIMAKAD'       => ['Analisis kebutuhan sistem','Desain ERD dan skema database','Setup environment & repository','Coding modul KRS','Coding modul nilai','Coding modul transkrip','Integrasi SSO','UAT dengan stakeholder','Deployment ke server kampus','Dokumentasi teknis'],
            'PENMARU'       => ['Briefing kebutuhan klien','Desain alur pendaftaran online','Pembuatan form registrasi','Integrasi payment gateway','Modul seleksi berkas','Notifikasi email otomatis','Testing load sistem','Go-live & monitoring'],
            'ADMIN-PENMARU' => ['Setup panel administrasi','Modul verifikasi berkas','Laporan statistik pendaftar','Manajemen kuota prodi','Export data ke Excel','Review dan revisi klien'],
            'SIM-KEUANGAN'  => ['Mapping proses keuangan','Desain modul anggaran','Modul realisasi belanja','Laporan keuangan otomatis','Integrasi dengan SIMAKAD','Audit trail transaksi','Pelatihan operator keuangan'],
            'PAYROLL'       => ['Pengumpulan data kepegawaian','Konfigurasi komponen gaji','Integrasi absensi','Slip gaji otomatis PDF','Modul PPh 21','Testing multi-periode','Serah terima sistem'],
            'SIM-SDM'       => ['Pemetaan struktur organisasi','Modul rekrutmen online','Database kompetensi pegawai','Penilaian kinerja (SKP)','Modul cuti & absensi','Laporan SDM bulanan'],
            'SIM-MAHASISWA' => ['Desain portal mahasiswa','Integrasi data akademik','Modul KHS online','Tracking status kelulusan','Fitur notifikasi push','Testing UAT mahasiswa','Deployment & sosialisasi'],
            'SIM-DOSEN'     => ['Pendataan beban mengajar','Modul jurnal mengajar','Integrasi SISTER Dikti','Laporan BKD otomatis','Modul penelitian & PKM','Review akhir klien'],
        ];

        $defaultTasks = ['Kick-off meeting','Analisis kebutuhan','Desain sistem','Implementasi','Testing','Deployment','Serah terima'];

        foreach ($projectIds as $proj) {
            $tasks = $taskTemplates[$proj['name']] ?? $defaultTasks;
            $totalTasks = count($tasks);

            foreach ($tasks as $idx => $title) {
                $isDone   = ($proj['status'] === 'done') ? 1 : ($idx < intdiv($totalTasks, 2) ? 1 : 0);
                $deadline = date('Y-m-d', strtotime('+' . rand(3, 90) . ' days'));

                $meetingAt = null;
                if (rand(1, 10) <= 6) {
                    $meetingDate = date('Y-m-d', strtotime('+' . rand(1, 60) . ' days'));
                    $meetingHour = rand(8, 16);
                    $meetingMin  = ['00', '30'][rand(0, 1)];
                    $meetingAt   = "{$meetingDate} {$meetingHour}:{$meetingMin}:00";
                }

                $this->db->table('tasks')->insert([
                    'project_id' => $proj['id'],
                    'title'      => $title,
                    'is_done'    => $isDone,
                    'deadline'   => $deadline,
                    'meeting_at' => $meetingAt,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // ── Notes per project (random 1–3 notes) ─────────────────────────
        $noteTemplates = [
            'Klien minta tampilan mobile-friendly dan loading cepat.',
            'Deadline dipercepat karena jadwal wisuda mundur.',
            'Server klien menggunakan Ubuntu 22.04 + MySQL 8.0.',
            'Perlu koordinasi dengan tim IT kampus untuk akses database lama.',
            'Klien sudah setuju dengan mockup versi 2, lanjut coding.',
            'Perhatikan format NIM — berubah mulai angkatan 2024.',
            'SSO menggunakan Google Workspace institusi.',
            'Backup data lama sebelum migrasi wajib dilakukan.',
            'Tim klien ada 2 PIC: Pak Andi (IT) dan Bu Sari (Akademik).',
            'Deployment via cPanel, bukan VPS — perhatikan limitasi.',
        ];

        foreach ($projectIds as $proj) {
            $numNotes = rand(1, 3);
            $shuffled = $noteTemplates;
            shuffle($shuffled);
            for ($n = 0; $n < $numNotes; $n++) {
                $this->db->table('notes')->insert([
                    'project_id' => $proj['id'],
                    'content'    => $shuffled[$n],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
```

### Jalankan Seeder

```bash
php spark db:seed MainSeeder
```

> **Login:** `bayu@thask.dev` / `password123`

---

## 4. Auth — Filter & Controller

### 4.1 Daftarkan AuthFilter di `app/Config/Filters.php`

Tambahkan baris berikut di bagian `use` paling atas, lalu tambahkan ke array `$aliases`:

```php
// Tambahkan di bagian use
use App\Filters\AuthFilter;

// Tambahkan ke array $aliases
public array $aliases = [
    'auth' => AuthFilter::class,
    // ... bawaan CI tetap ada
];
```

### 4.2 Buat `app/Filters/AuthFilter.php`

```php
<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing
    }
}
```

### 4.3 Buat `app/Controllers/AuthController.php`

```php
<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function authenticate()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $model = new UserModel();
        $user  = $model->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id'    => $user['id'],
                'user_name'  => $user['name'],
                'user_email' => $user['email'],
            ]);
            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('error', 'Email atau password salah.')->withInput();
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
```

### 4.4 Buat `app/Models/UserModel.php`

```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['name', 'email', 'password'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'email'    => 'required|valid_email',
        'password' => 'required|min_length[6]',
    ];
}
```

### 4.5 Buat `app/Views/auth/login.php`

```php
<!DOCTYPE html>
<html lang="id" class="">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — Thask</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/output.css" />
  <script>
    (function(){
      const t = localStorage.getItem('thask-theme');
      if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
      }
    })();
  </script>
  <style>body{font-family:'Inter',sans-serif;}</style>
</head>
<body class="bg-slate-100 dark:bg-[#0D1117] min-h-screen flex items-center justify-center transition-colors">

<div class="w-full max-w-sm px-4">
  <!-- Logo -->
  <div class="flex items-center justify-center gap-2.5 mb-8">
    <div class="w-11 h-11 rounded-2xl bg-blue-600 flex items-center justify-center shadow-xl shadow-blue-600/30">
      <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
      </svg>
    </div>
    <div>
      <p class="text-slate-900 dark:text-white font-bold text-xl tracking-tight leading-none">Thask</p>
      <p class="text-blue-500 text-[10px] font-medium tracking-widest mt-0.5">TASK MANAGEMENT</p>
    </div>
  </div>

  <!-- Card -->
  <div class="bg-white dark:bg-[#161B22] rounded-2xl shadow-sm border border-slate-200 dark:border-[#30363D] p-8">
    <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-1">Selamat datang kembali</h2>
    <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">Masuk ke akun Thask Anda</p>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-xl px-4 py-3 text-sm mb-5">
        <?= esc(session()->getFlashdata('error')) ?>
      </div>
    <?php endif; ?>

    <form action="/login" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email</label>
        <input type="email" name="email" value="<?= old('email') ?>" required autocomplete="email"
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
          placeholder="anda@email.com" />
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Password</label>
        <input type="password" name="password" required autocomplete="current-password"
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
          placeholder="••••••••" />
      </div>
      <button type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-2.5 text-sm transition shadow-lg shadow-blue-600/20 mt-2">
        Masuk ke Thask
      </button>
    </form>
  </div>

  <div class="flex items-center justify-center gap-3 mt-5">
    <p class="text-slate-400 text-xs">Belum punya akun? <a href="/register" class="text-blue-500 hover:text-blue-600 font-medium">Daftar</a></p>
    <button onclick="(function(){const h=document.documentElement;const d=h.classList.toggle('dark');localStorage.setItem('thask-theme',d?'dark':'light');})()"
      class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
      </svg>
    </button>
  </div>
</div>

</body>
</html>
```

### 4.6 Tambah method `register()` & `save()` di `AuthController.php`

> **Sisipkan** dua method berikut ke dalam `AuthController`, sebelum method `logout()`.

```php
    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/register');
    }

    public function save()
    {
        $rules = [
            'name'             => 'required|min_length[2]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'email'            => ['is_unique' => 'Email sudah terdaftar.'],
            'password_confirm' => ['matches'   => 'Konfirmasi password tidak cocok.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $model = new UserModel();
        $model->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
        ]);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan masuk.');
    }
```

### 4.7 Tambah route register di `app/Config/Routes.php`

> **Sisipkan** dua baris route register di bagian Auth, sebelum route logout:

```php
// Auth
$routes->get('/login',    'AuthController::login');
$routes->post('/login',   'AuthController::authenticate');
$routes->get('/register', 'AuthController::register');   // ← tambah
$routes->post('/register','AuthController::save');        // ← tambah
$routes->get('/logout',   'AuthController::logout');
```

### 4.8 Update `app/Views/auth/login.php`

Tambahkan dua hal di file login yang sudah ada:

**a) Flash success** — sisipkan sebelum blok `getFlashdata('error')`:

```php
<?php if (session()->getFlashdata('success')): ?>
  <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 rounded-xl px-4 py-3 text-sm mb-5">
    <?= esc(session()->getFlashdata('success')) ?>
  </div>
<?php endif; ?>
```

**b) Link ke register** — ganti teks "Task & Project Management" di footer card menjadi:

```php
<p class="text-slate-400 text-xs">Belum punya akun? <a href="/register" class="text-blue-500 hover:text-blue-600 font-medium">Daftar</a></p>
```

### 4.9 Buat `app/Views/auth/register.php`

```php
<!DOCTYPE html>
<html lang="id" class="">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar Akun — Thask</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/output.css" />
  <script>
    (function(){
      const t = localStorage.getItem('thask-theme');
      if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
      }
    })();
  </script>
  <style>body{font-family:'Inter',sans-serif;}</style>
</head>
<body class="bg-slate-100 dark:bg-[#0D1117] min-h-screen flex items-center justify-center transition-colors">

<div class="w-full max-w-sm px-4">
  <!-- Logo -->
  <div class="flex items-center justify-center gap-2.5 mb-8">
    <div class="w-11 h-11 rounded-2xl bg-blue-600 flex items-center justify-center shadow-xl shadow-blue-600/30">
      <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
      </svg>
    </div>
    <div>
      <p class="text-slate-900 dark:text-white font-bold text-xl tracking-tight leading-none">Thask</p>
      <p class="text-blue-500 text-[10px] font-medium tracking-widest mt-0.5">TASK MANAGEMENT</p>
    </div>
  </div>

  <!-- Card -->
  <div class="bg-white dark:bg-[#161B22] rounded-2xl shadow-sm border border-slate-200 dark:border-[#30363D] p-8">
    <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-1">Buat akun baru</h2>
    <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">Mulai kelola task dan proyek Anda</p>

    <?php if ($errors = session()->getFlashdata('errors')): ?>
      <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-xl px-4 py-3 text-sm mb-5">
        <ul class="space-y-0.5 list-disc list-inside">
          <?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="/register" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nama Lengkap</label>
        <input type="text" name="name" value="<?= old('name') ?>" required autocomplete="name"
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
          placeholder="Nama Anda" />
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email</label>
        <input type="email" name="email" value="<?= old('email') ?>" required autocomplete="email"
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
          placeholder="anda@email.com" />
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Password</label>
        <input type="password" name="password" required autocomplete="new-password"
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
          placeholder="Min. 6 karakter" />
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Konfirmasi Password</label>
        <input type="password" name="password_confirm" required autocomplete="new-password"
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
          placeholder="Ulangi password" />
      </div>
      <button type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-2.5 text-sm transition shadow-lg shadow-blue-600/20 mt-2">
        Buat Akun
      </button>
    </form>
  </div>

  <div class="flex items-center justify-center gap-3 mt-5">
    <p class="text-slate-400 text-xs">Sudah punya akun? <a href="/login" class="text-blue-500 hover:text-blue-600 font-medium">Masuk di sini</a></p>
    <button onclick="(function(){const h=document.documentElement;const d=h.classList.toggle('dark');localStorage.setItem('thask-theme',d?'dark':'light');})()"
      class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
      </svg>
    </button>
  </div>
</div>

</body>
</html>
```

---

## 5. Layout Utama & CSS Tailwind

### 5.1 Buat `app/Views/layouts/main.php`

```php
<!DOCTYPE html>
<html lang="id" class="">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $title ?? 'Thask' ?> — Thask</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/output.css" />
  <script>
    (function(){
      const t = localStorage.getItem('thask-theme');
      if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
      }
    })();
  </script>
</head>
<body class="bg-slate-100 dark:bg-[#0D1117] text-slate-800 dark:text-slate-100 transition-colors duration-200" style="font-family:'Inter',sans-serif;">

<div class="flex min-h-screen">

  <!-- ====== SIDEBAR ====== -->
  <aside class="w-64 flex flex-col fixed inset-y-0 left-0 z-30
                bg-white dark:bg-[#0A0E1A]
                border-r border-slate-200 dark:border-white/5
                transition-colors duration-200">

    <!-- Logo -->
    <div class="px-5 pt-6 pb-5 border-b border-slate-100 dark:border-white/5">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-600/40 shrink-0">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
          </svg>
        </div>
        <div>
          <p class="text-slate-800 dark:text-white font-bold text-base tracking-tight leading-none">Thask</p>
          <p class="text-blue-500 dark:text-blue-400 text-[10px] font-semibold mt-0.5 tracking-wider uppercase">Task Management</p>
        </div>
      </div>
    </div>

    <!-- Nav -->
    <nav class="flex-1 px-3 py-4 overflow-y-auto">
      <p class="text-[10px] font-bold text-slate-400 dark:text-slate-600 uppercase tracking-widest px-3 mb-2">Menu</p>

      <?php
        $path = current_url(true)->getPath();
        $navItems = [
          ['href' => '/dashboard', 'label' => 'Dashboard', 'match' => '/dashboard',
           'icon'  => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
           'color' => 'from-blue-500 to-blue-700', 'glow' => 'shadow-blue-600/40'],
          ['href' => '/clients',   'label' => 'Klien',     'match' => '/clients',
           'icon'  => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
           'color' => 'from-violet-500 to-violet-700', 'glow' => 'shadow-violet-600/40'],
          ['href' => '/projects',  'label' => 'Proyek',    'match' => '/projects',
           'icon'  => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z',
           'color' => 'from-emerald-500 to-emerald-700', 'glow' => 'shadow-emerald-600/40'],
          ['href' => '/tasks',     'label' => 'Semua Task','match' => '/tasks',
           'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
           'color' => 'from-amber-500 to-amber-600', 'glow' => 'shadow-amber-500/40'],
        ];
      ?>

      <div class="space-y-0.5 mb-4">
        <?php foreach ($navItems as $item):
          $active = str_starts_with($path, $item['match']);
        ?>
          <a href="<?= $item['href'] ?>"
             class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150
                    <?= $active
                      ? 'bg-blue-50 dark:bg-white/10 text-blue-700 dark:text-white'
                      : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/5' ?>">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-all duration-150
                        <?= $active
                          ? 'bg-gradient-to-br ' . $item['color'] . ' shadow-lg ' . $item['glow']
                          : 'bg-slate-100 dark:bg-white/5 group-hover:bg-slate-200 dark:group-hover:bg-white/10' ?>">
              <svg class="w-4 h-4 <?= $active ? 'text-white' : 'text-slate-500 dark:text-slate-400 group-hover:text-slate-700 dark:group-hover:text-white' ?>"
                   fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $item['icon'] ?>"/>
              </svg>
            </div>
            <span class="text-sm font-medium"><?= $item['label'] ?></span>
            <?php if ($active): ?>
              <span class="ml-auto w-1.5 h-1.5 rounded-full bg-blue-500 dark:bg-blue-400"></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Quick Actions -->
      <p class="text-[10px] font-bold text-slate-400 dark:text-slate-600 uppercase tracking-widest px-3 mb-2 mt-2">Aksi Cepat</p>
      <div class="space-y-0.5">
        <a href="/clients/create"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150
                  text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/5">
          <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/5 group-hover:bg-slate-200 dark:group-hover:bg-white/10 flex items-center justify-center shrink-0 transition-colors">
            <svg class="w-4 h-4 text-slate-500 dark:text-slate-400 group-hover:text-slate-700 dark:group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
          </div>
          <span class="text-sm font-medium">Tambah Klien</span>
        </a>
        <a href="/projects/create"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150
                  text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/5">
          <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/5 group-hover:bg-slate-200 dark:group-hover:bg-white/10 flex items-center justify-center shrink-0 transition-colors">
            <svg class="w-4 h-4 text-slate-500 dark:text-slate-400 group-hover:text-slate-700 dark:group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
            </svg>
          </div>
          <span class="text-sm font-medium">Tambah Proyek</span>
        </a>
      </div>
    </nav>

    <!-- User & Logout -->
    <div class="px-3 py-4 border-t border-slate-100 dark:border-white/5 shrink-0">
      <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-white/5 mb-1">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white text-sm font-bold shadow-lg shadow-blue-600/30 shrink-0">
          <?= strtoupper(substr(session()->get('user_name') ?? 'U', 0, 1)) ?>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-slate-800 dark:text-white text-sm font-semibold truncate"><?= esc(session()->get('user_name') ?? '') ?></p>
          <p class="text-slate-400 dark:text-slate-500 text-xs truncate"><?= esc(session()->get('user_email') ?? '') ?></p>
        </div>
      </div>
      <a href="/logout"
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                text-slate-500 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/5">
        <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/5 group-hover:bg-red-100 dark:group-hover:bg-red-500/10 flex items-center justify-center shrink-0 transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
          </svg>
        </div>
        <span class="text-sm font-medium">Logout</span>
      </a>
    </div>
  </aside>

  <!-- ====== MAIN ====== -->
  <div class="ml-64 flex-1 flex flex-col min-h-screen">

    <!-- Topbar -->
    <header class="bg-white dark:bg-[#161B22] border-b border-slate-200 dark:border-[#30363D] px-6 py-3.5 flex items-center justify-between sticky top-0 z-20">
      <h1 class="text-base font-semibold text-slate-800 dark:text-slate-100"><?= $title ?? 'Dashboard' ?></h1>
      <div class="flex items-center gap-3">
        <span class="text-xs text-slate-400 dark:text-slate-500"><?= date('d F Y') ?></span>
        <button onclick="toggleTheme()"
          class="w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
          <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
          </svg>
          <svg class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
          </svg>
        </button>
      </div>
    </header>

    <!-- Flash Messages -->
    <div class="px-6 pt-4 space-y-2">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="flex items-center gap-2 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 rounded-xl px-4 py-3 text-sm">
          <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
          <?= esc(session()->getFlashdata('success')) ?>
        </div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="flex items-center gap-2 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-xl px-4 py-3 text-sm">
          <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
          <?= esc(session()->getFlashdata('error')) ?>
        </div>
      <?php endif; ?>
      <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-xl px-4 py-3 text-sm">
          <ul class="list-disc list-inside space-y-0.5">
            <?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    </div>

    <!-- Page Content -->
    <main class="flex-1 px-6 pb-8">
      <?= $this->renderSection('content') ?>
    </main>

  </div>
</div>

<script>
function toggleTheme() {
  const isDark = document.documentElement.classList.toggle('dark');
  localStorage.setItem('thask-theme', isDark ? 'dark' : 'light');
}
</script>

</body>
</html>
```

### 5.2 Konfigurasi Routes — `app/Config/Routes.php`

Ganti seluruh isi file dengan:

```php
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', function () {
    return redirect()->to(session()->get('user_id') ? '/dashboard' : '/login');
});

// Auth
$routes->get('/login',    'AuthController::login');
$routes->post('/login',   'AuthController::authenticate');
$routes->get('/register', 'AuthController::register');
$routes->post('/register','AuthController::save');
$routes->get('/logout',   'AuthController::logout');

// Protected routes
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');

    // Clients
    $routes->get('clients',               'ClientController::index');
    $routes->get('clients/create',        'ClientController::create');
    $routes->post('clients',              'ClientController::store');
    $routes->get('clients/(:num)',        'ClientController::show/$1');
    $routes->get('clients/(:num)/edit',   'ClientController::edit/$1');
    $routes->post('clients/(:num)',       'ClientController::update/$1');
    $routes->get('clients/(:num)/delete', 'ClientController::delete/$1');

    // Projects
    $routes->get('projects',               'ProjectController::index');
    $routes->get('projects/create',        'ProjectController::create');
    $routes->post('projects',              'ProjectController::store');
    $routes->get('projects/(:num)',        'ProjectController::show/$1');
    $routes->get('projects/(:num)/edit',   'ProjectController::edit/$1');
    $routes->post('projects/(:num)',       'ProjectController::update/$1');
    $routes->get('projects/(:num)/delete', 'ProjectController::delete/$1');

    // Tasks
    $routes->get('tasks',                   'TaskController::index');
    $routes->post('tasks',                  'TaskController::store');
    $routes->get('tasks/(:num)/toggle',     'TaskController::toggle/$1');
    $routes->get('tasks/(:num)/edit',       'TaskController::edit/$1');
    $routes->post('tasks/(:num)',           'TaskController::update/$1');
    $routes->get('tasks/(:num)/delete',     'TaskController::delete/$1');

    // Notes
    $routes->post('notes',              'NoteController::store');
    $routes->get('notes/(:num)/edit',   'NoteController::edit/$1');
    $routes->post('notes/(:num)',       'NoteController::update/$1');
    $routes->get('notes/(:num)/delete', 'NoteController::delete/$1');
});
```

### 5.3 Build Tailwind CSS

```bash
npm run build
```

---

## 6. Dashboard

### 6.1 Buat `app/Controllers/DashboardController.php`

```php
<?php

namespace App\Controllers;

use App\Models\ClientModel;
use App\Models\ProjectModel;
use App\Models\TaskModel;
use CodeIgniter\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $clientModel  = new ClientModel();
        $projectModel = new ProjectModel();
        $taskModel    = new TaskModel();

        $totalClients  = $clientModel->countAll();
        $totalProjects = $projectModel->countAll();
        $totalTasks    = $taskModel->countAll();
        $doneTasks     = $taskModel->where('is_done', 1)->countAllResults();

        $recentProjects    = $projectModel->withClientAndStats();
        $upcomingDeadlines = $taskModel->getUpcomingDeadlines(6);

        return view('dashboard/index', [
            'title'             => 'Dashboard',
            'totalClients'      => $totalClients,
            'totalProjects'     => $totalProjects,
            'totalTasks'        => $totalTasks,
            'doneTasks'         => $doneTasks,
            'recentProjects'    => array_slice($recentProjects, 0, 6),
            'upcomingDeadlines' => $upcomingDeadlines,
        ]);
    }
}
```

### 6.2 Buat `app/Views/dashboard/index.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 space-y-6">

  <!-- Stats -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <?php
      $stats = [
        ['label' => 'Total Klien',  'value' => $totalClients,  'href' => '/clients',          'from' => 'from-blue-500',   'to' => 'to-blue-700',   'glow' => 'shadow-blue-500/30',   'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['label' => 'Total Proyek', 'value' => $totalProjects, 'href' => '/projects',         'from' => 'from-emerald-500','to' => 'to-emerald-700', 'glow' => 'shadow-emerald-500/30','icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
        ['label' => 'Total Task',   'value' => $totalTasks,    'href' => '/tasks',            'from' => 'from-violet-500', 'to' => 'to-violet-700', 'glow' => 'shadow-violet-500/30', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
        ['label' => 'Task Selesai', 'value' => $doneTasks,     'href' => '/tasks?status=done','from' => 'from-amber-500', 'to' => 'to-amber-600',  'glow' => 'shadow-amber-500/30',  'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
      ];
    ?>
    <?php foreach ($stats as $s): ?>
      <a href="<?= $s['href'] ?>"
         class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-5 flex items-center gap-4 hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-md transition-all group">
        <div class="w-11 h-11 rounded-xl bg-gradient-to-br <?= $s['from'] ?> <?= $s['to'] ?> flex items-center justify-center shadow-lg <?= $s['glow'] ?> shrink-0 group-hover:scale-105 transition-transform">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $s['icon'] ?>"/>
          </svg>
        </div>
        <div>
          <p class="text-2xl font-bold text-slate-800 dark:text-slate-100"><?= $s['value'] ?></p>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"><?= $s['label'] ?></p>
        </div>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    <!-- Recent Projects -->
    <div class="lg:col-span-2 bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D]">
      <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-[#30363D]">
        <h2 class="font-semibold text-slate-800 dark:text-slate-100 text-sm">Proyek Terbaru</h2>
        <a href="/projects" class="text-blue-600 dark:text-blue-400 text-xs font-medium hover:underline">Lihat semua →</a>
      </div>
      <div class="divide-y divide-slate-100 dark:divide-[#30363D]">
        <?php if (empty($recentProjects)): ?>
          <p class="text-slate-400 text-sm text-center py-8">Belum ada proyek.</p>
        <?php else: ?>
          <?php foreach ($recentProjects as $p):
            $total = (int)$p['total_tasks'];
            $done  = (int)($p['done_tasks'] ?? 0);
            $pct   = $total > 0 ? round(($done / $total) * 100) : 0;
            $statusCls = ['active' => 'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-400', 'done' => 'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400', 'on_hold' => 'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-400'];
            $statusLbl = ['active' => 'Aktif', 'done' => 'Selesai', 'on_hold' => 'Ditunda'];
          ?>
            <div class="px-5 py-4">
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                  <a href="/projects/<?= $p['id'] ?>" class="font-medium text-slate-800 dark:text-slate-100 text-sm hover:text-blue-600 dark:hover:text-blue-400 truncate block"><?= esc($p['name']) ?></a>
                  <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5"><?= esc($p['client_name'] ?? '-') ?></p>
                </div>
                <span class="shrink-0 text-xs font-medium px-2 py-0.5 rounded-full <?= $statusCls[$p['status']] ?? 'bg-slate-100 text-slate-600' ?>"><?= $statusLbl[$p['status']] ?? '' ?></span>
              </div>
              <div class="mt-3 flex items-center gap-3">
                <div class="flex-1 bg-slate-100 dark:bg-slate-700 rounded-full h-1.5">
                  <div class="bg-blue-600 h-1.5 rounded-full" style="width:<?= $pct ?>%"></div>
                </div>
                <span class="text-xs text-slate-500 dark:text-slate-400 shrink-0"><?= $pct ?>%</span>
              </div>
              <?php if ($p['deadline']): ?>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1.5">Deadline: <?= date('d M Y', strtotime($p['deadline'])) ?></p>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Upcoming Deadlines -->
    <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D]">
      <div class="px-5 py-4 border-b border-slate-100 dark:border-[#30363D]">
        <h2 class="font-semibold text-slate-800 dark:text-slate-100 text-sm">Deadline Terdekat</h2>
      </div>
      <div class="p-4 space-y-2.5">
        <?php if (empty($upcomingDeadlines)): ?>
          <p class="text-slate-400 dark:text-slate-500 text-sm text-center py-6">Tidak ada deadline mendatang.</p>
        <?php else: ?>
          <?php foreach ($upcomingDeadlines as $t):
            $daysLeft = (int)((strtotime($t['deadline']) - strtotime(date('Y-m-d'))) / 86400);
            $cls = $daysLeft <= 1
              ? 'text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 hover:border-red-400 dark:hover:border-red-600'
              : ($daysLeft <= 3
                ? 'text-amber-700 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/20 border-amber-200 dark:border-amber-800 hover:border-amber-400 dark:hover:border-amber-600'
                : 'text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:border-slate-400 dark:hover:border-slate-500');
          ?>
            <a href="/projects/<?= $t['project_id'] ?>"
               class="block border rounded-xl px-3.5 py-3 transition-all <?= $cls ?>">
              <p class="text-xs font-semibold truncate"><?= esc($t['title']) ?></p>
              <p class="text-xs opacity-80 mt-0.5 font-medium truncate"><?= esc($t['project_name'] ?? '') ?></p>
              <p class="text-xs opacity-60 mt-0.5 truncate"><?= esc($t['client_name'] ?? '') ?></p>
              <p class="text-xs font-bold mt-1.5"><?= $daysLeft === 0 ? 'Hari ini' : ($daysLeft === 1 ? 'Besok' : $daysLeft . ' hari lagi') ?></p>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
```


---

## 7. Fitur Klien

### 7.1 Buat `app/Models/ClientModel.php`

```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $table      = 'clients';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['name', 'email', 'phone', 'company'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
    ];

    protected $validationMessages = [
        'name' => ['required' => 'Nama klien wajib diisi.'],
    ];

    public function withProjectCount()
    {
        return $this->db->table('clients')
            ->select('clients.*, COUNT(projects.id) as project_count')
            ->join('projects', 'projects.client_id = clients.id', 'left')
            ->groupBy('clients.id')
            ->orderBy('clients.name', 'ASC')
            ->get()->getResultArray();
    }
}
```

### 7.2 Buat `app/Controllers/ClientController.php`

```php
<?php

namespace App\Controllers;

use App\Models\ClientModel;
use App\Models\ProjectModel;
use CodeIgniter\Controller;

class ClientController extends Controller
{
    protected ClientModel $model;

    public function __construct()
    {
        $this->model = new ClientModel();
    }

    public function index()
    {
        return view('clients/index', [
            'title'   => 'Klien',
            'clients' => $this->model->withProjectCount(),
        ]);
    }

    public function create()
    {
        return view('clients/create', ['title' => 'Tambah Klien']);
    }

    public function store()
    {
        $data = [
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'company' => $this->request->getPost('company'),
        ];

        if (!$this->model->insert($data)) {
            return redirect()->back()->with('errors', $this->model->errors())->withInput();
        }

        return redirect()->to('/clients')->with('success', 'Klien berhasil ditambahkan.');
    }

    public function show($id)
    {
        $client = $this->model->find($id);
        if (!$client) return redirect()->to('/clients')->with('error', 'Klien tidak ditemukan.');

        $projectModel = new ProjectModel();
        $projects     = $projectModel->getByClient($id);

        return view('clients/show', [
            'title'    => esc($client['name']),
            'client'   => $client,
            'projects' => $projects,
        ]);
    }

    public function edit($id)
    {
        $client = $this->model->find($id);
        if (!$client) return redirect()->to('/clients')->with('error', 'Klien tidak ditemukan.');

        return view('clients/edit', ['title' => 'Edit Klien', 'client' => $client]);
    }

    public function update($id)
    {
        $data = [
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'company' => $this->request->getPost('company'),
        ];

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->with('errors', $this->model->errors())->withInput();
        }

        return redirect()->to('/clients/' . $id)->with('success', 'Klien berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/clients')->with('success', 'Klien berhasil dihapus.');
    }
}
```

### 7.3 Buat `app/Views/clients/index.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4">
  <div class="flex items-center justify-between mb-5">
    <p class="text-sm text-slate-500 dark:text-slate-400"><?= count($clients) ?> klien terdaftar</p>
    <a href="/clients/create" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition shadow-lg shadow-blue-600/20">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Tambah Klien
    </a>
  </div>

  <?php if (empty($clients)): ?>
    <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-12 text-center">
      <p class="text-slate-500 dark:text-slate-400 text-sm">Belum ada klien. <a href="/clients/create" class="text-blue-600 dark:text-blue-400 font-medium hover:underline">Tambah sekarang</a></p>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
      <?php
        $avatarColors = [
          'from-blue-500 to-blue-700', 'from-violet-500 to-violet-700',
          'from-emerald-500 to-emerald-700', 'from-pink-500 to-pink-700',
          'from-amber-500 to-amber-600', 'from-cyan-500 to-cyan-700',
          'from-rose-500 to-rose-700', 'from-indigo-500 to-indigo-700',
        ];
        $i = 0;
      ?>
      <?php foreach ($clients as $c):
        $color = $avatarColors[$i % count($avatarColors)]; $i++;
      ?>
        <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-5 hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-md transition-all group">
          <div class="flex items-start gap-3 mb-4">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br <?= $color ?> flex items-center justify-center text-white font-bold text-sm shadow-lg shrink-0">
              <?= strtoupper(substr($c['name'], 0, 2)) ?>
            </div>
            <div class="min-w-0 flex-1">
              <a href="/clients/<?= $c['id'] ?>" class="font-semibold text-slate-800 dark:text-slate-100 text-sm group-hover:text-blue-600 dark:group-hover:text-blue-400 transition block"><?= esc($c['name']) ?></a>
              <?php if ($c['company']): ?><p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5"><?= esc($c['company']) ?></p><?php endif; ?>
            </div>
          </div>
          <div class="flex items-center justify-between mb-4">
            <span class="text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 font-semibold px-2.5 py-1 rounded-lg"><?= $c['project_count'] ?> proyek</span>
            <?php if ($c['email']): ?><span class="text-xs text-slate-400 dark:text-slate-500 truncate ml-2"><?= esc($c['email']) ?></span><?php endif; ?>
          </div>
          <div class="pt-3 border-t border-slate-100 dark:border-[#30363D] flex items-center gap-3">
            <a href="/clients/<?= $c['id'] ?>" class="text-xs text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition">Detail</a>
            <a href="/clients/<?= $c['id'] ?>/edit" class="text-xs text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition">Edit</a>
            <a href="/clients/<?= $c['id'] ?>/delete" onclick="return confirm('Hapus klien ini?')" class="text-xs text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 font-medium ml-auto transition">Hapus</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
```

### 7.4 Buat `app/Views/clients/create.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 max-w-xl">
  <a href="/clients" class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 mb-5 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke Klien
  </a>
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-6">
    <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-5">Informasi Klien</h2>
    <form action="/clients" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <?php
        $ic = 'w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition';
        $lc = 'block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5';
      ?>
      <div><label class="<?= $lc ?>">Nama <span class="text-red-500">*</span></label><input type="text" name="name" value="<?= old('name') ?>" required class="<?= $ic ?>" placeholder="Nama klien / institusi" /></div>
      <div><label class="<?= $lc ?>">Instansi / Perusahaan</label><input type="text" name="company" value="<?= old('company') ?>" class="<?= $ic ?>" placeholder="Opsional" /></div>
      <div><label class="<?= $lc ?>">Email</label><input type="email" name="email" value="<?= old('email') ?>" class="<?= $ic ?>" placeholder="email@contoh.com" /></div>
      <div><label class="<?= $lc ?>">No. Telepon</label><input type="text" name="phone" value="<?= old('phone') ?>" class="<?= $ic ?>" placeholder="08xx" /></div>
      <div class="pt-2 flex gap-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-lg shadow-blue-600/20">Simpan Klien</button>
        <a href="/clients" class="text-sm text-slate-500 dark:text-slate-400 px-4 py-2.5 transition">Batal</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
```

### 7.5 Buat `app/Views/clients/edit.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 max-w-xl">
  <a href="/clients/<?= $client['id'] ?>" class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 mb-5 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Kembali
  </a>
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-6">
    <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-5">Edit Klien</h2>
    <form action="/clients/<?= $client['id'] ?>" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <?php $ic = 'w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition'; $lc = 'block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5'; ?>
      <div><label class="<?= $lc ?>">Nama <span class="text-red-500">*</span></label><input type="text" name="name" value="<?= old('name', esc($client['name'])) ?>" required class="<?= $ic ?>" /></div>
      <div><label class="<?= $lc ?>">Instansi / Perusahaan</label><input type="text" name="company" value="<?= old('company', esc($client['company'])) ?>" class="<?= $ic ?>" /></div>
      <div><label class="<?= $lc ?>">Email</label><input type="email" name="email" value="<?= old('email', esc($client['email'])) ?>" class="<?= $ic ?>" /></div>
      <div><label class="<?= $lc ?>">No. Telepon</label><input type="text" name="phone" value="<?= old('phone', esc($client['phone'])) ?>" class="<?= $ic ?>" /></div>
      <div class="pt-2 flex gap-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-lg shadow-blue-600/20">Perbarui</button>
        <a href="/clients/<?= $client['id'] ?>" class="text-sm text-slate-500 dark:text-slate-400 px-4 py-2.5 transition">Batal</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
```

### 7.6 Buat `app/Views/clients/show.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 space-y-6">
  <a href="/clients" class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Semua Klien
  </a>

  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-6 flex items-start justify-between gap-4">
    <div class="flex items-center gap-4">
      <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 text-white font-bold flex items-center justify-center text-xl shadow-lg shadow-blue-600/30">
        <?= strtoupper(substr($client['name'], 0, 2)) ?>
      </div>
      <div>
        <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100"><?= esc($client['name']) ?></h2>
        <?php if ($client['company']): ?><p class="text-sm text-slate-500 dark:text-slate-400"><?= esc($client['company']) ?></p><?php endif; ?>
        <div class="flex items-center gap-4 mt-1.5">
          <?php if ($client['email']): ?><span class="text-xs text-slate-400 dark:text-slate-500"><?= esc($client['email']) ?></span><?php endif; ?>
          <?php if ($client['phone']): ?><span class="text-xs text-slate-400 dark:text-slate-500"><?= esc($client['phone']) ?></span><?php endif; ?>
        </div>
      </div>
    </div>
    <div class="flex gap-2 shrink-0">
      <a href="/clients/<?= $client['id'] ?>/edit" class="text-sm border border-slate-300 dark:border-slate-600 hover:border-blue-400 text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 px-3 py-1.5 rounded-xl transition">Edit</a>
      <a href="/clients/<?= $client['id'] ?>/delete" onclick="return confirm('Hapus klien ini?')" class="text-sm border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 px-3 py-1.5 rounded-xl transition">Hapus</a>
    </div>
  </div>

  <div>
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-800 dark:text-slate-100">Proyek (<?= count($projects) ?>)</h3>
      <a href="/projects/create" class="inline-flex items-center gap-1 text-sm text-blue-600 dark:text-blue-400 hover:underline font-medium">+ Tambah Proyek</a>
    </div>
    <?php if (empty($projects)): ?>
      <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-8 text-center text-slate-400 text-sm">Belum ada proyek untuk klien ini.</div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($projects as $p):
          $total = (int)$p['total_tasks']; $done = (int)($p['done_tasks'] ?? 0);
          $pct   = $total > 0 ? round(($done / $total) * 100) : 0;
          $sCls  = ['active'=>'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-400','done'=>'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400','on_hold'=>'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-400'];
          $sLbl  = ['active'=>'Aktif','done'=>'Selesai','on_hold'=>'Ditunda'];
        ?>
          <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-5">
            <div class="flex items-start justify-between gap-2 mb-3">
              <a href="/projects/<?= $p['id'] ?>" class="font-semibold text-slate-800 dark:text-slate-100 text-sm hover:text-blue-600 dark:hover:text-blue-400 transition"><?= esc($p['name']) ?></a>
              <span class="shrink-0 text-xs font-medium px-2 py-0.5 rounded-full <?= $sCls[$p['status']] ?? '' ?>"><?= $sLbl[$p['status']] ?? '' ?></span>
            </div>
            <div class="flex items-center gap-3 mb-2">
              <div class="flex-1 bg-slate-100 dark:bg-slate-700 rounded-full h-1.5"><div class="bg-blue-600 h-1.5 rounded-full" style="width:<?= $pct ?>%"></div></div>
              <span class="text-xs text-slate-500 dark:text-slate-400"><?= $pct ?>%</span>
            </div>
            <div class="flex items-center justify-between text-xs text-slate-400 dark:text-slate-500">
              <span><?= $done ?>/<?= $total ?> task</span>
              <?php if ($p['deadline']): ?><span><?= date('d M Y', strtotime($p['deadline'])) ?></span><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
```

---

## 8. Fitur Proyek

### 8.1 Buat `app/Models/ProjectModel.php`

```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table      = 'projects';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['client_id', 'name', 'description', 'status', 'deadline'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'client_id' => 'required|integer',
        'name'      => 'required|min_length[2]|max_length[150]',
        'status'    => 'required|in_list[active,done,on_hold]',
    ];

    public function withClientAndStats()
    {
        return $this->db->table('projects')
            ->select('projects.*, clients.name as client_name,
                      COUNT(tasks.id) as total_tasks,
                      SUM(tasks.is_done) as done_tasks')
            ->join('clients', 'clients.id = projects.client_id', 'left')
            ->join('tasks', 'tasks.project_id = projects.id', 'left')
            ->groupBy('projects.id')
            ->orderBy('projects.created_at', 'DESC')
            ->get()->getResultArray();
    }

    public function findWithClient($id)
    {
        return $this->db->table('projects')
            ->select('projects.*, clients.name as client_name')
            ->join('clients', 'clients.id = projects.client_id', 'left')
            ->where('projects.id', $id)
            ->get()->getRowArray();
    }

    public function getByClient($clientId)
    {
        return $this->db->table('projects')
            ->select('projects.*, COUNT(tasks.id) as total_tasks, SUM(tasks.is_done) as done_tasks')
            ->join('tasks', 'tasks.project_id = projects.id', 'left')
            ->where('projects.client_id', $clientId)
            ->groupBy('projects.id')
            ->orderBy('projects.created_at', 'DESC')
            ->get()->getResultArray();
    }
}
```

### 8.2 Buat `app/Controllers/ProjectController.php`

```php
<?php

namespace App\Controllers;

use App\Models\ClientModel;
use App\Models\ProjectModel;
use App\Models\TaskModel;
use App\Models\NoteModel;
use CodeIgniter\Controller;

class ProjectController extends Controller
{
    protected ProjectModel $model;

    public function __construct()
    {
        $this->model = new ProjectModel();
    }

    public function index()
    {
        return view('projects/index', [
            'title'    => 'Proyek',
            'projects' => $this->model->withClientAndStats(),
        ]);
    }

    public function create()
    {
        $clientModel = new ClientModel();
        return view('projects/create', [
            'title'   => 'Tambah Proyek',
            'clients' => $clientModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $data = [
            'client_id'   => $this->request->getPost('client_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status'),
            'deadline'    => $this->request->getPost('deadline') ?: null,
        ];

        if (!$this->model->insert($data)) {
            return redirect()->back()->with('errors', $this->model->errors())->withInput();
        }

        return redirect()->to('/projects')->with('success', 'Proyek berhasil dibuat.');
    }

    public function show($id)
    {
        $project = $this->model->findWithClient($id);
        if (!$project) return redirect()->to('/projects')->with('error', 'Proyek tidak ditemukan.');

        $taskModel = new TaskModel();
        $noteModel = new NoteModel();

        $tasks = $taskModel->getByProject($id);
        $notes = $noteModel->getByProject($id);

        $totalTasks = count($tasks);
        $doneTasks  = count(array_filter($tasks, fn($t) => $t['is_done']));
        $progress   = $totalTasks > 0 ? round(($doneTasks / $totalTasks) * 100) : 0;

        return view('projects/show', [
            'title'      => esc($project['name']),
            'project'    => $project,
            'tasks'      => $tasks,
            'notes'      => $notes,
            'progress'   => $progress,
            'totalTasks' => $totalTasks,
            'doneTasks'  => $doneTasks,
        ]);
    }

    public function edit($id)
    {
        $project = $this->model->find($id);
        if (!$project) return redirect()->to('/projects')->with('error', 'Proyek tidak ditemukan.');

        $clientModel = new ClientModel();
        return view('projects/edit', [
            'title'   => 'Edit Proyek',
            'project' => $project,
            'clients' => $clientModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $data = [
            'client_id'   => $this->request->getPost('client_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status'),
            'deadline'    => $this->request->getPost('deadline') ?: null,
        ];

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->with('errors', $this->model->errors())->withInput();
        }

        return redirect()->to('/projects/' . $id)->with('success', 'Proyek berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/projects')->with('success', 'Proyek berhasil dihapus.');
    }
}
```

### 8.3 Buat `app/Views/projects/index.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4">
  <div class="flex items-center justify-between mb-5">
    <p class="text-sm text-slate-500 dark:text-slate-400"><?= count($projects) ?> proyek</p>
    <a href="/projects/create" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition shadow-lg shadow-blue-600/20">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Tambah Proyek
    </a>
  </div>

  <?php if (empty($projects)): ?>
    <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-12 text-center">
      <p class="text-slate-500 dark:text-slate-400 text-sm">Belum ada proyek.</p>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php
        $sCls = ['active'=>'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-400','done'=>'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400','on_hold'=>'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-400'];
        $sLbl = ['active'=>'Aktif','done'=>'Selesai','on_hold'=>'Ditunda'];
      ?>
      <?php foreach ($projects as $p):
        $total = (int)$p['total_tasks']; $done = (int)($p['done_tasks'] ?? 0);
        $pct   = $total > 0 ? round(($done / $total) * 100) : 0;
        $barColor = $pct >= 100 ? 'bg-green-500' : ($pct >= 60 ? 'bg-blue-600' : ($pct >= 30 ? 'bg-amber-500' : 'bg-red-500'));
      ?>
        <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-5 hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-md transition-all group">
          <div class="flex items-start justify-between gap-2 mb-1">
            <a href="/projects/<?= $p['id'] ?>" class="font-bold text-slate-800 dark:text-slate-100 text-sm group-hover:text-blue-600 dark:group-hover:text-blue-400 transition"><?= esc($p['name']) ?></a>
            <span class="shrink-0 text-xs font-medium px-2 py-0.5 rounded-full <?= $sCls[$p['status']] ?? '' ?>"><?= $sLbl[$p['status']] ?? '' ?></span>
          </div>
          <p class="text-xs text-slate-400 dark:text-slate-500 mb-4"><?= esc($p['client_name'] ?? '-') ?></p>
          <div class="flex items-center gap-2 mb-1.5">
            <div class="flex-1 bg-slate-100 dark:bg-slate-700 rounded-full h-2"><div class="<?= $barColor ?> h-2 rounded-full" style="width:<?= $pct ?>%"></div></div>
            <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 shrink-0 w-8 text-right"><?= $pct ?>%</span>
          </div>
          <div class="flex items-center justify-between text-xs text-slate-400 dark:text-slate-500 mb-4">
            <span><?= $done ?>/<?= $total ?> task</span>
            <?php if ($p['deadline']): ?><span><?= date('d M Y', strtotime($p['deadline'])) ?></span><?php endif; ?>
          </div>
          <div class="pt-3 border-t border-slate-100 dark:border-[#30363D] flex gap-3">
            <a href="/projects/<?= $p['id'] ?>" class="text-xs text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition">Detail</a>
            <a href="/projects/<?= $p['id'] ?>/edit" class="text-xs text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition">Edit</a>
            <a href="/projects/<?= $p['id'] ?>/delete" onclick="return confirm('Hapus proyek ini?')" class="text-xs text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 font-medium ml-auto transition">Hapus</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
```

### 8.4 Buat `app/Views/projects/create.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 max-w-xl">
  <a href="/projects" class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 mb-5 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke Proyek
  </a>
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-6">
    <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-5">Detail Proyek Baru</h2>
    <form action="/projects" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <?php $ic = 'w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition'; $lc = 'block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5'; ?>
      <div>
        <label class="<?= $lc ?>">Klien <span class="text-red-500">*</span></label>
        <select name="client_id" required class="<?= $ic ?>">
          <option value="">-- Pilih Klien --</option>
          <?php foreach ($clients as $c): ?>
            <option value="<?= $c['id'] ?>" <?= old('client_id') == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label class="<?= $lc ?>">Nama Proyek <span class="text-red-500">*</span></label><input type="text" name="name" value="<?= old('name') ?>" required class="<?= $ic ?>" placeholder="Nama proyek" /></div>
      <div><label class="<?= $lc ?>">Deskripsi</label><textarea name="description" rows="3" class="<?= $ic ?> resize-none" placeholder="Deskripsi singkat (opsional)"><?= old('description') ?></textarea></div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="<?= $lc ?>">Status <span class="text-red-500">*</span></label>
          <select name="status" required class="<?= $ic ?>">
            <option value="active"  <?= old('status','active') === 'active'  ? 'selected':'' ?>>Aktif</option>
            <option value="on_hold" <?= old('status') === 'on_hold' ? 'selected':'' ?>>Ditunda</option>
            <option value="done"    <?= old('status') === 'done'    ? 'selected':'' ?>>Selesai</option>
          </select>
        </div>
        <div><label class="<?= $lc ?>">Deadline</label><input type="date" name="deadline" value="<?= old('deadline') ?>" class="<?= $ic ?>" /></div>
      </div>
      <div class="pt-2 flex gap-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-lg shadow-blue-600/20">Buat Proyek</button>
        <a href="/projects" class="text-sm text-slate-500 dark:text-slate-400 px-4 py-2.5 transition">Batal</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
```

### 8.5 Buat `app/Views/projects/edit.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 max-w-xl">
  <a href="/projects/<?= $project['id'] ?>" class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 mb-5 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Kembali
  </a>
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-6">
    <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-5">Edit Proyek</h2>
    <form action="/projects/<?= $project['id'] ?>" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <?php $ic = 'w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition'; $lc = 'block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5'; ?>
      <div>
        <label class="<?= $lc ?>">Klien <span class="text-red-500">*</span></label>
        <select name="client_id" required class="<?= $ic ?>">
          <?php foreach ($clients as $c): ?>
            <option value="<?= $c['id'] ?>" <?= old('client_id', $project['client_id']) == $c['id'] ? 'selected':'' ?>><?= esc($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label class="<?= $lc ?>">Nama Proyek <span class="text-red-500">*</span></label><input type="text" name="name" value="<?= old('name', esc($project['name'])) ?>" required class="<?= $ic ?>" /></div>
      <div><label class="<?= $lc ?>">Deskripsi</label><textarea name="description" rows="3" class="<?= $ic ?> resize-none"><?= old('description', esc($project['description'])) ?></textarea></div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="<?= $lc ?>">Status</label>
          <select name="status" class="<?= $ic ?>">
            <option value="active"  <?= old('status',$project['status'])==='active'  ?'selected':'' ?>>Aktif</option>
            <option value="on_hold" <?= old('status',$project['status'])==='on_hold' ?'selected':'' ?>>Ditunda</option>
            <option value="done"    <?= old('status',$project['status'])==='done'    ?'selected':'' ?>>Selesai</option>
          </select>
        </div>
        <div><label class="<?= $lc ?>">Deadline</label><input type="date" name="deadline" value="<?= old('deadline', $project['deadline']) ?>" class="<?= $ic ?>" /></div>
      </div>
      <div class="pt-2 flex gap-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-lg shadow-blue-600/20">Perbarui</button>
        <a href="/projects/<?= $project['id'] ?>" class="text-sm text-slate-500 dark:text-slate-400 px-4 py-2.5 transition">Batal</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
```

### 8.6 Buat `app/Views/projects/show.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 space-y-6">
  <a href="/projects" class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Semua Proyek
  </a>

  <?php
    $sCls = ['active'=>'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-400','done'=>'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400','on_hold'=>'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-400'];
    $sLbl = ['active'=>'Aktif','done'=>'Selesai','on_hold'=>'Ditunda'];
    $barColor = $progress >= 100 ? 'bg-green-500' : ($progress >= 60 ? 'bg-blue-600' : ($progress >= 30 ? 'bg-amber-500' : 'bg-red-500'));
  ?>

  <!-- Project Header -->
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-6">
    <div class="flex items-start justify-between gap-4 mb-5">
      <div>
        <div class="flex items-center gap-2.5 mb-1">
          <h2 class="text-xl font-bold text-slate-800 dark:text-slate-100"><?= esc($project['name']) ?></h2>
          <span class="text-xs font-semibold px-2.5 py-1 rounded-full <?= $sCls[$project['status']] ?? '' ?>"><?= $sLbl[$project['status']] ?? '' ?></span>
        </div>
        <p class="text-sm text-slate-500 dark:text-slate-400">Klien: <a href="/clients/<?= $project['client_id'] ?>" class="text-blue-600 dark:text-blue-400 hover:underline font-medium"><?= esc($project['client_name'] ?? '-') ?></a></p>
        <?php if ($project['deadline']): ?>
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Deadline: <strong class="text-slate-600 dark:text-slate-300"><?= date('d F Y', strtotime($project['deadline'])) ?></strong></p>
        <?php endif; ?>
        <?php if ($project['description']): ?>
          <p class="text-sm text-slate-600 dark:text-slate-300 mt-2 max-w-2xl"><?= esc($project['description']) ?></p>
        <?php endif; ?>
      </div>
      <div class="flex gap-2 shrink-0">
        <a href="/projects/<?= $project['id'] ?>/edit" class="text-sm border border-slate-300 dark:border-slate-600 hover:border-blue-400 text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 px-3 py-1.5 rounded-xl transition">Edit</a>
        <a href="/projects/<?= $project['id'] ?>/delete" onclick="return confirm('Hapus proyek ini?')" class="text-sm border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 px-3 py-1.5 rounded-xl transition">Hapus</a>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <div class="flex-1 bg-slate-100 dark:bg-slate-700 rounded-full h-2.5"><div class="<?= $barColor ?> h-2.5 rounded-full" style="width:<?= $progress ?>%"></div></div>
      <span class="text-sm font-bold text-slate-700 dark:text-slate-200 shrink-0"><?= $progress ?>%</span>
      <span class="text-xs text-slate-400 dark:text-slate-500 shrink-0">(<?= $doneTasks ?>/<?= $totalTasks ?> task)</span>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

    <!-- TASKS -->
    <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D]">
      <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-[#30363D]">
        <h3 class="font-semibold text-slate-800 dark:text-slate-100 text-sm">Task Checklist</h3>
        <span class="text-xs bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-semibold px-2.5 py-1 rounded-lg"><?= $doneTasks ?>/<?= $totalTasks ?></span>
      </div>

      <!-- Add Task Form -->
      <form action="/tasks" method="POST" class="px-5 py-3.5 border-b border-slate-100 dark:border-[#30363D] bg-slate-50 dark:bg-[#0D1117]/50">
        <?= csrf_field() ?>
        <input type="hidden" name="project_id" value="<?= $project['id'] ?>" />
        <div class="space-y-2">
          <input type="text" name="title" required placeholder="Judul task baru..."
            class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
          <div class="flex gap-2 items-end">
            <div class="flex-1">
              <label class="block text-xs text-slate-400 dark:text-slate-500 mb-1 font-medium">Deadline Task</label>
              <input type="date" name="deadline"
                class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
            </div>
            <div class="flex-1">
              <label class="block text-xs text-slate-400 dark:text-slate-500 mb-1 font-medium">Jadwal Meeting</label>
              <input type="datetime-local" name="meeting_at"
                class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-3.5 py-2 rounded-xl transition shadow-lg shadow-blue-600/20 shrink-0 self-end">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            </button>
          </div>
        </div>
      </form>

      <!-- Task List -->
      <div class="divide-y divide-slate-50 dark:divide-[#30363D] max-h-[420px] overflow-y-auto">
        <?php if (empty($tasks)): ?>
          <p class="px-5 py-8 text-sm text-slate-400 dark:text-slate-500 text-center">Belum ada task.</p>
        <?php else: ?>
          <?php foreach ($tasks as $t): ?>
            <div class="flex items-start gap-3 px-5 py-3.5 group hover:bg-slate-50 dark:hover:bg-[#0D1117]/40 transition">
              <a href="/tasks/<?= $t['id'] ?>/toggle" class="shrink-0 mt-0.5">
                <div class="w-5 h-5 rounded border-2 flex items-center justify-center transition
                  <?= $t['is_done'] ? 'bg-green-500 border-green-500' : 'border-slate-300 dark:border-slate-500 hover:border-blue-500' ?>">
                  <?php if ($t['is_done']): ?>
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                  <?php endif; ?>
                </div>
              </a>
              <div class="flex-1 min-w-0">
                <p class="text-sm text-slate-700 dark:text-slate-200 <?= $t['is_done'] ? 'line-through text-slate-400 dark:text-slate-500' : '' ?>"><?= esc($t['title']) ?></p>
                <div class="flex items-center gap-3 mt-1 flex-wrap">
                  <?php if ($t['deadline']): ?>
                    <span class="inline-flex items-center gap-1 text-xs text-slate-400 dark:text-slate-500">
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                      <?= date('d M Y', strtotime($t['deadline'])) ?>
                    </span>
                  <?php endif; ?>
                  <?php if (!empty($t['meeting_at'])): ?>
                    <span class="inline-flex items-center gap-1 text-xs bg-violet-50 dark:bg-violet-900/30 text-violet-700 dark:text-violet-400 px-2 py-0.5 rounded-lg font-medium">
                      Meeting: <?= date('d M Y H:i', strtotime($t['meeting_at'])) ?>
                    </span>
                  <?php endif; ?>
                </div>
              </div>
              <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition shrink-0 mt-0.5">
                <a href="/tasks/<?= $t['id'] ?>/edit" class="text-xs text-slate-400 dark:text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 transition">Edit</a>
                <a href="/tasks/<?= $t['id'] ?>/delete" onclick="return confirm('Hapus task ini?')" class="text-xs text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 transition">Hapus</a>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- NOTES -->
    <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D]">
      <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-[#30363D]">
        <h3 class="font-semibold text-slate-800 dark:text-slate-100 text-sm">Catatan Proyek</h3>
        <span class="text-xs bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-semibold px-2.5 py-1 rounded-lg"><?= count($notes) ?></span>
      </div>
      <form action="/notes" method="POST" class="px-5 py-3.5 border-b border-slate-100 dark:border-[#30363D] bg-slate-50 dark:bg-[#0D1117]/50">
        <?= csrf_field() ?>
        <input type="hidden" name="project_id" value="<?= $project['id'] ?>" />
        <div class="flex gap-2">
          <textarea name="content" rows="2" required placeholder="Tulis catatan..."
            class="flex-1 border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none"></textarea>
          <button type="submit" class="self-end bg-blue-600 hover:bg-blue-700 text-white text-sm px-3.5 py-2 rounded-xl transition shadow-lg shadow-blue-600/20 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
          </button>
        </div>
      </form>
      <div class="divide-y divide-slate-50 dark:divide-[#30363D] max-h-[420px] overflow-y-auto">
        <?php if (empty($notes)): ?>
          <p class="px-5 py-8 text-sm text-slate-400 dark:text-slate-500 text-center">Belum ada catatan.</p>
        <?php else: ?>
          <?php foreach ($notes as $n): ?>
            <div class="px-5 py-3.5 group hover:bg-slate-50 dark:hover:bg-[#0D1117]/40 transition">
              <p class="text-sm text-slate-700 dark:text-slate-200 whitespace-pre-line leading-relaxed"><?= esc($n['content']) ?></p>
              <div class="flex items-center justify-between mt-2">
                <span class="text-xs text-slate-400 dark:text-slate-500"><?= date('d M Y H:i', strtotime($n['created_at'])) ?></span>
                <div class="flex gap-3 opacity-0 group-hover:opacity-100 transition">
                  <a href="/notes/<?= $n['id'] ?>/edit" class="text-xs text-slate-400 dark:text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 transition">Edit</a>
                  <a href="/notes/<?= $n['id'] ?>/delete" onclick="return confirm('Hapus catatan ini?')" class="text-xs text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 transition">Hapus</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
```

---

## 9. Fitur Task

### 9.1 Buat `app/Models/TaskModel.php`

```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table      = 'tasks';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['project_id', 'title', 'is_done', 'deadline', 'meeting_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'project_id' => 'required|integer',
        'title'      => 'required|min_length[2]|max_length[200]',
    ];

    public function getByProject($projectId)
    {
        return $this->where('project_id', $projectId)
                    ->orderBy('is_done', 'ASC')
                    ->orderBy('deadline', 'ASC')
                    ->findAll();
    }

    public function getFiltered(array $filters = [])
    {
        $builder = $this->db->table('tasks')
            ->select('tasks.*, projects.name as project_name, projects.id as project_id, clients.name as client_name')
            ->join('projects', 'projects.id = tasks.project_id', 'left')
            ->join('clients', 'clients.id = projects.client_id', 'left');

        if (!empty($filters['status'])) {
            if ($filters['status'] === 'done')    $builder->where('tasks.is_done', 1);
            if ($filters['status'] === 'pending') $builder->where('tasks.is_done', 0);
        }
        if (!empty($filters['project_id'])) {
            $builder->where('tasks.project_id', (int)$filters['project_id']);
        }
        if (!empty($filters['search'])) {
            $builder->like('tasks.title', $filters['search']);
        }

        return $builder->orderBy('tasks.is_done', 'ASC')
                       ->orderBy('tasks.deadline', 'ASC')
                       ->get()->getResultArray();
    }

    public function getUpcomingDeadlines($limit = 5)
    {
        return $this->db->table('tasks')
            ->select('tasks.*, projects.name as project_name, clients.name as client_name')
            ->join('projects', 'projects.id = tasks.project_id', 'left')
            ->join('clients', 'clients.id = projects.client_id', 'left')
            ->where('tasks.is_done', 0)
            ->where('tasks.deadline >=', date('Y-m-d'))
            ->orderBy('tasks.deadline', 'ASC')
            ->limit($limit)
            ->get()->getResultArray();
    }
}
```

### 9.2 Buat `app/Controllers/TaskController.php`

```php
<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\ProjectModel;
use CodeIgniter\Controller;

class TaskController extends Controller
{
    protected TaskModel $model;

    public function __construct()
    {
        $this->model = new TaskModel();
    }

    public function index()
    {
        $filters = [
            'status'     => $this->request->getGet('status')     ?? '',
            'project_id' => $this->request->getGet('project_id') ?? '',
            'search'     => $this->request->getGet('search')     ?? '',
        ];

        $tasks    = $this->model->getFiltered($filters);
        $projects = (new ProjectModel())->findAll();

        return view('tasks/index', [
            'title'    => 'Semua Task',
            'tasks'    => $tasks,
            'projects' => $projects,
            'filters'  => $filters,
        ]);
    }

    public function store()
    {
        $projectId = $this->request->getPost('project_id');
        $this->model->insert([
            'project_id' => $projectId,
            'title'      => $this->request->getPost('title'),
            'deadline'   => $this->request->getPost('deadline') ?: null,
            'meeting_at' => $this->request->getPost('meeting_at') ?: null,
            'is_done'    => 0,
        ]);
        return redirect()->to('/projects/' . $projectId)->with('success', 'Task berhasil ditambahkan.');
    }

    public function toggle($id)
    {
        $task = $this->model->find($id);
        if ($task) {
            $this->model->update($id, ['is_done' => $task['is_done'] ? 0 : 1]);
        }
        return redirect()->to('/projects/' . ($task['project_id'] ?? ''))->with('success', 'Status task diperbarui.');
    }

    public function edit($id)
    {
        $task = $this->model->find($id);
        if (!$task) return redirect()->back()->with('error', 'Task tidak ditemukan.');
        return view('tasks/edit', ['title' => 'Edit Task', 'task' => $task]);
    }

    public function update($id)
    {
        $task = $this->model->find($id);
        $this->model->update($id, [
            'title'      => $this->request->getPost('title'),
            'deadline'   => $this->request->getPost('deadline') ?: null,
            'meeting_at' => $this->request->getPost('meeting_at') ?: null,
        ]);
        return redirect()->to('/projects/' . $task['project_id'])->with('success', 'Task berhasil diperbarui.');
    }

    public function delete($id)
    {
        $task = $this->model->find($id);
        $projectId = $task['project_id'] ?? null;
        $this->model->delete($id);
        return redirect()->to('/projects/' . $projectId)->with('success', 'Task berhasil dihapus.');
    }
}
```

### 9.3 Buat `app/Views/tasks/index.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 space-y-5">

  <!-- Filter Bar -->
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-4">
    <form method="GET" action="/tasks" class="flex flex-wrap gap-3 items-end">
      <div class="flex-1 min-w-[180px]">
        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Cari task</label>
        <div class="relative">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input type="text" name="search" value="<?= esc($filters['search']) ?>" placeholder="Nama task..."
            class="w-full pl-9 pr-3 py-2 border border-slate-300 dark:border-slate-600 rounded-xl text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
        </div>
      </div>
      <div class="min-w-[140px]">
        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Status</label>
        <select name="status" class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
          <option value="" <?= $filters['status'] === '' ? 'selected' : '' ?>>Semua Status</option>
          <option value="pending" <?= $filters['status'] === 'pending' ? 'selected' : '' ?>>Belum Selesai</option>
          <option value="done"    <?= $filters['status'] === 'done'    ? 'selected' : '' ?>>Sudah Selesai</option>
        </select>
      </div>
      <div class="min-w-[200px]">
        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Proyek</label>
        <select name="project_id" class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
          <option value="">Semua Proyek</option>
          <?php foreach ($projects as $p): ?>
            <option value="<?= $p['id'] ?>" <?= (string)$filters['project_id'] === (string)$p['id'] ? 'selected' : '' ?>><?= esc($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="flex gap-2">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-xl transition shadow-lg shadow-blue-600/20 font-medium">Filter</button>
        <?php if ($filters['status'] || $filters['project_id'] || $filters['search']): ?>
          <a href="/tasks" class="border border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-300 text-sm px-4 py-2 rounded-xl transition font-medium">Reset</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Results -->
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D]">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-[#30363D]">
      <h2 class="font-semibold text-slate-800 dark:text-slate-100 text-sm">Daftar Task</h2>
      <span class="text-xs bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-semibold px-2.5 py-1 rounded-lg"><?= count($tasks) ?> task</span>
    </div>

    <?php if (empty($tasks)): ?>
      <div class="py-16 text-center">
        <p class="text-slate-400 dark:text-slate-500 text-sm">Tidak ada task yang ditemukan.</p>
        <?php if ($filters['status'] || $filters['project_id'] || $filters['search']): ?>
          <a href="/tasks" class="text-blue-600 dark:text-blue-400 text-sm hover:underline mt-1 inline-block">Hapus filter</a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="divide-y divide-slate-50 dark:divide-[#30363D]">
        <?php foreach ($tasks as $t): ?>
          <div class="flex items-start gap-4 px-5 py-4 group hover:bg-slate-50 dark:hover:bg-[#0D1117]/40 transition">
            <a href="/tasks/<?= $t['id'] ?>/toggle" class="shrink-0 mt-0.5">
              <div class="w-5 h-5 rounded border-2 flex items-center justify-center transition
                <?= $t['is_done'] ? 'bg-green-500 border-green-500' : 'border-slate-300 dark:border-slate-500 hover:border-blue-500' ?>">
                <?php if ($t['is_done']): ?><svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg><?php endif; ?>
              </div>
            </a>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-slate-700 dark:text-slate-200 <?= $t['is_done'] ? 'line-through text-slate-400 dark:text-slate-500' : '' ?>"><?= esc($t['title']) ?></p>
              <div class="flex items-center gap-1.5 mt-1 flex-wrap">
                <a href="/projects/<?= $t['project_id'] ?>" class="inline-flex items-center gap-1 text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50 px-2 py-0.5 rounded-lg font-medium transition">
                  <?= esc($t['project_name'] ?? '-') ?>
                </a>
                <?php if (!empty($t['client_name'])): ?>
                  <span class="text-xs text-slate-400 dark:text-slate-500">· <?= esc($t['client_name']) ?></span>
                <?php endif; ?>
              </div>
              <div class="flex items-center gap-2.5 mt-1.5 flex-wrap">
                <?php if ($t['deadline']): ?>
                  <?php
                    $daysLeft = (int)((strtotime($t['deadline']) - strtotime(date('Y-m-d'))) / 86400);
                    $dc = $t['is_done'] ? 'text-slate-400' : ($daysLeft < 0 ? 'text-red-600 dark:text-red-400 font-semibold' : ($daysLeft <= 2 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400 dark:text-slate-500'));
                  ?>
                  <span class="text-xs <?= $dc ?>"><?= date('d M Y', strtotime($t['deadline'])) ?><?= (!$t['is_done'] && $daysLeft < 0) ? ' (terlambat)' : ((!$t['is_done'] && $daysLeft === 0) ? ' (hari ini)' : '') ?></span>
                <?php endif; ?>
                <?php if (!empty($t['meeting_at'])): ?>
                  <span class="text-xs bg-violet-50 dark:bg-violet-900/30 text-violet-700 dark:text-violet-400 px-2 py-0.5 rounded-lg font-medium">Meeting: <?= date('d M Y H:i', strtotime($t['meeting_at'])) ?></span>
                <?php endif; ?>
                <?php if ($t['is_done']): ?>
                  <span class="text-xs bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 px-2 py-0.5 rounded-lg font-medium">Selesai</span>
                <?php endif; ?>
              </div>
            </div>
            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition shrink-0 mt-0.5">
              <a href="/tasks/<?= $t['id'] ?>/edit" class="text-xs text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition">Edit</a>
              <a href="/tasks/<?= $t['id'] ?>/delete" onclick="return confirm('Hapus task ini?')" class="text-xs text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition">Hapus</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

</div>

<?= $this->endSection() ?>
```

### 9.4 Buat `app/Views/tasks/edit.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 max-w-md">
  <a href="/projects/<?= $task['project_id'] ?>" class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 mb-5 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke Proyek
  </a>
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-6">
    <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-5">Edit Task</h2>
    <form action="/tasks/<?= $task['id'] ?>" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <?php $ic = 'w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition'; $lc = 'block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5'; ?>
      <div><label class="<?= $lc ?>">Judul Task</label><input type="text" name="title" value="<?= esc($task['title']) ?>" required class="<?= $ic ?>" /></div>
      <div><label class="<?= $lc ?>">Deadline Task</label><input type="date" name="deadline" value="<?= $task['deadline'] ?>" class="<?= $ic ?>" /></div>
      <div>
        <label class="<?= $lc ?>">Jadwal Meeting Klien</label>
        <input type="datetime-local" name="meeting_at" value="<?= $task['meeting_at'] ? date('Y-m-d\TH:i', strtotime($task['meeting_at'])) : '' ?>" class="<?= $ic ?>" />
        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Opsional — jadwal meeting terkait task ini</p>
      </div>
      <div class="pt-2 flex gap-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-lg shadow-blue-600/20">Simpan</button>
        <a href="/projects/<?= $task['project_id'] ?>" class="text-sm text-slate-500 dark:text-slate-400 px-4 py-2.5 transition">Batal</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
```

---

## 10. Fitur Catatan

### 10.1 Buat `app/Models/NoteModel.php`

```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class NoteModel extends Model
{
    protected $table      = 'notes';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['project_id', 'content'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'project_id' => 'required|integer',
        'content'    => 'required|min_length[1]',
    ];

    public function getByProject($projectId)
    {
        return $this->where('project_id', $projectId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}
```

### 10.2 Buat `app/Controllers/NoteController.php`

```php
<?php

namespace App\Controllers;

use App\Models\NoteModel;
use CodeIgniter\Controller;

class NoteController extends Controller
{
    protected NoteModel $model;

    public function __construct()
    {
        $this->model = new NoteModel();
    }

    public function store()
    {
        $projectId = $this->request->getPost('project_id');
        $this->model->insert([
            'project_id' => $projectId,
            'content'    => $this->request->getPost('content'),
        ]);
        return redirect()->to('/projects/' . $projectId)->with('success', 'Catatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $note = $this->model->find($id);
        if (!$note) return redirect()->back()->with('error', 'Catatan tidak ditemukan.');
        return view('notes/edit', ['title' => 'Edit Catatan', 'note' => $note]);
    }

    public function update($id)
    {
        $note = $this->model->find($id);
        $this->model->update($id, ['content' => $this->request->getPost('content')]);
        return redirect()->to('/projects/' . $note['project_id'])->with('success', 'Catatan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $note      = $this->model->find($id);
        $projectId = $note['project_id'] ?? null;
        $this->model->delete($id);
        return redirect()->to('/projects/' . $projectId)->with('success', 'Catatan berhasil dihapus.');
    }
}
```

### 10.3 Buat `app/Views/notes/edit.php`

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 max-w-md">
  <a href="/projects/<?= $note['project_id'] ?>" class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 mb-5 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke Proyek
  </a>
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-6">
    <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-5">Edit Catatan</h2>
    <form action="/notes/<?= $note['id'] ?>" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Catatan</label>
        <textarea name="content" rows="5" required
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none"><?= esc($note['content']) ?></textarea>
      </div>
      <div class="pt-2 flex gap-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-lg shadow-blue-600/20">Simpan</button>
        <a href="/projects/<?= $note['project_id'] ?>" class="text-sm text-slate-500 dark:text-slate-400 px-4 py-2.5 transition">Batal</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
```

---

## 11. Git & Push ke GitHub

### 11.1 Inisialisasi Git

```bash
git init
git remote add origin https://github.com/USERNAME/thask.git
```

### 11.2 Tambahkan `.gitignore`

File `.gitignore` bawaan CodeIgniter sudah cukup. Pastikan baris berikut ada:

```
.env
vendor/
node_modules/
/writable/
```

### 11.3 Build Tailwind final

```bash
npm run build
```

### 11.4 Commit 1 — Setup & Backend Core

```bash
git add app/Config/ app/Filters/ app/Controllers/ app/Models/ app/Database/ public/css/ package.json
git commit -m "feat: setup awal CI4, migrasi database, model, controller, dan konfigurasi auth"
```

### 11.5 Commit 2 — Views & Layout

```bash
git add app/Views/
git commit -m "feat: tambah semua views — layout utama, auth, dashboard, klien, proyek, task, catatan"
```

### 11.6 Push ke GitHub

```bash
git push -u origin main
```

---

## Rangkuman Perintah Penting

| Perintah | Fungsi |
|---|---|
| `php spark serve` | Jalankan server development |
| `php spark migrate` | Jalankan semua migrasi |
| `php spark migrate:rollback --all` | Rollback semua migrasi |
| `php spark db:seed MainSeeder` | Jalankan seeder data dummy |
| `npm run build` | Build Tailwind CSS (production) |
| `npm run dev` | Watch & build Tailwind otomatis |

## Akun Default

| Field | Value |
|---|---|
| Email | `bayu@thask.dev` |
| Password | `password123` |
| URL | `http://localhost:8080` |
