<!doctype html><html><head><meta charset="utf-8"><title>Form Mahasiswa</title></head>
<body>
<h2><?= ($mode ?? 'create') === 'edit' ? 'Edit' : 'Tambah' ?> Mahasiswa</h2>
<?php
$action = ($mode ?? 'create') === 'edit'
  ? site_url('mahasiswa/update/'.$row['id'])
  : site_url('mahasiswa');
?>
<form action="<?= $action ?>" method="post">
  <?= csrf_field() ?>
  <p>
    <label>NIM<br>
      <input name="NIM" value="<?= esc(old('NIM', $row['NIM'] ?? '')) ?>" required>
    </label>
  </p>
  <p>
    <label>Nama<br>
      <input name="Nama" value="<?= esc(old('Nama', $row['Nama'] ?? '')) ?>" required>
    </label>
  </p>
  <p>
    <label>Umur<br>
      <input type="number" name="Umur" value="<?= esc(old('Umur', $row['Umur'] ?? '')) ?>" required>
    </label>
  </p>
  <button type="submit"><?= ($mode ?? 'create') === 'edit' ? 'Update' : 'Simpan' ?></button>
  <a href="<?= site_url('mahasiswa') ?>">Batal</a>
</form>
</body></html>
