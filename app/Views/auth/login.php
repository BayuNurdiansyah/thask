<!DOCTYPE html>
<html lang="id" class="">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — Thask</title>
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
  <style>body{font-family:'Inter',sans-serif;}</style>
</head>
<body class="bg-slate-100 dark:bg-[#0D1117] min-h-screen flex items-center justify-center transition-colors">

<div class="w-full max-w-sm px-4">
  <!-- Logo -->
  <div class="flex items-center justify-center gap-2.5 mb-8">
    <div class="w-11 h-11 rounded-2xl bg-blue-600 flex items-center justify-center shadow-xl shadow-blue-600/30">
      <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
      </svg>
    </div>
    <div>
      <p class="text-slate-900 dark:text-white font-bold text-xl tracking-tight leading-none">Thask</p>
      <p class="text-blue-500 text-[10px] font-medium tracking-widest mt-0.5">TASK MANAGEMENT</p>
    </div>
  </div>

  <!-- Card -->
  <div class="bg-white dark:bg-[#161B22] rounded-2xl shadow-sm border border-slate-200 dark:border-[#30363D] p-8">
    <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-1">Selamat datang kembali</h2>
    <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">Masuk ke akun Thask Anda</p>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 rounded-xl px-4 py-3 text-sm mb-5">
        <?= esc(session()->getFlashdata('success')) ?>
      </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-xl px-4 py-3 text-sm mb-5">
        <?= esc(session()->getFlashdata('error')) ?>
      </div>
    <?php endif; ?>

    <form action="/login" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email</label>
        <input type="email" name="email" value="<?= old('email') ?>" required autocomplete="email"
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
          placeholder="anda@email.com" />
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Password</label>
        <input type="password" name="password" required autocomplete="current-password"
          class="w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
          placeholder="••••••••" />
      </div>
      <button type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-2.5 text-sm transition shadow-lg shadow-blue-600/20 mt-2">
        Masuk ke Thask
      </button>
    </form>
  </div>

  <div class="flex items-center justify-center gap-3 mt-5">
    <p class="text-slate-400 text-xs">Belum punya akun? <a href="/register" class="text-blue-500 hover:text-blue-600 font-medium">Daftar</a></p>
    <button onclick="(function(){const h=document.documentElement;const d=h.classList.toggle('dark');localStorage.setItem('thask-theme',d?'dark':'light');})()"
      class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
      </svg>
    </button>
  </div>
</div>

</body>
</html>
