<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 space-y-6">
  <a href="/projects" class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Semua Proyek
  </a>

  <?php
    $sCls = ['active' => 'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-400', 'done' => 'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400', 'on_hold' => 'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-400'];
    $sLbl = ['active' => 'Aktif', 'done' => 'Selesai', 'on_hold' => 'Ditunda'];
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
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Deadline proyek: <strong class="text-slate-600 dark:text-slate-300"><?= date('d F Y', strtotime($project['deadline'])) ?></strong></p>
        <?php endif; ?>
        <?php if ($project['description']): ?>
          <p class="text-sm text-slate-600 dark:text-slate-300 mt-2 max-w-2xl"><?= esc($project['description']) ?></p>
        <?php endif; ?>
      </div>
      <div class="flex gap-2 shrink-0">
        <a href="/projects/<?= $project['id'] ?>/edit" class="text-sm border border-slate-300 dark:border-slate-600 hover:border-blue-400 text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 px-3 py-1.5 rounded-xl transition">Edit</a>
        <a href="/projects/<?= $project['id'] ?>/delete" class="text-sm border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 px-3 py-1.5 rounded-xl transition"
           onclick="return confirm('Hapus proyek ini?')">Hapus</a>
      </div>
    </div>

    <!-- Progress -->
    <div class="flex items-center gap-3">
      <div class="flex-1 bg-slate-100 dark:bg-slate-700 rounded-full h-2.5">
        <div class="<?= $barColor ?> h-2.5 rounded-full transition-all" style="width:<?= $progress ?>%"></div>
      </div>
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

      <!-- Add Task -->
      <form action="/tasks" method="POST" class="px-5 py-3.5 border-b border-slate-100 dark:border-[#30363D] bg-slate-50 dark:bg-[#0D1117]/50">
        <?= csrf_field() ?>
        <input type="hidden" name="project_id" value="<?= $project['id'] ?>" />
        <div class="space-y-2">
          <input type="text" name="title" required placeholder="Judul task baru..."
            class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
          <div class="flex gap-2 items-end">
            <div class="flex-1">
              <label class="block text-xs text-slate-400 dark:text-slate-500 mb-1 font-medium">
                <svg class="w-3 h-3 inline -mt-0.5 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Deadline Task
              </label>
              <input type="date" name="deadline"
                class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
            </div>
            <div class="flex-1">
              <label class="block text-xs text-slate-400 dark:text-slate-500 mb-1 font-medium">
                <svg class="w-3 h-3 inline -mt-0.5 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                Jadwal Meeting
              </label>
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
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                      Meeting: <?= date('d M Y H:i', strtotime($t['meeting_at'])) ?>
                    </span>
                  <?php endif; ?>
                </div>
              </div>
              <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition shrink-0 mt-0.5">
                <a href="/tasks/<?= $t['id'] ?>/edit" class="text-xs text-slate-400 dark:text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 transition">Edit</a>
                <a href="/tasks/<?= $t['id'] ?>/delete" class="text-xs text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 transition"
                   onclick="return confirm('Hapus task ini?')">Hapus</a>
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
            class="flex-1 border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none"></textarea>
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
                  <a href="/notes/<?= $n['id'] ?>/delete" class="text-xs text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 transition"
                     onclick="return confirm('Hapus catatan ini?')">Hapus</a>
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
