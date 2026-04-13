<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile | Absensi Enuma Technology</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
      <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/sweetalert2/sweetalert2.min.css">
    <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/css/adminlte.min.css">
  <link rel="icon" type="image/x-icon" href="https://absen.enumatechnology.com/enumatech.png">
  <style>
    .content-wrapper {
     background-image: url('https://absen.enumatechnology.com/images/menu-background2.jpg');
     background-size: 500px 500px; 
    }
  </style>
  
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-dark bg-dark">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <form class="form-inline ml-3">
      <h5 class="m-0 text-light">Absensi App</h5>
    </form>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <span class="mr-2">
            athalasmk5          </span>
          <i class="far fa-user"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">Hi, Athala Wiksa Pradipta</span>
          <div class="dropdown-divider"></div>
          <a href="https://absen.enumatechnology.com/profile" class="dropdown-item">
            <i class="fas fa-cogs mr-2"></i> User Setting
          </a>
          <a href="https://absen.enumatechnology.com/logout" class="dropdown-item" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-power-off mr-2"></i> Logout
          </a>
        </div>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-light-lightblue elevation-4">
    <!-- Brand Logo -->
    <a href="https://absen.enumatechnology.com/" class="brand-link bg-dark">
      <img src="https://absen.enumatechnology.com/enumatech.png" alt="" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Enuma Technology</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
            <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="https://absen.enumatechnology.com/dashboard" class="nav-link ">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
                      <li class="nav-item">
            <a href="https://absen.enumatechnology.com/log" class="nav-link ">
              <i class="nav-icon fas fa-book"></i>
              <p>
                Log
              </p>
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
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <p class="m-0 h4"><b>Profile</b></p>
          </div><!-- /.col -->
          <div class="col-sm-6">
                      </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
            <div class="row">
        <div class="col-md-6 col-12 mb-3">
            <div class="card h-100">
                <div class="card-header bg-lightblue">
                    <h2 class="card-title">User Profile</h2>
                </div>
                <div class="card-body p-4">
                    <h6 class="text-bold">Nama :</h6>
                    <h6>Athala Wiksa Pradipta</h6>
                    <h6 class="text-bold mt-4">Grup :</h6>
                    <h6>PKL SMKN 5 Surakarta</h6>
                    <h6 class="text-bold mt-4">username :</h6>
                    <h6>athalasmk5</h6>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-12">
            <div class="card">
                <div class="card-header bg-secondary">
                    <h2 class="card-title">Ganti Password</h2>
                </div>
                <form action="https://absen.enumatechnology.com/profile/changepass" method="POST">
                    <input type="hidden" name="csrf_test_name" value="3286d88eb2f09780e4771a4f4c7771f4">                    <div class="card-body">
                        <div class="form-group">
                            <label>Password Lama</label>
                            <input type="password" class="form-control" name="old_password" placeholder="Masukkan password lama" required value="">
                            <div class="invalid-feedback">
                                                            </div>
                        </div>
                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" class="form-control" name="new_password" placeholder="Masukkan password baru" required value="">
                            <div class="invalid-feedback">
                                                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <input type="submit" class="btn btn-danger" value="Ganti Password">
                    </div>
                </form>
            </div>
        </div>
    </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2026 <a href="https://enumatechnology.com">Enuma Technology</a>.</strong>
    All rights reserved.
  </footer>

  <div class="modal fade" id="logoutModal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Apakah kamu yakin?</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Pilih Log Out untuk mengahiri sesi.</p>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <a href="https://absen.enumatechnology.com/logout" class="btn btn-danger">Log Out</a>
        </div>
      </div>
    </div>
  </div>
  
</div>
<!-- ./wrapper -->

<script src="https://absen.enumatechnology.com/assets/plugins/jquery/jquery.min.js"></script>
<script src="https://absen.enumatechnology.com/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://absen.enumatechnology.com/assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
  <script src="https://absen.enumatechnology.com/assets/plugins/select2/js/select2.full.min.js"></script>
  <script src="https://absen.enumatechnology.com/assets/plugins/sweetalert2/sweetalert2.min.js"></script>
  <script>
    var Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
        });

          </script>
  
<script src="https://absen.enumatechnology.com/assets/js/adminlte.js"></script>
</body>
</html>
