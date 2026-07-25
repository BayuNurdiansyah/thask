# Thask v2 — Tech Stack & Arsitektur Frontend

## Requirement User

Laravel terbaru + React, tampilan smooth/modern, ringan, minim full-page refresh, aksi asynchronous, dan siap dukung drag & drop di beberapa fitur.

## Pilihan: Laravel + Inertia.js + React

**Rekomendasi: Inertia.js**, bukan Laravel API + React SPA terpisah (Sanctum SPA auth, CORS, dsb).

Alasan:
- Satu codebase (routes/controllers Laravel tetap jadi source of truth), tidak perlu bikin REST API terpisah buat tiap resource (client/project/task/meeting) — controller langsung `return Inertia::render('Tasks/Index', [...])`.
- Navigasi antar halaman berasa SPA (no full reload) tanpa nulis routing React manual — Inertia handle history/URL, cuma swap komponen page.
- Auth session-based Laravel biasa tetap jalan (tidak perlu token/Sanctum SPA cookie dance) — cocok banget karena app ini multi-tenant workspace dengan banyak middleware role-check yang lebih gampang di server-side.
- Partial reload & prefetching (Inertia v2) cukup buat kebutuhan "async, minim refresh" — polling/partial props reload dipakai buat widget dashboard (mis. refresh "beban kerja programmer" tanpa reload seluruh halaman).
- Kalau butuh interaksi lebih granular (live toggle task, drag&drop board) tetap bisa React state lokal + `router.patch(..., {preserveState: true, preserveScroll: true})` dari Inertia, jadi UX tetap smooth tanpa harus full SPA terpisah.

**Kapan REST API terpisah relevan**: kalau nanti ada rencana mobile app native atau integrasi pihak ketiga. Untuk v2 awal (web only, internal tool), Inertia jauh lebih murah biaya development & maintenance dibanding split backend/frontend penuh.

## Stack Konkret

| Layer | Pilihan | Catatan |
|---|---|---|
| Backend framework | Laravel 11/12 (terbaru saat development mulai) | pakai starter kit resmi `laravel/breeze` varian React+Inertia sebagai base auth scaffolding, lalu dikustom buat workspace |
| Frontend | React 18/19 + Inertia.js v2 | |
| Styling | Tailwind CSS | konsisten sama UI CI4 sekarang yang katanya udah modern/dark-mode, gampang port konsep sidebar/dark-mode |
| State lokal ringan | React state/hooks bawaan + Inertia `useForm` | belum perlu Redux/Zustand kecuali carousel/kanban state jadi kompleks |
| Drag & drop | `@dnd-kit/core` + `@dnd-kit/sortable` | modern, accessible, dukung touch, lebih aktif maintenance dibanding `react-beautiful-dnd` (sudah deprecated) |
| Icon | `lucide-react` atau `@heroicons/react` | ringan, tree-shakeable |
| Build tool | Vite (default Laravel) | HMR cepat pas development |
| Testing backend | Pest/PHPUnit + Laravel feature test per Policy/route | |
| Testing frontend | (opsional v2 awal) Vitest + React Testing Library kalau nanti perlu | |
| File storage (attachment gambar) | Laravel filesystem, disk `public` (butuh `php artisan storage:link`) | cukup buat skala internal-tool; kalau nanti pindah ke server tanpa persistent disk (mis. container ephemeral), tinggal ganti disk config ke S3-compatible tanpa ubah kode aplikasi (Laravel filesystem abstraction) |
| Upload gambar di React | `<input type="file" multiple>` + Inertia `useForm` (forceFormData) atau `router.post(url, data, {forceFormData: true})` | preview thumbnail pakai `URL.createObjectURL` sebelum submit, validasi tipe/size di client juga (selain server) buat UX cepat |

## Pola Async / Minim Refresh

1. **Navigasi antar halaman**: Inertia `<Link>` (bukan `<a>` biasa) — swap komponen, tidak full reload.
2. **Form submit** (create/edit client/project/task/meeting/note): `useForm` dari Inertia, submit via `post/patch/delete`, `preserveScroll: true`, tampilkan loading state di tombol (`form.processing`).
3. **Toggle cepat** (update status task, dsb): panggil `router.patch()` dengan `only: [...]` (partial reload cuma props yang perlu di-refresh), plus optimistic UI update di React state biar user gak nunggu round-trip buat lihat perubahan.
4. **Widget dashboard yang butuh "fresh" data** (beban kerja programmer, meeting terdekat): Inertia partial reload dengan interval polling ringan (misal tiap 30-60 detik) pakai `router.reload({ only: ['workloadWidget'] })`, opsional — bukan wajib real-time/websocket di v2 awal.
5. **Drag & drop** (kalau dipakai buat reorder/kanban): `@dnd-kit` handle drag state di client, on-drop kirim `router.patch()` buat persist urutan/status baru ke server, dengan optimistic reorder di UI dulu sebelum response server datang.

## Struktur Folder (garis besar)

```
app/
  Http/Controllers/         # tetap resource controller per module (Task, Project, Client, Meeting, Note, Workspace, Member, Invite)
  Http/Middleware/EnsureWorkspaceMember.php
  Policies/                  # TaskPolicy, ProjectPolicy, dst
  Models/
  Observers/                 # TaskObserver, WorkspaceObserver (buat activity_logs & auto-unassign)
  Console/Commands/PurgeWorkspaceTrash.php

resources/
  js/
    Pages/
      Dashboard/{Admin,Manager,Programmer}.jsx
      Tasks/{Index,Edit}.jsx
      Projects/{Index,Show,Create,Edit}.jsx
      Clients/{Index,Show,Create,Edit}.jsx
      Meetings/{Index,Show,Create,Edit}.jsx
      Notes/{Edit}.jsx          # akses admin only
      Workspaces/{Index,Create,Settings,Trash}.jsx
      Members/Index.jsx
      Invites/Show.jsx
    Components/
      Carousel/ClientTaskCarousel.jsx
      KanbanBoard/{Board,Column,TaskCard}.jsx
      ProjectCard.jsx
      ActivityLogList.jsx
    Layouts/AppLayout.jsx      # sidebar + workspace switcher + dark mode (port dari CI4)
    hooks/                     # custom hooks kalau ada logic reusable (misal usePolling)
```

## Keputusan Final Terkait Stack (2026-07-20)

- **Dark-mode toggle**: dipertahankan, port konsep dari CI4 (Tailwind `dark:` variant + toggle disimpan di localStorage atau kolom preferensi user).
- **Task status**: bukan boolean `is_done`, tapi **Kanban board 3 kolom** (`todo`/`in_progress`/`done`) dengan drag & drop pakai `@dnd-kit`. Detail komponen: `<DndContext>` bungkus board, tiap kolom `<SortableContext>`, tiap card draggable — `onDragEnd` panggil `router.patch('/w/{workspace}/tasks/{task}/status', {status, position}, {preserveState: true, preserveScroll: true})` dengan optimistic reorder di state lokal dulu sebelum response server.
- **Limit member workspace**: dihapus (2026-07-25) — tidak ada validasi jumlah member lagi, workspace boleh menampung member aktif sebanyak apapun.
