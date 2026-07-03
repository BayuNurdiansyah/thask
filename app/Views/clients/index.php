<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4">
  <div class="flex items-center justify-between mb-5">
    <p class="text-sm text-slate-500 dark:text-slate-400"><?= count($clients) ?> klien terdaftar</p>
    <a href="/clients/create" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition shadow-lg shadow-blue-600/20">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Tambah Klien
    </a>
  </div>

  <?php if (empty($clients)): ?>
    <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-12 text-center">
      <svg class="w-12 h-12 text-slate-300 dark:text-slate-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      <p class="text-slate-500 dark:text-slate-400 text-sm">Belum ada klien. <a href="/clients/create" class="text-blue-600 dark:text-blue-400 font-medium hover:underline">Tambah sekarang</a></p>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
      <?php
        $avatarColors = [
          'from-blue-500 to-blue-700', 'from-violet-500 to-violet-700',
          'from-emerald-500 to-emerald-700', 'from-pink-500 to-pink-700',
          'from-amber-500 to-amber-600', 'from-cyan-500 to-cyan-700',
          'from-rose-500 to-rose-700', 'from-indigo-500 to-indigo-700',
        ];
        $i = 0;
      ?>
      <?php foreach ($clients as $c):
        $color = $avatarColors[$i % count($avatarColors)]; $i++;
      ?>
        <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-5 hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-md transition-all group">
          <div class="flex items-start gap-3 mb-4">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br <?= $color ?> flex items-center justify-center text-white font-bold text-sm shadow-lg shrink-0">
              <?= strtoupper(substr($c['name'], 0, 2)) ?>
            </div>
            <div class="min-w-0 flex-1">
              <a href="/clients/<?= $c['id'] ?>" class="font-semibold text-slate-800 dark:text-slate-100 text-sm group-hover:text-blue-600 dark:group-hover:text-blue-400 transition block leading-tight"><?= esc($c['name']) ?></a>
              <?php if ($c['company']): ?><p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5"><?= esc($c['company']) ?></p><?php endif; ?>
            </div>
          </div>

          <div class="flex items-center justify-between mb-4">
            <span class="inline-flex items-center gap-1.5 text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 font-semibold px-2.5 py-1 rounded-lg">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
              <?= $c['project_count'] ?> proyek
            </span>
            <?php if ($c['email']): ?><span class="text-xs text-slate-400 dark:text-slate-500 truncate ml-2"><?= esc($c['email']) ?></span><?php endif; ?>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-[#30363D] flex items-center gap-3">
            <a href="/clients/<?= $c['id'] ?>" class="text-xs text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition">Detail</a>
            <a href="/clients/<?= $c['id'] ?>/edit" class="text-xs text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition">Edit</a>
            <a href="/clients/<?= $c['id'] ?>/delete" class="text-xs text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 font-medium ml-auto transition"
               onclick="return confirm('Hapus klien ini?')">Hapus</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
