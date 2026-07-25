# Thask v2 — Skema Database (Laravel / Eloquent)

Semua tabel domain (`clients`, `projects`, `tasks`, `notes`, `meetings`) sekarang **workspace-scoped** (punya `workspace_id`). `users` tetap global (satu akun bisa dipakai lintas workspace).

## ERD

```mermaid
erDiagram
    users ||--o{ workspaces : owns
    users ||--o{ workspace_members : "member of"
    workspaces ||--o{ workspace_members : has
    workspaces ||--o{ workspace_invites : has
    workspaces ||--o{ clients : scopes
    workspaces ||--o{ projects : scopes
    workspaces ||--o{ tasks : scopes
    workspaces ||--o{ meetings : scopes

    clients ||--o{ projects : has
    projects ||--o{ tasks : has
    projects ||--o{ notes : has
    projects |o--o{ meetings : "opsional"
    clients |o--o{ meetings : "opsional"
    users |o--o{ tasks : "assigned_to"
    users ||--o{ meetings : "dicatat oleh (created_by)"
    users ||--o{ tasks : "dibuat oleh (created_by)"
    meetings ||--o{ meeting_attendees : has
    users ||--o{ meeting_attendees : "diundang ke"
    workspaces ||--o{ activity_logs : scopes
    users ||--o{ activity_logs : "melakukan aksi"
    tasks ||--o{ attachments : "punya gambar"
    meetings ||--o{ attachments : "punya gambar"
    notes ||--o{ attachments : "punya gambar"
    users ||--o{ attachments : "upload oleh"

    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        timestamp email_verified_at
        timestamps created_at_updated_at
    }
    workspaces {
        bigint id PK
        varchar name
        varchar slug UK
        bigint owner_id FK
        timestamp deleted_at "nullable, soft-delete/trash"
        bigint deleted_by FK "nullable"
        timestamps created_at_updated_at
    }
    workspace_members {
        bigint id PK
        bigint workspace_id FK
        bigint user_id FK
        enum role "admin|manager|programmer"
        enum status "invited|active"
        timestamps created_at_updated_at
    }
    workspace_invites {
        bigint id PK
        bigint workspace_id FK
        varchar email
        enum role "admin|manager|programmer"
        varchar token UK
        bigint invited_by FK
        enum status "pending|accepted|expired|revoked"
        timestamp expires_at
        timestamps created_at_updated_at
    }
    clients {
        bigint id PK
        bigint workspace_id FK
        varchar name
        varchar email
        varchar phone
        varchar company
        timestamps created_at_updated_at
    }
    projects {
        bigint id PK
        bigint workspace_id FK
        bigint client_id FK
        varchar name
        text description
        enum status "active|done|on_hold"
        date deadline
        timestamps created_at_updated_at
    }
    tasks {
        bigint id PK
        bigint workspace_id FK
        bigint project_id FK
        bigint assigned_to FK "nullable, users.id"
        bigint created_by FK "users.id"
        varchar title
        text description
        varchar menu_context "nullable, menu/modul sistem klien terkait"
        enum status "todo|in_progress|done"
        int position "urutan dalam kolom kanban"
        date deadline
        timestamps created_at_updated_at
    }
    notes {
        bigint id PK
        bigint project_id FK
        text content
        bigint created_by FK
        timestamps created_at_updated_at
    }
    meetings {
        bigint id PK
        bigint workspace_id FK
        bigint project_id FK "nullable"
        bigint client_id FK "nullable"
        bigint created_by FK "users.id"
        varchar title
        datetime meeting_at
        varchar location_or_link
        text notulen
        timestamps created_at_updated_at
    }
    meeting_attendees {
        bigint id PK
        bigint meeting_id FK
        bigint user_id FK
        timestamps created_at_updated_at
    }
    activity_logs {
        bigint id PK
        bigint workspace_id FK
        bigint project_id FK "nullable"
        varchar subject_type "task|meeting|workspace|project|client"
        bigint subject_id
        enum action "created|updated|deleted|restored"
        bigint performed_by FK "users.id"
        json meta "nullable, snapshot before/after"
        timestamp performed_at
    }
    attachments {
        bigint id PK
        varchar attachable_type "Task|Meeting|Note"
        bigint attachable_id
        varchar path
        varchar original_name
        varchar mime_type
        unsignedInteger size_bytes
        bigint uploaded_by FK "users.id"
        timestamps created_at_updated_at
    }
```

## Detail Tabel Baru / Berubah

### `workspaces`
| Kolom | Tipe | Ket |
|---|---|---|
| id | bigint unsigned PK | |
| name | varchar(150) | |
| slug | varchar(150) unique | untuk URL `/w/{slug}/...` |
| owner_id | bigint unsigned FK → users.id | pembuat workspace, tidak bisa dihapus dari membership |
| deleted_at | timestamp nullable | pakai Eloquent `SoftDeletes` — workspace masuk **trash**, tidak hard-delete langsung |
| deleted_by | FK → users.id, nullable | siapa yang menghapus (dicatat juga di `activity_logs`) |
| timestamps | | |

**Trash & restore (7 hari)**: hapus workspace = soft delete (`deleted_at` diisi). Selama 7 hari, admin/owner bisa lihat halaman trash dan restore (`deleted_at` → null, log action `restored`). Scheduled command (Laravel Scheduler, jalan harian) `workspace:purge-trash` **force-delete** (cascade permanen ke clients/projects/tasks/notes/meetings/logs) workspace yang `deleted_at <= now() - 7 days`. Selama di trash, workspace tidak bisa diakses sama sekali oleh siapa pun (blocked di middleware, bukan cuma disembunyikan dari list).

### `workspace_members` (pivot users↔workspaces + role)
| Kolom | Tipe | Ket |
|---|---|---|
| id | bigint unsigned PK | |
| workspace_id | FK → workspaces.id, cascade delete | |
| user_id | FK → users.id, cascade delete | |
| role | enum(admin, manager, programmer) | default `programmer` saat invite kalau tidak diset |
| status | enum(invited, active) | `invited` = belum accept, `active` = sudah gabung |
| timestamps | | |

Unique constraint: `(workspace_id, user_id)`.

**Limit member**: tidak ada batasan jumlah member aktif per workspace (dihapus 2026-07-25, sebelumnya maksimal 10).

### `workspace_invites`
| Kolom | Tipe | Ket |
|---|---|---|
| id | bigint unsigned PK | |
| workspace_id | FK → workspaces.id | |
| email | varchar(150) | target invite (existing atau belum punya akun) |
| role | enum(admin, manager, programmer) | role yang akan diberikan saat accept |
| token | varchar(64) unique | dipakai di link invite (`/invites/{token}`) |
| invited_by | FK → users.id | |
| status | enum(pending, accepted, expired, revoked) | |
| expires_at | datetime | default +7 hari |
| timestamps | | |

Alur: kalau email sudah punya akun → sistem juga langsung buat row `workspace_members` status `invited`, user tinggal accept dari notifikasi in-app. Kalau email belum ada akun → user klik link token → form register → setelah register submit, invite di-`accept()` otomatis, baru buat `workspace_members` status `active`.

### `clients`, `projects` — tambah kolom `workspace_id` (FK → workspaces.id, cascade delete), sisanya sama seperti CI4.

### `tasks` — perubahan dari versi CI4:
- Tambah `workspace_id` (denormalized dari project, memudahkan query scope tanpa join berlapis).
- Tambah `assigned_to` (nullable FK → users.id, `on delete set null`).
- Tambah `created_by` (FK → users.id).
- Tambah `description` (text, nullable) — opsional, biar task lebih kaya konteks buat programmer.
- Tambah `menu_context` (varchar 150, nullable) — nama menu/modul di sistem klien yang jadi konteks task ini (mis. "Menu Pembayaran", "Menu Absensi"). Free text, bukan dropdown terikat master data (tiap client/project punya modul beda-beda, gak worth bikin tabel master terpisah untuk ini).
- Tambah dukungan **attachment gambar** (lihat tabel `attachments` di bawah — polymorphic, satu task boleh punya banyak gambar).
- **Ganti** `is_done` (boolean) → `status` enum(`todo`, `in_progress`, `done`), default `todo`. Mendukung **Kanban board** 3 kolom dengan drag & drop (pindah kolom = update `status`; reorder dalam kolom = update `position`). Tambah kolom `position` (integer) buat urutan card dalam satu kolom status.
- **Hapus** `meeting_at` (digantikan module `meetings` terpisah).
- **Auto-unassign**: kalau `workspace_members` row dihapus (member di-remove dari workspace), Observer/event listener otomatis `UPDATE tasks SET assigned_to = NULL WHERE assigned_to = {user_id} AND workspace_id = {workspace_id}`. Dicatat juga di `activity_logs` (action `updated`, meta: `{field: assigned_to, reason: member_removed}`).
- **Scope permission (final)**: Programmer boleh create/edit/delete task di **project mana pun dalam workspace**, tidak dibatasi ke project/task miliknya sendiri (lihat [02-matriks-permission.md](02-matriks-permission.md)). Semua create/update/delete task oleh siapa pun dicatat ke `activity_logs` scoped per project.

### `notes` — tetap seperti CI4 (FK ke project saja), tidak workspace-scoped langsung (ikut project). **Akses eksklusif Admin/PM** — programmer dan manager tidak punya akses ke note sama sekali (view maupun mutate), lihat [02-matriks-permission.md](02-matriks-permission.md). Tambah dukungan **attachment gambar** (polymorphic, lihat di bawah). Waktu ditambahkan cukup pakai `created_at` yang sudah otomatis ada (tidak perlu kolom baru) — tampilkan tanggal+jam dari situ di UI.

### `meetings` (BARU)
| Kolom | Tipe | Ket |
|---|---|---|
| id | bigint unsigned PK | |
| workspace_id | FK → workspaces.id | |
| project_id | FK → projects.id, nullable, `on delete set null` | meeting boleh tidak terikat project spesifik |
| client_id | FK → clients.id, nullable, `on delete set null` | meeting boleh tidak terikat client spesifik |
| created_by | FK → users.id | siapa yang input (admin/manager) |
| title | varchar(200) | |
| meeting_at | datetime | jadwal/tanggal meeting |
| location_or_link | varchar(255) nullable | link Zoom/Meet atau lokasi fisik |
| notulen | text nullable | hasil notulen, diisi manual, bisa di-copy-paste dari mana saja |
| timestamps | | |

Tambah dukungan **attachment gambar** (polymorphic, lihat di bawah) — misal screenshot presensi/dokumentasi meeting.

### `meeting_attendees` (BARU — pivot meeting↔users)
| Kolom | Tipe | Ket |
|---|---|---|
| id | bigint unsigned PK | |
| meeting_id | FK → meetings.id, cascade delete | |
| user_id | FK → users.id, cascade delete | |
| timestamps | | |

Unique constraint: `(meeting_id, user_id)`. Diisi admin/manager saat create/edit meeting (pilih member mana yang diundang). Widget "meeting terdekat" di dashboard programmer **hanya** menampilkan meeting yang dia jadi attendee di situ (bukan semua meeting workspace) — lihat [03-spesifikasi-dashboard.md](03-spesifikasi-dashboard.md).

### `activity_logs` (BARU — audit trail)
| Kolom | Tipe | Ket |
|---|---|---|
| id | bigint unsigned PK | |
| workspace_id | FK → workspaces.id | |
| project_id | FK → projects.id, nullable | null untuk aksi level-workspace (mis. delete/restore workspace) |
| subject_type | varchar(50) | `task`, `meeting`, `note`, `project`, `client`, `workspace` |
| subject_id | bigint unsigned | id record yang kena aksi |
| action | enum(created, updated, deleted, restored) | |
| performed_by | FK → users.id | siapa (user_by) |
| meta | json nullable | opsional: snapshot field yang berubah |
| performed_at | timestamp | kapan (modified_at) — dipakai alih-alih `created_at` supaya eksplisit |

Minimal wajib dipakai untuk: task (create/update/delete — requirement eksplisit user: "user_by + modified_at" per project) dan workspace (delete/restore untuk fitur trash). Bisa diperluas ke subject lain kalau perlu. Ditampilkan di halaman "Activity Log" per project (lihat route di [05-daftar-route-laravel.md](05-daftar-route-laravel.md)).

### `attachments` (BARU — polymorphic, dipakai Task/Meeting/Note)
| Kolom | Tipe | Ket |
|---|---|---|
| id | bigint unsigned PK | |
| attachable_type | varchar | Eloquent morph type (`App\Models\Task`, `App\Models\Meeting`, `App\Models\Note`) |
| attachable_id | bigint unsigned | id record terkait |
| path | varchar(255) | path di storage disk (`storage/app/public/attachments/...`) |
| original_name | varchar(255) | nama file asli saat upload |
| mime_type | varchar(100) | validasi cuma image (`image/jpeg`, `image/png`, `image/webp`, dst) |
| size_bytes | unsigned int | buat validasi limit ukuran file |
| uploaded_by | FK → users.id | |
| timestamps | | |

Satu record (task/meeting/note) boleh punya **banyak gambar** (galeri), relasi `morphMany`. Disimpan di Laravel filesystem disk `public` (butuh `php artisan storage:link`), divalidasi tipe file image only + max size (disarankan 5MB/file) di Form Request. **Permission upload/hapus attachment ikut permission parent-nya**: attachment task ikut `TaskPolicy::update`, attachment meeting ikut `MeetingPolicy::update`, attachment note ikut `NotePolicy::update` (admin only) — tidak ada policy attachment terpisah.

## Query Scope Penting (Eloquent, dari CI4 custom method)

- `Client::withProjectCount()` → `withCount('projects')`.
- `Project::withClientAndStats()` → `with('client')->withCount(['tasks', 'tasks as done_tasks_count' => fn($q) => $q->where('status', 'done')])`.
- `Task::getFiltered()` → query scope `scopeFilter($query, array $filters)` (status kanban, client_id via `whereHas('project')`, project_id, search title).
- `Task::getUpcomingDeadlines()` → `scopeUpcoming($query, $limit=5)`: `where('status', '!=', 'done')->whereDate('deadline','>=',today())->orderBy('deadline')->limit($limit)`.
- **Baru**: `Task::scopeKanban($projectId)` → `where('project_id',$projectId)->orderBy('position')->get()->groupBy('status')` — bentuk data 3 kolom buat board.
- **Baru**: `Project::priorityFor(User $user, role)` / `Client::priorityFor(...)` — scope dashboard/list default programmer: `whereHas('tasks', fn($q)=>$q->where('assigned_to',$user->id))`. Ini cuma default *view filter*, bukan pembatas akses — programmer tetap boleh create/edit/delete task di project lain (lewat search/browse), lihat matriks permission.
- **Baru**: `Meeting::attendedBy(User $user)` — `whereHas('attendees', fn($q)=>$q->where('user_id', $user->id))`, dipakai widget meeting terdekat programmer.
- **Baru**: `Meeting::upcoming($limit)` — mirip upcoming deadlines tapi `where('meeting_at','>=',now())->orderBy('meeting_at')`.
- **Baru**: `Task::outstandingByProgrammer($workspaceId)` — group by `assigned_to`, count `status != 'done'`, buat widget "list programmer + jumlah outstanding task" di dashboard admin/manager.
- **Baru**: `ActivityLog::forProject($projectId)` — `where('project_id',$projectId)->latest('performed_at')->with('performer')`.
