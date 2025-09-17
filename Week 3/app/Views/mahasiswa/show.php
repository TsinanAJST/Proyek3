<!doctype html>
<html>
<head><meta charset="utf-8"><title>Detail Mahasiswa</title></head>
<body>
<h2>Detail Mahasiswa</h2>

<p><b>ID:</b> <?= esc($row['id']) ?></p>
<p><b>NIM:</b> <?= esc($row['NIM']) ?></p>
<p><b>Nama:</b> <?= esc($row['Nama']) ?></p>
<p><b>Umur:</b> <?= esc($row['Umur']) ?></p>

<p><a href="<?= site_url('mahasiswa') ?>">Kembali</a></p>
</body>
</html>
