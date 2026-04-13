@extends('admin.layout')

@section('title', 'Profile')

@section('content')
<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <p class="m-0 h4"><b>Profile</b></p>
    </div>
</div>

<!-- Main Content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            
            <!-- User Profile -->
            <div class="col-md-6 col-12 mb-3">
                <div class="card h-100">
                    <div class="card-header bg-lightblue">
                        <h2 class="card-title">User Profile</h2>
                    </div>
                    <div class="card-body p-4">
                        <h6 class="text-bold">Nama:</h6>
                        <h6>{{ $user->name }}</h6>
                        
                        <h6 class="text-bold mt-4">Role:</h6>
                        <h6>
                            <span class="badge badge-primary">{{ strtoupper($user->role) }}</span>
                        </h6>
                        
                        <h6 class="text-bold mt-4">Username:</h6>
                        <h6>{{ $user->username }}</h6>
                        
                        @if($user->group)
                        <h6 class="text-bold mt-4">Grup:</h6>
                        <h6>{{ $user->group }}</h6>
                        @endif
                        
                        {{-- <h6 class="text-bold mt-4">Terdaftar:</h6>
                        <h6>{{ $user->created_at?->isoFormat('D MMMM Y') ?? '-' }}</h6> --}}
                    </div>
                </div>
            </div>
            
            <!-- Change Password -->
            <div class="col-md-6 col-12">
                <div class="card">
                    <div class="card-header bg-secondary">
                        <h2 class="card-title">Ganti Password</h2>
                    </div>
                    <form action="{{ route('admin.change-password') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            @if(session('error_password'))
                                <div class="alert alert-danger">
                                    {{ session('error_password') }}
                                </div>
                            @endif
                            
                            @if(session('success_password'))
                                <div class="alert alert-success">
                                    {{ session('success_password') }}
                                </div>
                            @endif
                            
                            <div class="form-group">
                                <label>Password Lama <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('old_password') is-invalid @enderror" 
                                       name="old_password" placeholder="Masukkan password lama" required>
                                @error('old_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label>Password Baru <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                                       name="new_password" placeholder="Masukkan password baru" required>
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label>Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" 
                                       name="new_password_confirmation" placeholder="Konfirmasi password baru" required>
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
@endsection