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
        $sCls = ['active' => 'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-400', 'done' => 'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400', 'on_hold' => 'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-400'];
        $sLbl = ['active' => 'Aktif', 'done' => 'Selesai', 'on_hold' => 'Ditunda'];
      ?>
      <?php foreach ($projects as $p):
        $total = (int)$p['total_tasks']; $done = (int)($p['done_tasks'] ?? 0);
        $pct   = $total > 0 ? round(($done / $total) * 100) : 0;
        $barColor = $pct >= 100 ? 'bg-green-500' : ($pct >= 60 ? 'bg-blue-600' : ($pct >= 30 ? 'bg-amber-500' : 'bg-red-500'));
      ?>
        <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-5 hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-md dark:hover:shadow-none transition-all group">
          <div class="flex items-start justify-between gap-2 mb-1">
            <a href="/projects/<?= $p['id'] ?>" class="font-bold text-slate-800 dark:text-slate-100 text-sm group-hover:text-blue-600 dark:group-hover:text-blue-400 transition leading-snug"><?= esc($p['name']) ?></a>
            <span class="shrink-0 text-xs font-medium px-2 py-0.5 rounded-full <?= $sCls[$p['status']] ?? '' ?>"><?= $sLbl[$p['status']] ?? '' ?></span>
          </div>
          <p class="text-xs text-slate-400 dark:text-slate-500 mb-4"><?= esc($p['client_name'] ?? '-') ?></p>

          <div class="flex items-center gap-2 mb-1.5">
            <div class="flex-1 bg-slate-100 dark:bg-slate-700 rounded-full h-2">
              <div class="<?= $barColor ?> h-2 rounded-full transition-all" style="width:<?= $pct ?>%"></div>
            </div>
            <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 shrink-0 w-8 text-right"><?= $pct ?>%</span>
          </div>

          <div class="flex items-center justify-between text-xs text-slate-400 dark:text-slate-500 mb-4">
            <span><?= $done ?>/<?= $total ?> task</span>
            <?php if ($p['deadline']): ?><span><?= date('d M Y', strtotime($p['deadline'])) ?></span><?php endif; ?>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-[#30363D] flex gap-3">
            <a href="/projects/<?= $p['id'] ?>" class="text-xs text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition">Detail</a>
            <a href="/projects/<?= $p['id'] ?>/edit" class="text-xs text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition">Edit</a>
            <a href="/projects/<?= $p['id'] ?>/delete" class="text-xs text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 font-medium ml-auto transition"
               onclick="return confirm('Hapus proyek ini?')">Hapus</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
