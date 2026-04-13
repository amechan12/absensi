@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <p class="m-0 h4"><b>Dashboard</b></p>
    </div>
</div>

<!-- Main Content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">

            <!-- Welcome -->
            <div class="col-lg-3 col-md-6 col-12 mb-2">
                <div class="info-box h-100">
                    <div class="info-box-content">
                        <span class="info-box-text">Selamat Datang</span>
                        <h5 class="text-bold">{{ Auth::user()->name }}</h5>
                    </div>
                </div>
            </div>

            <!-- Company -->
            <div class="col-lg-6 col-12 mb-2">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center px-5">
                        <img src="https://absen.enumatechnology.com/enumatech.png" class="img-md" alt="">
                        <div class="ml-3">
                            <p class="h3 font-weight-bold m-0">Enuma Technology</p>
                            <p class="m-0">Sistem Aplikasi Manajemen Absensi</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Statistics Row -->
        <div class="row">

            <!-- Total Members -->
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $stats['total_members'] }}</h3>
                        <p>Total Anggota</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Hadir Hari Ini -->
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $stats['total_hadir'] }}</h3>
                        <p>Hadir Hari Ini</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <a href="{{ route('admin.log.index') }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Izin Hari Ini -->
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $stats['total_izin'] }}</h3>
                        <p>Izin Hari Ini</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <a href="{{ route('admin.log.index') }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-lightblue">
                        <h3 class="card-title"><i class="fas fa-bolt"></i> Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 col-6 mb-3">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-app btn-primary w-100">
                                    <i class="fas fa-user-plus"></i> Tambah Anggota
                                </a>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <a href="{{ route('admin.log.index') }}" class="btn btn-app btn-success w-100">
                                    <i class="fas fa-clipboard-list"></i> Lihat Log
                                </a>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <a href="{{ route('scanner') }}" target="_blank" class="btn btn-app btn-info w-100">
                                    <i class="fas fa-qrcode"></i> Halaman Scanner
                                </a>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <a href="{{ route('admin.profile') }}" class="btn btn-app btn-secondary w-100">
                                    <i class="fas fa-cog"></i> Pengaturan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-secondary">
                        <h3 class="card-title"><i class="fas fa-info-circle"></i> Status Sistem</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <p><strong>Laravel Version:</strong></p>
                                <p><strong>PHP Version:</strong></p>
                                <p><strong>Database:</strong></p>
                            </div>
                            <div class="col-6">
                                <p>{{ app()->version() }}</p>
                                <p>{{ phpversion() }}</p>
                                <p>{{ config('database.default') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-lightblue">
                        <h3 class="card-title"><i class="fas fa-clock"></i> Informasi Waktu</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Tanggal:</strong> {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
                        <p><strong>Waktu:</strong> <span id="current-time">{{ now()->format('H:i:s') }}</span></p>
                        <p><strong>Timezone:</strong> {{ config('app.timezone') }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script>
    // Update current time
    setInterval(function() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        $('#current-time').text(`${hours}:${minutes}:${seconds}`);
    }, 1000);
</script>
@endpush