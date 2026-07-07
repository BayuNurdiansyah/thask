<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 space-y-5">

  <!-- Filter Bar -->
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-4">
    <form method="GET" action="/tasks" class="flex flex-wrap gap-3 items-end">

      <!-- Search -->
      <div class="flex-1 min-w-[180px]">
        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Cari task</label>
        <div class="relative">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input type="text" name="search" value="<?= esc($filters['search']) ?>" placeholder="Nama task..."
            class="w-full pl-9 pr-3 py-2 border border-slate-300 dark:border-slate-600 rounded-xl text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
        </div>
      </div>

      <!-- Status -->
      <div class="min-w-[140px]">
        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Status</label>
        <select name="status"
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
          <option value="" <?= $filters['status'] === '' ? 'selected' : '' ?>>Semua Status</option>
          <option value="pending" <?= $filters['status'] === 'pending' ? 'selected' : '' ?>>Belum Selesai</option>
          <option value="done"    <?= $filters['status'] === 'done'    ? 'selected' : '' ?>>Sudah Selesai</option>
        </select>
      </div>

      <!-- Client -->
      <div class="min-w-[180px]">
        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Klien</label>
        <select id="filter-client" name="client_id"
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
          <option value="">Semua Klien</option>
          <?php foreach ($clients as $c): ?>
            <option value="<?= $c['id'] ?>" <?= (string)$filters['client_id'] === (string)$c['id'] ? 'selected' : '' ?>>
              <?= esc($c['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Project -->
      <div class="min-w-[200px]">
        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Proyek</label>
        <select id="filter-project" name="project_id"
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3 py-2 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
          <option value="">Semua Proyek</option>
          <?php foreach ($projects as $p): ?>
            <option value="<?= $p['id'] ?>" data-client-id="<?= $p['client_id'] ?>"
              <?= (string)$filters['project_id'] === (string)$p['id'] ? 'selected' : '' ?>>
              <?= esc($p['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Actions -->
      <div class="flex gap-2">
        <button type="submit"
          class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-xl transition shadow-lg shadow-blue-600/20 font-medium">
          Filter
        </button>
        <?php if ($filters['status'] || $filters['client_id'] || $filters['project_id'] || $filters['search']): ?>
          <a href="/tasks"
            class="border border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:border-slate-400 dark:hover:border-slate-500 text-sm px-4 py-2 rounded-xl transition font-medium">
            Reset
          </a>
        <?php endif; ?>
      </div>

    </form>
  </div>

  <!-- Results -->
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D]">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-[#30363D]">
      <h2 class="font-semibold text-slate-800 dark:text-slate-100 text-sm">
        Daftar Task
      </h2>
      <span class="text-xs bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-semibold px-2.5 py-1 rounded-lg">
        <?= count($tasks) ?> task
      </span>
    </div>

    <?php if (empty($tasks)): ?>
      <div class="py-16 text-center">
        <svg class="w-12 h-12 text-slate-300 dark:text-slate-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
        </svg>
        <p class="text-slate-400 dark:text-slate-500 text-sm">Tidak ada task yang ditemukan.</p>
        <?php if ($filters['status'] || $filters['client_id'] || $filters['project_id'] || $filters['search']): ?>
          <a href="/tasks" class="text-blue-600 dark:text-blue-400 text-sm hover:underline mt-1 inline-block">Hapus filter</a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="divide-y divide-slate-50 dark:divide-[#30363D]">
        <?php foreach ($tasks as $t): ?>
          <div class="flex items-start gap-4 px-5 py-4 group hover:bg-slate-50 dark:hover:bg-[#0D1117]/40 transition">

            <!-- Checkbox toggle -->
            <a href="/tasks/<?= $t['id'] ?>/toggle" class="shrink-0 mt-0.5">
              <div class="w-5 h-5 rounded border-2 flex items-center justify-center transition
                <?= $t['is_done'] ? 'bg-green-500 border-green-500' : 'border-slate-300 dark:border-slate-500 hover:border-blue-500' ?>">
                <?php if ($t['is_done']): ?>
                  <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                  </svg>
                <?php endif; ?>
              </div>
            </a>

            <!-- Content -->
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-slate-700 dark:text-slate-200 <?= $t['is_done'] ? 'line-through text-slate-400 dark:text-slate-500' : '' ?>">
                <?= esc($t['title']) ?>
              </p>

              <!-- Project + Client -->
              <div class="flex items-center gap-1.5 mt-1 flex-wrap">
                <a href="/projects/<?= $t['project_id'] ?>"
                   class="inline-flex items-center gap-1 text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50 px-2 py-0.5 rounded-lg font-medium transition">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                  </svg>
                  <?= esc($t['project_name'] ?? '-') ?>
                </a>
                <?php if (!empty($t['client_name'])): ?>
                  <span class="text-xs text-slate-400 dark:text-slate-500">·</span>
                  <span class="text-xs text-slate-500 dark:text-slate-400"><?= esc($t['client_name']) ?></span>
                <?php endif; ?>
              </div>

              <!-- Meta badges -->
              <div class="flex items-center gap-2.5 mt-1.5 flex-wrap">
                <?php if ($t['deadline']): ?>
                  <?php
                    $daysLeft = (int)((strtotime($t['deadline']) - strtotime(date('Y-m-d'))) / 86400);
                    $deadlineCls = $t['is_done']
                      ? 'text-slate-400 dark:text-slate-500'
                      : ($daysLeft < 0
                          ? 'text-red-600 dark:text-red-400 font-semibold'
                          : ($daysLeft <= 2 ? 'text-amber-600 dark:text-amber-400 font-medium' : 'text-slate-400 dark:text-slate-500'));
                  ?>
                  <span class="inline-flex items-center gap-1 text-xs <?= $deadlineCls ?>">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <?= date('d M Y', strtotime($t['deadline'])) ?>
                    <?php if (!$t['is_done'] && $daysLeft < 0): ?>
                      <span>(terlambat)</span>
                    <?php elseif (!$t['is_done'] && $daysLeft === 0): ?>
                      <span>(hari ini)</span>
                    <?php elseif (!$t['is_done'] && $daysLeft === 1): ?>
                      <span>(besok)</span>
                    <?php endif; ?>
                  </span>
                <?php endif; ?>

                <?php if (!empty($t['meeting_at'])): ?>
                  <span class="inline-flex items-center gap-1 text-xs bg-violet-50 dark:bg-violet-900/30 text-violet-700 dark:text-violet-400 px-2 py-0.5 rounded-lg font-medium">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    Meeting: <?= date('d M Y H:i', strtotime($t['meeting_at'])) ?>
                  </span>
                <?php endif; ?>

                <?php if ($t['is_done']): ?>
                  <span class="inline-flex items-center gap-1 text-xs bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 px-2 py-0.5 rounded-lg font-medium">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    Selesai
                  </span>
                <?php endif; ?>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition shrink-0 mt-0.5">
              <a href="/tasks/<?= $t['id'] ?>/edit"
                 class="text-xs text-slate-400 dark:text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 transition">Edit</a>
              <a href="/tasks/<?= $t['id'] ?>/delete"
                 class="text-xs text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 transition"
                 onclick="return confirm('Hapus task ini?')">Hapus</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

</div>

<script>
(function () {
  const clientSel  = document.getElementById('filter-client');
  const projectSel = document.getElementById('filter-project');
  if (!clientSel || !projectSel) return;

  // Snapshot semua option proyek beserta client_id-nya sebelum dimanipulasi
  const allProjectOptions = Array.from(projectSel.options).map(opt => ({
    value:    opt.value,
    text:     opt.text,
    clientId: opt.dataset.clientId || '',
  }));

  function rebuildProjects() {
    const selectedClient  = clientSel.value;
    const currentProject  = projectSel.value;

    // Hapus semua option lalu isi ulang yang sesuai
    projectSel.innerHTML = '';
    allProjectOptions.forEach(function (opt) {
      // Tampilkan jika: opsi kosong (Semua Proyek), atau tidak ada filter klien,
      // atau proyek ini memang milik klien yang dipilih
      if (opt.value === '' || !selectedClient || opt.clientId === selectedClient) {
        const el       = document.createElement('option');
        el.value       = opt.value;
        el.text        = opt.text;
        el.dataset.clientId = opt.clientId;
        projectSel.appendChild(el);
      }
    });

    // Coba pertahankan pilihan proyek sebelumnya
    const stillExists = Array.from(projectSel.options).some(function (o) {
      return o.value === currentProject && o.value !== '';
    });
    projectSel.value = stillExists ? currentProject : '';
  }

  clientSel.addEventListener('change', rebuildProjects);

  // Jalankan saat load — handles kasus URL dengan client_id sudah ter-set
  rebuildProjects();
})();
</script>

<?= $this->endSection() ?>
