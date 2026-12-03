<?php
session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('login dulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// membatasi halaman sesuai user login
if ($_SESSION["level"] != 1 and $_SESSION["level"] != 2 and $_SESSION["level"] != 3) {
    echo "<script>
            alert('Perhatian anda tidak punya hak akses');
            document.location.href = 'index2.php';
          </script>";
    exit;
}

include_once 'config/app.php';

$data_akun = select("SELECT * FROM akun");

// tampil data berdasarkan user login
$id_akun = $_SESSION['id_akun'];
$data_bylogin = select("SELECT * FROM akun WHERE id_akun = '$id_akun'");

// jika tombol tambah di tekan jalankan script berikut
if (isset($_POST['tambah'])) {
    if (create_akun($_POST) > 0) {
        echo "<script>
            alert('Data Akun Berhasil Ditambahkan');
            document.location.href = 'crud-modal.php';
        </script>";
    } else {
        echo "<script>
            alert('Data Akun Gagal Ditambahkan');
            document.location.href = 'crud-modal.php';
        </script>";
    }
}

// jika tombol ubah di tekan jalankan script berikut
if (isset($_POST['ubah'])) {
    $id_akun  = $_POST['id_akun'];
    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $level    = $_POST['level'];

    // Query UPDATE lengkap dengan WHERE id_akun supaya tidak berubah massal
    $query = "UPDATE akun SET nama='$nama', username='$username', email='$email', password='$password', level='$level' WHERE id_akun='$id_akun'";
    $ubah  = mysqli_query($db, $query);

    if ($ubah) {
        echo "<script>
                alert('Data Akun Berhasil Diubah');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Akun Gagal Diubah');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Data Akun</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- DataTables CSS CDN -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
  <!-- Theme style (AdminLTE) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

  <style>
    .user-panel .image img {
      width: 34px;
      height: 34px;
      object-fit: cover;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar Atas -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index2.php" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <div class="brand-link text-center py-3">
      <a href="index2.php" class="text-white h4 font-weight-bold mb-0 d-block" style="letter-spacing: 1px;">CRUD PHP</a>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
        <div class="image">
          <img src="assets/img/foto.jpeg" class="img-circle elevation-2" alt="Nabila Putri Sanjaya">
        </div>
        <div class="info">
          <a href="#" class="d-block">Nabila Putri Sanjaya</a>
        </div>
      </div>

      <!-- Sidebar Search Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-header">DAFTAR MENU</li>
          <li class="nav-item">
            <a href="index2.php" class="nav-link">
              <i class="nav-icon fas fa-table"></i>
              <p>Data Barang</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="mahasiswa.php" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>Data Mahasiswa</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="crud-modal.php" class="nav-link active">
              <i class="nav-icon fas fa-user-cog"></i>
              <p>Akun</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="logout.php" class="nav-link" onclick="return confirm('Yakin ingin keluar?');">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Data Akun</h1>
          </div>
        </div>
      </div>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Tabel Data Akun</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <?php if ($_SESSION['level'] == 1) : ?>
                <button type="button" class="btn btn-primary btn-sm mb-3" data-toggle="modal" data-target="#ModalTambah">
                  <i class="fas fa-plus"></i> Tambah
                </button>
                <?php endif; ?>

                <table class="table table-bordered table-striped" id="example1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php if ($_SESSION['level'] == 1) : ?>
                        <?php foreach ($data_akun as $akun) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $akun['nama']; ?></td>
                            <td><?= $akun['username']; ?></td>
                            <td><?= $akun['email']; ?></td>
                            <td>Password Ter-enkripsi</td>
                            <td class="text-center" width="20%">
                                <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#ModalUbah<?= $akun['id_akun']; ?>">Ubah</button>
                                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#ModalHapus<?= $akun['id_akun']; ?>">Hapus</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else : ?>
                            <!-- tampil data berdasarkan user login -->
                            <?php foreach ($data_bylogin as $akun) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $akun['nama']; ?></td>
                            <td><?= $akun['username']; ?></td>
                            <td><?= $akun['email']; ?></td>
                            <td>Password Ter-enkripsi</td>
                            <td class="text-center" width="20%">
                                <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#ModalUbah<?= $akun['id_akun']; ?>">Ubah</button>
                            </td>
                        </tr> 
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Modal Tambah -->
  <div class="modal fade" id="ModalTambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="exampleModalLabel">Tambah Akun</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="" method="POST" autocomplete="off">
          <div class="modal-body">
              <div class="form-group mb-3">
                  <label for="nama">Nama</label>
                  <input type="text" name="nama" id="nama" class="form-control" required>
              </div>

              <div class="form-group mb-3">
                  <label for="username">Username</label>
                  <input type="text" name="username" id="username" class="form-control" required>
              </div>

              <div class="form-group mb-3">
                  <label for="email">Email</label>
                  <input type="email" name="email" id="email" class="form-control" required>
              </div>

              <div class="form-group mb-3">
                  <label for="password">Password</label>
                  <input type="password" name="password" id="password" class="form-control" required minlength="6">
              </div>

              <div class="form-group mb-3">
                  <label for="level">Level</label>
                  <select name="level" id="level" class="form-control" required>
                      <option value="">-- pilih level --</option>
                      <option value="1">Admin</option>
                      <option value="2">Operator Barang</option>
                      <option value="3">Operator Mahasiswa</option>
                  </select>
              </div>
          </div>

          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
              <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Hapus -->
  <?php foreach ($data_akun as $akun) : ?>
  <div class="modal fade" id="ModalHapus<?= $akun['id_akun']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="exampleModalLabel">Hapus Akun</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Yakin Ingin Menghapus Data Akun : <b><?= $akun['nama']; ?></b>?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>" class="btn btn-danger">Hapus</a>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>

  <!-- Modal Ubah -->
  <?php foreach ($data_akun as $akun) : ?>
  <div class="modal fade" id="ModalUbah<?= $akun['id_akun']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
          <div class="modal-content">
              
              <div class="modal-header bg-success text-white">
                  <h5 class="modal-title" id="exampleModalLabel">Ubah Akun</h5>
                  <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
              </div>

              <form action="" method="POST">
                  <input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">
                  <div class="modal-body">
                      
                      <div class="form-group mb-3">
                          <label for="nama" class="form-label">Nama</label>
                          <input type="text" name="nama" id="nama" class="form-control" value="<?= $akun['nama']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                          <label for="username" class="form-label">Username</label>
                          <input type="text" name="username" id="username" class="form-control" value="<?= $akun['username']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                          <label for="email" class="form-label">Email</label>
                          <input type="email" name="email" id="email" class="form-control" value="<?= $akun['email']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                          <label for="password">Password <small>(Masukkan password baru/lama)</small></label>
                          <input type="password" name="password" id="password" class="form-control" required minlength="6">
                      </div>

                      <?php if ($_SESSION['level'] == 1) : ?>
                      <div class="form-group mb-3">
                          <label for="level">Level</label>
                          <select name="level" id="level" class="form-control" required>
                              <?php $level = $akun['level']; ?>
                              <option value="1" <?= $level == '1' ? 'selected' : null ?>>Admin</option>
                              <option value="2" <?= $level == '2' ? 'selected' : null ?>>Operator Barang</option>
                              <option value="3" <?= $level == '3' ? 'selected' : null ?>>Operator Mahasiswa</option>
                          </select>
                      </div>
                      <?php else : ?>
                          <input type="hidden" name="level" value="<?= $akun['level']; ?>">
                      <?php endif; ?>
                  </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
                      <button type="submit" name="ubah" class="btn btn-success">Ubah</button>
                  </div>
              </form>
          </div>
      </div>
  </div>
  <?php endforeach; ?>

  <footer class="main-footer">
    <strong>Copyright &copy; 2026 CRUD PHP.</strong> All rights reserved.
  </footer>

</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables JS CDN -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- Script DataTables Init dengan Bahasa Indonesia -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "searching": true,
      "paging": true,
      "info": true,
      "language": {
        "sProcessing":   "Sedang memproses...",
        "sLengthMenu":   "Tampilkan _MENU_ entri",
        "sZeroRecords":  "Tidak ditemukan data yang sesuai",
        "sInfo":         "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
        "sInfoEmpty":    "Menampilkan 0 sampai 0 dari 0 entri",
        "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
        "sInfoPostFix":  "",
        "sSearch":       "Cari:",
        "sUrl":          "",
        "oPaginate": {
          "sFirst":    "Pertama",
          "sPrevious": "Sebelumnya",
          "sNext":     "Selanjutnya",
          "sLast":     "Terakhir"
        }
      }
    });
  });
</script>
</body>
</html>