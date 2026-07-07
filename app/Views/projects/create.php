<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-4 max-w-xl">
  <a href="/projects" class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 mb-5 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke Proyek
  </a>
  <div class="bg-white dark:bg-[#161B22] rounded-2xl border border-slate-200 dark:border-[#30363D] p-6">
    <h2 class="font-semibold text-slate-800 dark:text-slate-100 mb-5">Detail Proyek Baru</h2>
    <form action="/projects" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <?php $ic = 'w-full border border-slate-300 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-sm bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition'; $lc = 'block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5'; ?>

      <div>
        <label class="<?= $lc ?>">Klien <span class="text-red-500">*</span></label>
        <select name="client_id" required class="<?= $ic ?>">
          <option value="">-- Pilih Klien --</option>
          <?php foreach ($clients as $c): ?>
            <option value="<?= $c['id'] ?>" <?= old('client_id', $selectedClientId) == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="<?= $lc ?>">Nama Proyek <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="<?= old('name') ?>" required class="<?= $ic ?>" placeholder="Nama proyek" />
      </div>
      <div>
        <label class="<?= $lc ?>">Deskripsi</label>
        <textarea name="description" rows="3" class="<?= $ic ?> resize-none" placeholder="Deskripsi singkat (opsional)"><?= old('description') ?></textarea>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="<?= $lc ?>">Status <span class="text-red-500">*</span></label>
          <select name="status" required class="<?= $ic ?>">
            <option value="active"  <?= old('status','active') === 'active'  ? 'selected':'' ?>>Aktif</option>
            <option value="on_hold" <?= old('status') === 'on_hold' ? 'selected':'' ?>>Ditunda</option>
            <option value="done"    <?= old('status') === 'done'    ? 'selected':'' ?>>Selesai</option>
          </select>
        </div>
        <div>
          <label class="<?= $lc ?>">Deadline</label>
          <input type="date" name="deadline" value="<?= old('deadline') ?>" class="<?= $ic ?>" />
        </div>
      </div>
      <div class="pt-2 flex gap-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-lg shadow-blue-600/20">Buat Proyek</button>
        <a href="/projects" class="text-sm text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 px-4 py-2.5 transition">Batal</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
