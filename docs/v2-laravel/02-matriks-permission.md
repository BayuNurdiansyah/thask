# Thask v2 — Matriks Role & Permission

Role scoped per-workspace (`workspace_members.role`). Implementasi disarankan pakai Laravel Policy per model + middleware cek role dari workspace aktif (session/route-model-binding `{workspace}`).

## Matriks Ringkas

| Modul / Aksi | Programmer | Admin (PM) | Manager (Eksekutif) |
|---|:---:|:---:|:---:|
| **Client** — view list/detail | ✅ scoped* (default view) | ✅ semua | ✅ semua |
| Client — create/edit/delete | ❌ | ✅ | ❌ |
| **Project** — view list/detail | ✅ scoped* (default view) | ✅ semua | ✅ semua |
| Project — create/edit/delete | ❌ | ✅ | ❌ |
| **Task** — view list/detail | ✅ scoped* (default view), bisa buka project lain lewat browse/search | ✅ semua | ✅ semua |
| Task — create | ✅ project mana pun di workspace | ✅ | ❌ |
| Task — edit/delete | ✅ **project mana pun di workspace**, tidak dibatasi ke task/project miliknya sendiri | ✅ semua | ❌ |
| Task — assign/reassign programmer | ❌ (tidak bisa reassign ke orang lain) | ✅ | ❌ |
| **Meeting** — view list/detail | ✅ **hanya meeting yang dia jadi attendee** (bukan semua meeting workspace) | ✅ semua | ✅ semua |
| Meeting — create/edit/delete (+ atur attendees) | ❌ | ✅ | ✅ |
| **Note** (project notes) — view & CRUD | ❌ **tidak ada akses sama sekali** | ✅ (eksklusif) | ❌ **tidak ada akses sama sekali** |
| **Attachment gambar** (upload/hapus di task/meeting/note) | ✅ ikut permission Task (bebas semua project) | ✅ ikut permission masing-masing (Task/Meeting/Note) | ✅ ikut permission Meeting saja (Task & Note tetap ❌) |
| **Activity Log** (per project: create/edit/delete task, siapa+kapan) | ✅ view (project yang dia akses) | ✅ view semua | ✅ view semua |
| **Dashboard** | Versi programmer (lihat 03) | Versi admin (full) | Versi manager (read-only) |
| **Workspace settings** (edit nama) | ❌ | ✅ | ❌ |
| **Workspace delete/trash/restore** | ❌ | ✅ (soft-delete ke trash, restore dalam 7 hari) | ❌ |
| **Member management** (invite, ubah role, remove) | ❌ | ✅ | ❌ |

`*scoped` = default filter list/dashboard ke client/project yang berelasi dengan task **assigned_to** dia — ini cuma default tampilan, bukan pembatas hak akses (task edit/delete tetap bebas semua project, lihat baris di atas).

## Keputusan Final (dikonfirmasi user 2026-07-20)

1. **Task edit/delete oleh programmer**: bebas ke **project lain dalam satu workspace**, tidak dibatasi ke task assigned miliknya. Sebagai kompensasi akuntabilitas, **setiap create/edit/delete task dicatat di Activity Log** per project (`user_by` + `modified_at`, lihat `activity_logs` di [01-skema-database.md](01-skema-database.md)).
2. **Note CRUD**: **eksklusif Admin/PM**. Programmer dan Manager tidak punya akses ke Note sama sekali (menu/halaman note tidak muncul buat mereka).
3. **Meeting terdekat (programmer)**: hanya meeting yang dia diundang sebagai **attendee** (pivot `meeting_attendees`), bukan semua meeting workspace. Admin/Manager saat create/edit meeting wajib pilih member yang diundang.
4. **Workspace delete**: soft-delete → masuk trash → admin/owner bisa restore selama ≤ 7 hari (dicek dari `deleted_at` + log). Setelah 7 hari, scheduled job hard-delete permanen (cascade semua data).
5. **Auto-unassign**: kalau member di-remove dari workspace, semua task yang assigned ke dia di workspace itu otomatis jadi `assigned_to = null`.
6. **Update status task** (drag kartu kanban antar kolom todo/in_progress/done, atau reorder): ikut aturan task edit di atas — programmer bebas semua project, admin semua, manager tidak bisa (drag&drop dinonaktifkan di UI manager).
7. **Manager bikin meeting**: full akses ke semua project/client di workspace buat dikaitkan ke meeting (sama seperti admin), tidak dibatasi.
8. **Limit member workspace**: tidak ada batasan (dihapus 2026-07-25) — workspace boleh punya member aktif sebanyak apapun.
9. **Attachment gambar** (baru, 2026-07-21): tidak punya policy sendiri, ikut policy `update` dari entity induknya — attachment task pakai `TaskPolicy::update`, attachment meeting pakai `MeetingPolicy::update`, attachment note pakai `NotePolicy::update`.

## Implementasi Teknis (saran)

- Laravel Gate/Policy: `TaskPolicy`, `ProjectPolicy`, `ClientPolicy`, `MeetingPolicy`, `NotePolicy`, `WorkspacePolicy` — tiap method (`view`, `create`, `update`, `delete`) terima `(User $user, Workspace $workspace, ?Model $model)`.
- Middleware `EnsureWorkspaceMember` — resolve role dari `workspace_members` berdasar workspace aktif di route/session, taruh di request attribute biar Policy gampang akses.
- Role check helper: `$user->roleIn($workspace)` atau accessor `$request->workspaceRole`.
- Activity log: pakai Eloquent Model Observer (`TaskObserver::created/updated/deleted`) yang nulis ke `activity_logs`, jangan taruh logic logging manual di tiap controller (biar konsisten & tidak kelupaan).
- Trash purge: Laravel Scheduler (`routes/console.php` atau `app/Console/Kernel.php`) → `$schedule->command('workspace:purge-trash')->daily()`.
