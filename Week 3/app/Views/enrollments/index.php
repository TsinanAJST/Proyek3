<!doctype html>
<html>
<head><meta charset="utf-8"><title>My Enrollments</title></head>
<body>
<h2>My Enrollments</h2>

<?php if(session()->getFlashdata('msg')): ?>
  <p style="color:green"><?= esc(session()->getFlashdata('msg')) ?></p>
<?php endif; ?>
<?php if(session()->getFlashdata('error')): ?>
  <p style="color:red"><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<table border="1" cellpadding="6">
  <tr><th>Code</th><th>Title</th><th>Credits</th><th>Aksi</th></tr>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?= esc($r['code']) ?></td>
      <td><?= esc($r['title']) ?></td>
      <td><?= esc($r['credits']) ?></td>
      <td>
        <a href="<?= site_url('enrollments/delete/'.$r['id']) ?>" 
           onclick="return confirm('Batalkan enrollment?')">Batalkan</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<p><a href="<?= site_url('mahasiswa/dashboard') ?>">Kembali ke Dashboard</a></p>
</body>
</html>
