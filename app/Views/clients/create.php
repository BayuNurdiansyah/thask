<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 max-w-xl">
  <a href="/clients" class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 mb-5 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke Klien
  </a>

  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-6">
    <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-5">Informasi Klien</h2>
    <form action="/clients" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <?php
        $inputCls = 'w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition';
        $labelCls = 'block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5';
      ?>
      <div>
        <label class="<?= $labelCls ?>">Nama <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="<?= old('name') ?>" required class="<?= $inputCls ?>" placeholder="Nama klien / institusi" />
      </div>
      <div>
        <label class="<?= $labelCls ?>">Instansi / Perusahaan</label>
        <input type="text" name="company" value="<?= old('company') ?>" class="<?= $inputCls ?>" placeholder="Nama instansi (opsional)" />
      </div>
      <div>
        <label class="<?= $labelCls ?>">Email</label>
        <input type="email" name="email" value="<?= old('email') ?>" class="<?= $inputCls ?>" placeholder="email@contoh.com" />
      </div>
      <div>
        <label class="<?= $labelCls ?>">No. Telepon</label>
        <input type="text" name="phone" value="<?= old('phone') ?>" class="<?= $inputCls ?>" placeholder="08xx" />
      </div>
      <div class="pt-2 flex gap-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-lg shadow-blue-600/20">Simpan Klien</button>
        <a href="/clients" class="text-sm text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 px-4 py-2.5 transition">Batal</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
