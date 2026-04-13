<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | Absensi Enuma Technology</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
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
          <span class="mr-2">{{ $user->username }}</span>
          <i class="far fa-user"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">Hi, {{ $user->name }}</span>
          <div class="dropdown-divider"></div>
          <a href="{{ route('member.profile') }}" class="dropdown-item">
            <i class="fas fa-cogs mr-2"></i> User Setting
          </a>
          <a href="{{ route('member.logout') }}" class="dropdown-item" data-toggle="modal" data-target="#logoutModal">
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
    <a href="{{ route('member.dashboard') }}" class="brand-link bg-dark">
      <img src="https://absen.enumatechnology.com/enumatech.png" alt="" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Enuma Technology</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="{{ route('member.dashboard') }}" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('member.log') }}" class="nav-link">
              <i class="nav-icon fas fa-book"></i>
              <p>Log Absensi</p>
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
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- Welcome Card -->
          <div class="col-lg-6 col-12 mb-2">
            <div class="info-box h-100">
              <div class="info-box-content">
                <span class="info-box-text">Selamat Datang</span>
                <h5 class="text-bold">{{ $user->name }}</h5>
                <small>{{ $user->group ?? 'Member' }}</small>
              </div>
            </div>
          </div>

          <!-- Today Status -->
          <div class="col-lg-6 col-12 mb-2">
            <div class="info-box h-100 {{ $todayAttendance ? 'bg-success' : 'bg-warning' }}">
              <span class="info-box-icon">
                <i class="fas {{ $todayAttendance ? 'fa-check-circle' : 'fa-clock' }}"></i>
              </span>
              <div class="info-box-content">
                <span class="info-box-text">Status Hari Ini</span>
                <h5 class="text-bold">
                  @if($todayAttendance)
                    {{ ucfirst($todayAttendance->status) }} - {{ $todayAttendance->time->format('H:i') }}
                  @else
                    Belum Absen
                  @endif
                </h5>
                <small>{{ now()->isoFormat('dddd, D MMMM Y') }}</small>
              </div>
            </div>
          </div>
        </div>

        <!-- Statistics Row -->
        <div class="row">
          <div class="col-lg-3 col-md-6 col-6 mb-2">
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{ $stats['total_hadir'] }}</h3>
                <p>Total Hadir</p>
              </div>
              <div class="icon">
                <i class="fas fa-check"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-6 mb-2">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>{{ $stats['total_izin'] }}</h3>
                <p>Total Izin</p>
              </div>
              <div class="icon">
                <i class="fas fa-file-alt"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-6 mb-2">
            <div class="small-box bg-secondary">
              <div class="inner">
                <h3>{{ $stats['total_sakit'] }}</h3>
                <p>Total Sakit</p>
              </div>
              <div class="icon">
                <i class="fas fa-briefcase-medical"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-6 mb-2">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>{{ $stats['total_alpha'] }}</h3>
                <p>Total Alpha</p>
              </div>
              <div class="icon">
                <i class="fas fa-times"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Company Info -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body d-flex align-items-center justify-content-start px-5">
                <img src="https://absen.enumatechnology.com/enumatech.png" class="img-md" style="width: 80px;">
                <div class="ml-3">
                  <p class="p-0 m-0 h3 font-weight-bold">Enuma Technology</p>
                  <p class="p-0 m-0">Sistem Aplikasi Manajemen Absensi</p>
                  <small class="text-muted">Powered by UTC+1</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  
  <footer class="main-footer">
    <strong>Copyright &copy; 2026 <a href="https://enumatechnology.com">Enuma Technology</a>.</strong>
    All rights reserved.
  </footer>

  <!-- Logout Modal -->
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
          <p>Pilih Log Out untuk mengakhiri sesi.</p>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <a href="{{ route('member.logout') }}" class="btn btn-danger">Log Out</a>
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
