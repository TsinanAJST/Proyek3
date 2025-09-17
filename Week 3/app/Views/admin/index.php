<!doctype html>
<html>
<head><title>Dashboard Admin</title></head>
<body>
  <h2>Dashboard Admin</h2>
  <p>Selamat datang, <?= esc(session('username')) ?>!</p>

  <nav>
    <a href="<?= site_url('courses') ?>">Kelola Courses</a> |
    <a href="<?= site_url('mahasiswa') ?>">Kelola Mahasiswa</a> |
    <a href="<?= site_url('logout') ?>">Logout</a>
  </nav>
</body>
</html>
