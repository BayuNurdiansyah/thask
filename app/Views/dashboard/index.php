<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 space-y-6">

  <!-- Stats -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <?php
      $stats = [
        ['label' => 'Total Klien',  'value' => $totalClients,  'href' => '/clients',        'from' => 'from-blue-500',   'to' => 'to-blue-700',   'glow' => 'shadow-blue-500/30',   'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['label' => 'Total Proyek', 'value' => $totalProjects, 'href' => '/projects',       'from' => 'from-emerald-500','to' => 'to-emerald-700', 'glow' => 'shadow-emerald-500/30','icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
        ['label' => 'Total Task',   'value' => $totalTasks,    'href' => '/tasks',          'from' => 'from-violet-500', 'to' => 'to-violet-700', 'glow' => 'shadow-violet-500/30', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
        ['label' => 'Task Selesai', 'value' => $doneTasks,     'href' => '/tasks?status=done','from' => 'from-amber-500','to' => 'to-amber-600',  'glow' => 'shadow-amber-500/30',  'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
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
