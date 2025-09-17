<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= ($mode=='edit') ? 'Edit' : 'Tambah' ?> Course</title>
</head>
<body>
  <h2><?= ($mode=='edit') ? 'Edit' : 'Tambah' ?> Course</h2>

  <?php if(session()->getFlashdata('error')): ?>
    <p style="color:red"><?= esc(session()->getFlashdata('error')) ?></p>
  <?php endif; ?>

  <form action="<?= ($mode=='edit') 
      ? site_url('courses/update/'.$course['id']) 
      : site_url('courses') ?>" method="post">

        
    <?= csrf_field() ?>
    
    <p>
      <label>Kode Mata Kuliah<br>
        <input type="text" name="code" 
               value="<?= esc(old('code', $course['code'] ?? '')) ?>" required>
      </label>
    </p>
    
    <p>
      <label>Judul Mata Kuliah<br>
        <input type="text" name="title" 
               value="<?= esc(old('title', $course['title'] ?? '')) ?>" required>
      </label>
    </p>
    
    <p>
      <label>Jumlah SKS<br>
        <input type="number" name="credits" 
               value="<?= esc(old('credits', $course['credits'] ?? 0)) ?>" required>
      </label>
    </p>
    
    <p>
      <button type="submit"><?= ($mode=='edit') ? 'Update' : 'Simpan' ?></button>
      <a href="<?= site_url('courses') ?>">Batal</a>
    </p>
  </form>
</body>
</html>
