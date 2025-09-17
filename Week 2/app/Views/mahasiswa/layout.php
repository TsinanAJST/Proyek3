<nav style="margin-bottom:12px">
  <a href="<?= site_url('/') ?>">Home</a> |
  <a href="<?= site_url('mahasiswa') ?>">Mahasiswa</a> |
  <a href="<?= site_url('mahasiswa/create') ?>">+ Tambah</a>
  <form action="<?= site_url('mahasiswa/search') ?>" method="get" style="display:inline">
    <input name="q" placeholder="Cari NIM/Nama" value="<?= esc($q ?? '') ?>">
  </form>
</nav>
