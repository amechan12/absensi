<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Member | Absensi Enuma Technology</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/css/adminlte.min.css">
    <link rel="icon" type="image/x-icon" href="https://absen.enumatechnology.com/enumatech.png">
</head>
<body class="hold-transition login-page" style="background-image: url('https://absen.enumatechnology.com/images/login-background2.jpg'); background-size: cover;">
<body class="hold-transition login-page">
<div class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <img src="https://absen.enumatechnology.com/enumatech.png" alt="Enuma Technology" class="brand-image" style="width: 60px; height: 60px;">
            <h1 class="h3 mt-2"><b>Enuma Technology</b></h1>
            <p class="text-muted">Masuk untuk melanjutkan</p>
        </div>
        <div class="card-body">
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="icon fas fa-ban"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="icon fas fa-check"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <form action="{{ route('member.login') }}" method="post">
                @csrf
                <div class="input-group mb-3">
                    <input type="text" 
                           class="form-control @error('username') is-invalid @enderror" 
                           placeholder="Username" 
                           name="username" 
                           value="{{ old('username') }}" 
                           required 
                           autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                    @error('username')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="input-group mb-3">
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           placeholder="Password" 
                           name="password" 
                           required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                    @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">Login</button>
                    </div>
                </div>
            </form>

            {{-- <div class="mt-3 text-center">
                <p class="mb-0">
                    <a href="{{ route('admin.login') }}" class="text-muted">
                        <small><i class="fas fa-user-shield"></i> Login sebagai Admin</small>
                    </a>
                </p>
            </div> --}}
        </div>
    </div>
</div>

<script src="https://absen.enumatechnology.com/assets/plugins/jquery/jquery.min.js"></script>
<script src="https://absen.enumatechnology.com/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://absen.enumatechnology.com/assets/js/adminlte.min.js"></script>
</body>
</html>
