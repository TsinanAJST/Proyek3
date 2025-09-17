<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Courses</title>
</head>
<body>
  <h2>Daftar Courses</h2>

  <?php if(session()->getFlashdata('msg')): ?>
    <p style="color:green"><?= esc(session()->getFlashdata('msg')) ?></p>
  <?php endif; ?>
  <?php if(session()->getFlashdata('error')): ?>
    <p style="color:red"><?= esc(session()->getFlashdata('error')) ?></p>
  <?php endif; ?>

  <?php if(session()->get('role_id') == 1): ?>
    <p><a href="<?= site_url('courses/create') ?>">+ Tambah Course</a></p>
  <?php endif; ?>

  <table border="1" cellpadding="6">
    <tr>
      <th>ID</th>
      <th>Code</th>
      <th>Title</th>
      <th>Credits</th>
      <th>Aksi</th>
    </tr>

    <?php foreach($courses as $c): ?>
      <tr>
        <td><?= esc($c['id']) ?></td>
        <td><?= esc($c['code']) ?></td>
        <td><?= esc($c['title']) ?></td>
        <td><?= esc($c['credits']) ?></td>
        <td>
          <a href="<?= site_url('courses/'.$c['id']) ?>">Detail</a>

          <?php if(session()->get('role_id') == 1): ?>
            | <a href="<?= site_url('courses/edit/'.$c['id']) ?>">Edit</a>
            | <a href="<?= site_url('courses/delete/'.$c['id']) ?>" onclick="return confirm('Hapus course?')">Hapus</a>
          <?php else: ?>
            | <a href="<?= site_url('enrollments/enroll/'.$c['id']) ?>">Enroll</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <p>
    <?php if(session()->get('role_id') == 1): ?>
      <a href="<?= site_url('admin') ?>">Kembali ke Dashboard Admin</a>
    <?php else: ?>
      <a href="<?= site_url('mahasiswa/dashboard') ?>">Kembali ke Dashboard Mahasiswa</a>
    <?php endif; ?>
  </p>
</body>
</html>
