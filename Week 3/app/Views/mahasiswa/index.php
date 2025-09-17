<!doctype html>
<html>
<head><meta charset="utf-8"><title>Data Mahasiswa</title></head>
<body>
<h2>Data Mahasiswa (Admin Only)</h2>

<?php if(session()->getFlashdata('msg')): ?>
  <p><b><?= esc(session('msg')) ?></b></p>
<?php endif; ?>

<form action="<?= site_url('mahasiswa/search') ?>" method="get" style="margin-bottom:10px">
  <input type="text" name="q" placeholder="Cari NIM/Nama" value="<?= esc($q ?? '') ?>">
  <button type="submit">Search</button>
  <a href="<?= site_url('mahasiswa') ?>">Reset</a>
</form>

<p><a href="<?= site_url('mahasiswa/create') ?>">+ Tambah Mahasiswa</a></p>

<table border="1" cellpadding="6">
  <tr><th>ID</th><th>NIM</th><th>Nama</th><th>Umur</th><th>Aksi</th></tr>
  <?php foreach(($rows ?? []) as $r): ?>
  <tr>
    <td><?= esc($r['id']) ?></td>
    <td><?= esc($r['NIM']) ?></td>
    <td><?= esc($r['Nama']) ?></td>
    <td><?= esc($r['Umur']) ?></td>
    <td>
      <a href="<?= site_url('mahasiswa/edit/'.$r['id']) ?>">Edit</a> |
      <a href="<?= site_url('mahasiswa/delete/'.$r['id']) ?>" onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<p><a href="<?= site_url('admin') ?>">Kembali ke Dashboard Admin</a></p>

</body></html>
