# Thask v2 — Product Requirements Document (PRD)

## Latar Belakang

Thask v1 (CI4) adalah tool internal pelacak client/project/task untuk software house yang menangani proyek sistem informasi kampus. v1 single-tenant, tanpa role, tanpa assignment programmer. v2 pindah ke **Laravel terbaru + React (Inertia.js)** dengan tambahan: multi-workspace (multi-tenant per tim), role-based access (Programmer/Admin/Manager), task assignment ke programmer, module Meeting+Notulen+Attendee terpisah, activity log per project, workspace trash/restore, dan dashboard yang beda tampilan per role. Lihat [06-tech-stack.md](06-tech-stack.md) untuk detail arsitektur frontend.

## Tujuan

1. Mendukung banyak tim/workspace independen dalam satu aplikasi (satu akun bisa ikut banyak workspace).
2. Task bisa di-assign ke programmer spesifik; programmer punya keleluasaan penuh mengelola task lintas project dalam satu workspace, dengan akuntabilitas lewat activity log.
3. Manager/Eksekutif dapat visibilitas penuh (read-only) tanpa risiko mengubah data operasional, plus kontrol penuh atas pencatatan meeting.
4. Meeting jadi entitas first-class dengan notulen dan daftar attendee, terpisah dari task.
5. UI modern, async, minim reload penuh, siap drag & drop.

## Epic & Fitur

### Epic 1 — Auth & Workspace
- Register/login/logout (bawaan Laravel, port dari CI4 bcrypt → `Hash` facade, kompatibel).
- Create workspace (nama, slug auto-generate) → creator otomatis jadi `admin`.
- Switch antar workspace (kalau user anggota di >1 workspace).
- Invite member: by existing account (lookup email) atau by email token (untuk yang belum punya akun, register dulu baru otomatis join) — role ditentukan admin saat invite.
- Accept/reject invite.
- Admin kelola member: ubah role, remove member dari workspace (trigger auto-unassign task, lihat Epic 3).

### Epic 2 — Client & Project Management
- CRUD client (admin only), scoped ke workspace aktif.
- CRUD project (admin only), FK ke client, status enum (active/done/on_hold), deadline.
- View list/detail client & project — semua role bisa lihat; programmer default view di-filter ke scoped miliknya (lihat Epic 4), tapi tidak dibatasi aksesnya untuk task-related actions.

### Epic 3 — Task Management
- CRUD task: **Admin** — semua, semua project. **Programmer** — create/edit/delete bebas di **project mana pun dalam workspace** (tidak dibatasi ke task/project miliknya sendiri). **Manager** — tidak bisa create/edit/delete, view saja.
- Assign task ke 1 programmer (nullable, bisa unassigned) — hanya Admin yang bisa assign/reassign.
- Auto-unassign: task jadi `assigned_to = null` otomatis kalau programmer yang di-assign di-remove dari workspace.
- Filter task list: status kanban, client, project, search title (port dari `TaskModel::getFiltered`).
- Status task 3 tahap: `todo`/`in_progress`/`done`, ditampilkan sebagai **Kanban board** drag & drop (lihat Epic 9 & [03-spesifikasi-dashboard.md](03-spesifikasi-dashboard.md)).
- Field baru: `menu_context` (menu/modul sistem klien yang jadi konteks task, mis. "Menu Pembayaran") dan galeri **attachment gambar** (lihat Epic 10).
- **Activity log per project**: setiap create/update/delete task dicatat (siapa/`user_by`, kapan/`modified_at`), ditampilkan di halaman Activity Log tiap project.

### Epic 4 — Role-based Visibility (Programmer Default Scope)
- Programmer default melihat (list/dashboard) hanya client & project yang punya minimal 1 task assigned ke dirinya — ini cuma default filter tampilan, bukan pembatas hak akses task (lihat Epic 3).

### Epic 5 — Meeting, Notulen & Attendee
- CRUD meeting (admin & manager), FK opsional ke project dan/atau client, field notulen (text, manual, copy-pasteable), plus daftar **attendee** (pilih member workspace yang diundang, `meeting_attendees`).
- Programmer view-only, **hanya melihat meeting di mana dia jadi attendee** (bukan semua meeting workspace).
- Galeri **attachment gambar** per meeting (lihat Epic 10).

### Epic 6 — Dashboard per Role
- Admin: stat cards + meeting terdekat + beban kerja programmer (drill-down project/task/deadline per programmer).
- Manager: sama seperti admin, read-only, tanpa aksi create/edit/delete.
- Programmer: task terdekat deadline + tombol show-all, meeting terdekat (scoped ke attendee, view), carousel task per client (expand/collapse per project).

### Epic 7 — Activity Log (Audit Trail)
- Log create/update/delete untuk task (wajib) dan workspace delete/restore (wajib untuk fitur trash). Field: subject, action, `performed_by`, `performed_at`, workspace/project context.
- Ditampilkan sebagai list read-only per project (semua role yang punya akses project itu bisa lihat log-nya).

### Epic 8 — Workspace Trash & Restore
- Delete workspace = soft-delete (masuk trash), hanya Admin/owner yang bisa lakukan.
- Restore tersedia selama ≤ 7 hari sejak dihapus (halaman Trash, tampilkan sisa waktu).
- Setelah 7 hari, scheduled job hard-delete permanen (cascade semua data terkait).
- Semua aksi delete/restore workspace tercatat di Activity Log.

### Epic 9 — Frontend Modern (Inertia + React)
- Navigasi SPA-like tanpa full reload (Inertia `<Link>`), form submit async dengan loading state, partial reload buat widget dashboard, optimistic update untuk aksi cepat (drag kanban, dsb).
- Drag & drop pakai `@dnd-kit` — dipakai wajib di **Kanban board task** (3 kolom status), opsional di reorder carousel project card.
- Dark-mode toggle dipertahankan dari CI4 v1 (sidebar + dark mode sudah ada, port konsepnya, bukan bikin dari nol).

### Epic 10 — Attachment Gambar (Task, Meeting, Note)
- Task, Meeting, dan Note masing-masing bisa punya **banyak gambar** (galeri) lewat tabel polymorphic `attachments` (lihat [01-skema-database.md](01-skema-database.md)).
- Upload via form multipart, validasi image-only + max size, disimpan di storage disk `public`. Permission upload/hapus ikut policy `update` entity induknya (tidak ada policy attachment terpisah) — lihat [02-matriks-permission.md](02-matriks-permission.md) poin 9.
- Note juga menampilkan tanggal+jam ditambahkan langsung dari `created_at` (tidak ada kolom baru, sudah otomatis tersedia).

## Out of Scope (v2 awal)

- Tidak ada notifikasi real-time/email blast otomatis (invite tetap via link in-app, bukan email job async — bisa jadi fase 2).
- Tidak ada API publik/mobile.
- Tidak ada billing/subscription per workspace (asumsi internal use dulu; kalau nanti mau dijual sebagai produk, limit member per-tier tinggal ubah config — lihat Epic 1 & [01-skema-database.md](01-skema-database.md)).

## Keputusan yang Sudah Final (2026-07-20)

Semua open question dokumen ini sudah dijawab user — ringkasan lengkap ada di [02-matriks-permission.md](02-matriks-permission.md) bagian "Keputusan Final" dan [01-skema-database.md](01-skema-database.md). Poin kunci:
1. Task edit/delete programmer: bebas lintas project dalam satu workspace, diimbangi activity log.
2. Note: eksklusif Admin/PM, programmer & manager tidak ada akses.
3. Meeting terdekat programmer: scoped ke attendee, bukan global.
4. Workspace delete: soft-delete + trash + restore 7 hari.
5. Member di-remove → task auto-unassign.
6. Limit member: tidak dibatasi (dihapus 2026-07-25).
7. Task status: Kanban 3 kolom (`todo`/`in_progress`/`done`) dengan drag & drop, bukan boolean `is_done`.
8. Dark-mode toggle CI4 tetap dipertahankan di v2.

## Open Questions Tersisa

Tidak ada lagi open question blocking — semua poin scope v2 sudah final. Pertanyaan lanjutan (misal soal billing/tier kalau mau jadi produk dijual) baru relevan kalau arah bisnis berubah dari internal tool ke SaaS publik.

## Metrik Sukses (opsional, isi kalau ada target)

- Belum didefinisikan user — bisa ditambahkan kalau ada target spesifik (mis. adoption per divisi, waktu update task, dsb).
