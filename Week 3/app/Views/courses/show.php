<!doctype html>
<html>
<head><meta charset="utf-8"><title>Detail Course</title></head>
<body>
  <h2><?= esc($course['title']) ?></h2>
  <p><b>Code:</b> <?= esc($course['code']) ?></p>
  <p><b>Credits:</b> <?= esc($course['credits']) ?></p>
  <p><a href="<?= site_url('courses') ?>">Kembali</a></p>
</body>
</html>
