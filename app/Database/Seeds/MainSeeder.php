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
            // Shuffle non-SIMAKAD projects, pick 2–4 random ones
            $pool = $allProjects;
            shuffle($pool);
            $picked = array_slice($pool, 0, rand(2, 4));
            // SIMAKAD always included, always first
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

        $meetingTopics = [
            'Presentasi progress bulan ini',
            'Review desain UI/UX',
            'Pembahasan perubahan requirement',
            'Demo fitur terbaru',
            'Koordinasi UAT',
            'Diskusi timeline deployment',
            'Evaluasi bug fixing',
            'Sign-off dokumen teknis',
        ];

        foreach ($projectIds as $proj) {
            $tasks = $taskTemplates[$proj['name']] ?? $defaultTasks;
            $totalTasks = count($tasks);

            foreach ($tasks as $idx => $title) {
                $isDone   = ($proj['status'] === 'done') ? 1 : ($idx < intdiv($totalTasks, 2) ? 1 : 0);
                $deadline = date('Y-m-d', strtotime('+' . rand(3, 90) . ' days'));

                // Random meeting schedule (not every task has one, ~60% chance)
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
