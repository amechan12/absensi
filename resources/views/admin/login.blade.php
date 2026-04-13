<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Absensi Enuma Technology</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="icon" type="image/x-icon" href="https://absen.enumatechnology.com/enumatech.png">
</head>

<body class="hold-transition login-page" style="background-image: url('https://absen.enumatechnology.com/images/login-background2.jpg'); background-size: cover;">
  <div class="login-box">
    <div class="card card-outline card-primary">
      <div class="card-header text-center">
        <h3>Dashboard Sistem Absensi</h3>
        <img src="https://absen.enumatechnology.com/enumatech2.png" alt="" style="width: 200px">
      </div>
      <div class="card-body">
        <p class="login-box-msg">Masuk untuk melanjutkan</p>

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
          {{ session('error') }}
          <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="post">
          @csrf
          <div class="input-group mb-3">
            <input type="text" class="form-control @error('username') is-invalid @enderror"
              placeholder="Username" name="username" value="{{ old('username') }}" autocomplete="off" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
            @error('username')
            <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="input-group mb-3">
            <input type="password" class="form-control @error('password') is-invalid @enderror"
              placeholder="Password" name="password" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
            @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-primary btn-block">Masuk</button>
            </div>
          </div>
        </form>

        <div class="mt-3 text-center">
          <a href="{{ route('member.login') }}" class="text-sm">
            <i class="fas fa-qrcode"></i> Halaman Absensi Member
          </a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>

</html>