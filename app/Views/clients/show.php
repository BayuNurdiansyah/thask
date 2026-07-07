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
      <a href="/clients/<?= $client['id'] ?>/delete" class="text-sm border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 px-3 py-1.5 rounded-xl transition"
         onclick="return confirm('Hapus klien ini?')">Hapus</a>
    </div>
  </div>

  <div>
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-800 dark:text-slate-100">Proyek (<?= count($projects) ?>)</h3>
      <a href="/projects/create?client_id=<?= $client['id'] ?>" class="inline-flex items-center gap-1 text-sm text-blue-600 dark:text-blue-400 hover:underline font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Proyek
      </a>
    </div>

    <?php if (empty($projects)): ?>
      <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-8 text-center text-slate-400 dark:text-slate-500 text-sm">Belum ada proyek untuk klien ini.</div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($projects as $p):
          $total = (int)$p['total_tasks']; $done = (int)($p['done_tasks'] ?? 0);
          $pct   = $total > 0 ? round(($done / $total) * 100) : 0;
          $sCls  = ['active' => 'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-400', 'done' => 'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400', 'on_hold' => 'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-400'];
          $sLbl  = ['active' => 'Aktif', 'done' => 'Selesai', 'on_hold' => 'Ditunda'];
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
