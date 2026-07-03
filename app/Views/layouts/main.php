<!DOCTYPE html>
<html lang="id" class="">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $title ?? 'Thask' ?> — Thask</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/output.css" />
  <script>
    (function(){
      const t = localStorage.getItem('thask-theme');
      if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
      }
    })();
  </script>
</head>
<body class="bg-slate-100 dark:bg-[#0D1117] text-slate-800 dark:text-slate-100 transition-colors duration-200" style="font-family:'Inter',sans-serif;">

<div class="flex min-h-screen">

  <!-- ====== SIDEBAR ====== -->
  <aside class="w-64 flex flex-col fixed inset-y-0 left-0 z-30
                bg-white dark:bg-[#0A0E1A]
                border-r border-slate-200 dark:border-white/5
                transition-colors duration-200">

    <!-- Logo -->
    <div class="px-5 pt-6 pb-5 border-b border-slate-100 dark:border-white/5">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-600/40 shrink-0">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
          </svg>
        </div>
        <div>
          <p class="text-slate-800 dark:text-white font-bold text-base tracking-tight leading-none">Thask</p>
          <p class="text-blue-500 dark:text-blue-400 text-[10px] font-semibold mt-0.5 tracking-wider uppercase">Task Management</p>
        </div>
      </div>
    </div>

    <!-- Nav -->
    <nav class="flex-1 px-3 py-4 overflow-y-auto">
      <p class="text-[10px] font-bold text-slate-400 dark:text-slate-600 uppercase tracking-widest px-3 mb-2">Menu</p>

      <?php
        $path = current_url(true)->getPath();
        $navItems = [
          ['href' => '/dashboard', 'label' => 'Dashboard', 'match' => '/dashboard',
           'icon'  => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
           'color' => 'from-blue-500 to-blue-700', 'glow' => 'shadow-blue-600/40'],
          ['href' => '/clients',   'label' => 'Klien',     'match' => '/clients',
           'icon'  => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
           'color' => 'from-violet-500 to-violet-700', 'glow' => 'shadow-violet-600/40'],
          ['href' => '/projects',  'label' => 'Proyek',    'match' => '/projects',
           'icon'  => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z',
           'color' => 'from-emerald-500 to-emerald-700', 'glow' => 'shadow-emerald-600/40'],
          ['href' => '/tasks',     'label' => 'Semua Task','match' => '/tasks',
           'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
           'color' => 'from-amber-500 to-amber-600', 'glow' => 'shadow-amber-500/40'],
        ];
      ?>

      <div class="space-y-0.5 mb-4">
        <?php foreach ($navItems as $item):
          $active = str_starts_with($path, $item['match']);
        ?>
          <a href="<?= $item['href'] ?>"
             class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150
                    <?= $active
                      ? 'bg-blue-50 dark:bg-white/10 text-blue-700 dark:text-white'
                      : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/5' ?>">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-all duration-150
                        <?= $active
                          ? 'bg-gradient-to-br ' . $item['color'] . ' shadow-lg ' . $item['glow']
                          : 'bg-slate-100 dark:bg-white/5 group-hover:bg-slate-200 dark:group-hover:bg-white/10' ?>">
              <svg class="w-4 h-4 <?= $active ? 'text-white' : 'text-slate-500 dark:text-slate-400 group-hover:text-slate-700 dark:group-hover:text-white' ?>"
                   fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $item['icon'] ?>"/>
              </svg>
            </div>
            <span class="text-sm font-medium"><?= $item['label'] ?></span>
            <?php if ($active): ?>
              <span class="ml-auto w-1.5 h-1.5 rounded-full bg-blue-500 dark:bg-blue-400"></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Quick Actions -->
      <p class="text-[10px] font-bold text-slate-400 dark:text-slate-600 uppercase tracking-widest px-3 mb-2 mt-2">Aksi Cepat</p>
      <div class="space-y-0.5">
        <a href="/clients/create"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150
                  text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/5">
          <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/5 group-hover:bg-slate-200 dark:group-hover:bg-white/10 flex items-center justify-center shrink-0 transition-colors">
            <svg class="w-4 h-4 text-slate-500 dark:text-slate-400 group-hover:text-slate-700 dark:group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
          </div>
          <span class="text-sm font-medium">Tambah Klien</span>
        </a>
        <a href="/projects/create"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150
                  text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/5">
          <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/5 group-hover:bg-slate-200 dark:group-hover:bg-white/10 flex items-center justify-center shrink-0 transition-colors">
            <svg class="w-4 h-4 text-slate-500 dark:text-slate-400 group-hover:text-slate-700 dark:group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
            </svg>
          </div>
          <span class="text-sm font-medium">Tambah Proyek</span>
        </a>
      </div>
    </nav>

    <!-- User & Logout -->
    <div class="px-3 py-4 border-t border-slate-100 dark:border-white/5 shrink-0">
      <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-white/5 mb-1">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white text-sm font-bold shadow-lg shadow-blue-600/30 shrink-0">
          <?= strtoupper(substr(session()->get('user_name') ?? 'U', 0, 1)) ?>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-slate-800 dark:text-white text-sm font-semibold truncate"><?= esc(session()->get('user_name') ?? '') ?></p>
          <p class="text-slate-400 dark:text-slate-500 text-xs truncate"><?= esc(session()->get('user_email') ?? '') ?></p>
        </div>
      </div>
      <a href="/logout"
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                text-slate-500 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/5">
        <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/5 group-hover:bg-red-100 dark:group-hover:bg-red-500/10 flex items-center justify-center shrink-0 transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
          </svg>
        </div>
        <span class="text-sm font-medium">Logout</span>
      </a>
    </div>
  </aside>

  <!-- ====== MAIN ====== -->
  <div class="ml-64 flex-1 flex flex-col min-h-screen">

    <!-- Topbar -->
    <header class="bg-white dark:bg-[#161B22] border-b border-slate-200 dark:border-[#30363D] px-6 py-3.5 flex items-center justify-between sticky top-0 z-20">
      <h1 class="text-base font-semibold text-slate-800 dark:text-slate-100"><?= $title ?? 'Dashboard' ?></h1>
      <div class="flex items-center gap-3">
        <span class="text-xs text-slate-400 dark:text-slate-500"><?= date('d F Y') ?></span>
        <button onclick="toggleTheme()"
          class="w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
          <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
          </svg>
          <svg class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
          </svg>
        </button>
      </div>
    </header>

    <!-- Flash Messages -->
    <div class="px-6 pt-4 space-y-2">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="flex items-center gap-2 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 rounded-xl px-4 py-3 text-sm">
          <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
          <?= esc(session()->getFlashdata('success')) ?>
        </div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="flex items-center gap-2 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-xl px-4 py-3 text-sm">
          <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
          <?= esc(session()->getFlashdata('error')) ?>
        </div>
      <?php endif; ?>
      <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-xl px-4 py-3 text-sm">
          <ul class="list-disc list-inside space-y-0.5">
            <?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    </div>

    <!-- Page Content -->
    <main class="flex-1 px-6 pb-8">
      <?= $this->renderSection('content') ?>
    </main>

  </div>
</div>

<script>
function toggleTheme() {
  const isDark = document.documentElement.classList.toggle('dark');
  localStorage.setItem('thask-theme', isDark ? 'dark' : 'light');
}
</script>

</body>
</html>
