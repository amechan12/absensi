<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile | Absensi Enuma Technology</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/sweetalert2/sweetalert2.min.css">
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
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <form class="form-inline ml-3">
      <h5 class="m-0 text-light">Absensi App</h5>
    </form>

    <ul class="navbar-nav ml-auto">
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

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-light-lightblue elevation-4">
    <a href="{{ route('member.dashboard') }}" class="brand-link bg-dark">
      <img src="https://absen.enumatechnology.com/enumatech.png" alt="" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Enuma Technology</span>
    </a>

    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="{{ route('member.dashboard') }}" class="nav-link">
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
    </div>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <p class="m-0 h4"><b>Profile</b></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          
          <!-- User Profile Card -->
          <div class="col-md-6 col-12 mb-3">
            <div class="card h-100">
              <div class="card-header bg-lightblue">
                <h3 class="card-title">User Profile</h3>
              </div>
              <div class="card-body p-4">
                <h6 class="text-bold">Nama :</h6>
                <h6>{{ $user->name }}</h6>
                
                <h6 class="text-bold mt-4">Grup :</h6>
                <h6>{{ $user->group ?? 'Member' }}</h6>
                
                <h6 class="text-bold mt-4">Username :</h6>
                <h6>{{ $user->username }}</h6>

                @if($user->hasFaceRegistered())
                {{-- <h6 class="text-bold mt-4">Status Wajah :</h6> --}}
                {{-- <h6><span class="badge badge-success"><i class="fas fa-check-circle"></i> Terdaftar</span></h6> --}}
                @else
                {{-- <h6 class="text-bold mt-4">Status Wajah :</h6>
                <h6><span class="badge badge-warning"><i class="fas fa-exclamation-triangle"></i> Belum Terdaftar</span></h6>
                <small class="text-muted">Hubungi admin untuk mendaftarkan wajah Anda</small> --}}
                @endif
              </div>
            </div>
          </div>

          <!-- Change Password Card -->
          <div class="col-md-6 col-12">
            <div class="card">
              <div class="card-header bg-secondary">
                <h3 class="card-title">Ganti Password</h3>
              </div>
              <form action="{{ route('member.profile.password') }}" method="POST">
                @csrf
                <div class="card-body">
                  
                  @if(session('success'))
                  <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="icon fas fa-check"></i> {{ session('success') }}
                  </div>
                  @endif

                  @if(session('error'))
                  <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="icon fas fa-ban"></i> {{ session('error') }}
                  </div>
                  @endif

                  <div class="form-group">
                    <label>Password Lama</label>
                    <input type="password" 
                           class="form-control @error('old_password') is-invalid @enderror" 
                           name="old_password" 
                           placeholder="Masukkan password lama" 
                           required>
                    @error('old_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" 
                           class="form-control @error('new_password') is-invalid @enderror" 
                           name="new_password" 
                           placeholder="Masukkan password baru (min. 6 karakter)" 
                           required>
                    @error('new_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Minimal 6 karakter</small>
                  </div>
                </div>
                <div class="card-footer">
                  <button type="submit" class="btn btn-danger">
                    <i class="fas fa-key"></i> Ganti Password
                  </button>
                </div>
              </form>
            </div>
          </div>

        </div>
      </div>
    </section>
  </div>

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

<script src="https://absen.enumatechnology.com/assets/plugins/jquery/jquery.min.js"></script>
<script src="https://absen.enumatechnology.com/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://absen.enumatechnology.com/assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="https://absen.enumatechnology.com/assets/plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="https://absen.enumatechnology.com/assets/js/adminlte.js"></script>

@if(session('success'))
<script>
  $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000
    });
    Toast.fire({
      icon: 'success',
      title: '{{ session('success') }}'
    });
  });
</script>
@endif

@if(session('error'))
<script>
  $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000
    });
    Toast.fire({
      icon: 'error',
      title: '{{ session('error') }}'
    });
  });
</script>
@endif

</body>
</html>
