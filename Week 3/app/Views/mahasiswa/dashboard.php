<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard Mahasiswa</title>
</head>
<body>
  <h2>Dashboard Mahasiswa</h2>
  <p>Selamat datang, <?= esc(session('username')) ?>!</p>

  <nav>
    <a href="<?= site_url('courses') ?>">Lihat Courses</a> |
    <a href="<?= site_url('enrollments') ?>">My Enrollments</a> |
    <a href="<?= site_url('logout') ?>">Logout</a>
  </nav>

  <p>Silakan pilih menu di atas untuk mulai belajar 🚀</p>
</body>
</html>
