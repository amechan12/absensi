<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | Absensi Enuma Technology</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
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
            <a href="https://absen.enumatechnology.com/dashboard" class="nav-link active">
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
            <p class="m-0 h4"><b>Dashboard</b></p>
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
        <div class="col-lg-3 col-md-6 col-12 mb-2 order-lg-1 order-2">
            <div class="info-box h-100">
                

                <div class="info-box-content">
                <span class="info-box-text">Selamat Datang</span>
                <h5 class="text-bold">
                    Athala Wiksa Pradipta                </h5>
                <small>PKL SMKN 5 Surakarta</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-12 col-6 mb-2 order-lg-2 order-3">
            <div class="info-box h-100">
                <span class="info-box-icon bg-info elevation-1"
                ><i class="fas fa-list"></i
                ></span>

                <div class="info-box-content">
                <span class="info-box-text">Total Kehadiran</span>
                <h1 class="text-bold">
                    4                </h1>
                <small>Ijin 0</small>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-12 mb-2 order-lg-3 order-1">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center justify-content-start px-5">
                    <img src="https://absen.enumatechnology.com/enumatech.png" class="img-md">
                    <div class="ml-3">
                        <p class="p-0 m-0 h3 font-weight-bold">Enuma Technology</p>
                        <p class="p-0 m-0">Sistem Aplikasi Manajemen Absensi</p>
                    </div>
                </div>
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
<script src="https://absen.enumatechnology.com/assets/js/adminlte.js"></script>
</body>
</html>
