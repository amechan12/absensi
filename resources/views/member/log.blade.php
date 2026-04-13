<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log Absensi | Absensi Enuma Technology</title>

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

    .badge-hadir {
      background-color: #28a745;
    }

    .badge-izin {
      background-color: #ffc107;
      color: #000;
    }

    .badge-sakit {
      background-color: #6c757d;
    }

    .badge-alpha {
      background-color: #dc3545;
    }

    @media print {
      .no-print {
        display: none;
      }

      .content-wrapper {
        background: none !important;
      }
    }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-dark bg-dark no-print">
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
            <span class="mr-2">{{ auth()->user()->username }}</span>
            <i class="far fa-user"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <span class="dropdown-item dropdown-header">Hi, {{ auth()->user()->name }}</span>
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
    <aside class="main-sidebar sidebar-light-lightblue elevation-4 no-print">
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
              <a href="{{ route('member.log') }}" class="nav-link active">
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
              <h4 class="m-0"><b>Log Absensi</b></h4>
            </div>
            <div class="col-sm-6 no-print">
              <div class="float-right">
                <button onclick="window.print()" class="btn btn-sm btn-secondary mr-2">
                  <i class="fas fa-print"></i> Print
                </button>
                <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#manualAttendanceModal">
                  <i class="fas fa-plus"></i> Absen Manual
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">

          <!-- Monthly Statistics -->
          <div class="row">
            <div class="col-lg-3 col-6">
              <div class="small-box bg-info">
                <div class="inner">
                  <h3>{{ $monthlyStats['hadir'] }}</h3>
                  <p>Hadir Bulan Ini</p>
                </div>
                <div class="icon"><i class="fas fa-check"></i></div>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="small-box bg-warning">
                <div class="inner">
                  <h3>{{ $monthlyStats['izin'] }}</h3>
                  <p>Izin Bulan Ini</p>
                </div>
                <div class="icon"><i class="fas fa-file-alt"></i></div>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="small-box bg-secondary">
                <div class="inner">
                  <h3>{{ $monthlyStats['sakit'] }}</h3>
                  <p>Sakit Bulan Ini</p>
                </div>
                <div class="icon"><i class="fas fa-briefcase-medical"></i></div>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="small-box bg-danger">
                <div class="inner">
                  <h3>{{ $monthlyStats['alpha'] }}</h3>
                  <p>Alpha Bulan Ini</p>
                </div>
                <div class="icon"><i class="fas fa-times"></i></div>
              </div>
            </div>
          </div>

          <!-- Cetak Laporan Card -->
          <div class="row no-print">
            <div class="col-12">
              <div class="card">
                <div class="card-header bg-success">
                  <h3 class="card-title"><i class="fas fa-file-pdf mr-2"></i> Cetak Laporan PDF</h3>
                </div>
                <div class="card-body">
                  <form action="{{ route('member.report.download') }}" method="GET">
                    <div class="row">
                      <div class="col-md-4 mb-2">
                        <label>Periode:</label>
                        <select name="periode" id="periode" class="form-control" required>
                          <option value="all">Semua Data</option>
                          <option value="today">Hari Ini</option>
                          <option value="week">Minggu Ini</option>
                          <option value="month">Bulan Ini</option>
                          <option value="custom">Custom Range</option>
                        </select>
                      </div>
                    </div>

                    <!-- Custom Range (Hidden by default) -->
                    <div class="row" id="custom-range" style="display: none;">
                      <div class="col-md-4 mb-2">
                        <label>Dari Tanggal:</label>
                        <input type="date" name="start_date" class="form-control">
                      </div>
                      <div class="col-md-4 mb-2">
                        <label>Sampai Tanggal:</label>
                        <input type="date" name="end_date" class="form-control">
                      </div>
                    </div>

                    <div class="row mt-2">
                      <div class="col-12">
                        <button type="submit" class="btn btn-success">
                          <i class="fas fa-download"></i> Download Laporan PDF
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <!-- Filter Card -->
          <div class="row no-print">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title"><i class="fas fa-filter mr-2"></i> Filter Data</h3>
                </div>
                <div class="card-body">
                  <form action="{{ route('member.log') }}" method="GET" class="form-inline">
                    <div class="form-group mr-2 mb-2">
                      <label class="mr-2">Tanggal Mulai:</label>
                      <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="form-group mr-2 mb-2">
                      <label class="mr-2">Tanggal Akhir:</label>
                      <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="form-group mb-2">
                      <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-search"></i> Filter
                      </button>
                      <a href="{{ route('member.log') }}" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                      </a>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <!-- Attendance Table -->
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header bg-lightblue">
                  <h3 class="card-title"><i class="fas fa-list mr-2"></i> Riwayat Absensi</h3>
                </div>
                <div class="card-body">
                  @if($attendances->count() > 0)
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                      <thead class="bg-light">
                        <tr>
                          <th width="5%">No</th>
                          <th width="15%">Tanggal</th>
                          <th width="10%">Waktu</th>
                          <th width="10%">Status</th>
                          <th width="10%">Confidence</th>
                          <th width="20%">Keterangan</th>
                          <th width="10%">Foto</th>
                          <th width="15%">Lokasi</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($attendances as $index => $attendance)
                        <tr>
                          <td>{{ $attendances->firstItem() + $index }}</td>
                          <td>
                            <strong>{{ $attendance->date->isoFormat('dddd') }}</strong><br>
                            <small class="text-muted">{{ $attendance->date->isoFormat('D MMMM Y') }}</small>
                          </td>
                          <td>
                            <span class="badge badge-light">
                              <i class="far fa-clock"></i> {{ $attendance->time->format('H:i:s') }}
                            </span>
                          </td>
                          <td>
                            <span class="badge badge-{{ $attendance->status }} badge-pill">
                              {{ ucfirst($attendance->status) }}
                            </span>
                          </td>
                          <td>
                            @if($attendance->confidence)
                            <span class="badge badge-info">
                              <i class="fas fa-percentage"></i> {{ round($attendance->confidence * 100, 1) }}%
                            </span>
                            @else
                            <span class="text-muted">Manual</span>
                            @endif
                          </td>
                          <td>
                            @if($attendance->notes)
                            <i class=""></i> {{ $attendance->notes }}
                            @else
                            <span class="text-muted">-</span>
                            @endif
                          </td>
                          <td>
                            @if($attendance->photo)
                            <a href="{{ asset('storage/' . $attendance->photo) }}" target="_blank" class="btn btn-sm btn-info">
                              <i class="fas fa-image"></i> Lihat
                            </a>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                          </td>
                          <td>
                            @if($attendance->location)
                            <span class="text-muted">
                              <i class="fas fa-map-marker-alt"></i> {{ $attendance->location }}
                            </span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                          </td>
                        </tr>
                        @endforeach
                      </tbody>
                      <tfoot class="bg-light">
                        <tr>
                          <td colspan="8">
                            <strong>Total: {{ $attendances->total() }} record(s)</strong>
                          </td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>

                  <!-- Pagination -->
                  <div class="mt-3 no-print">
                    {{ $attendances->appends(request()->query())->links() }}
                  </div>
                  @else
                  <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada data absensi</p>
                    @if(request()->has('start_date') || request()->has('end_date'))
                    <a href="{{ route('member.log') }}" class="btn btn-sm btn-primary">
                      <i class="fas fa-redo"></i> Lihat Semua Data
                    </a>
                    @endif
                  </div>
                  @endif
                </div>
              </div>
            </div>
          </div>

          <!-- Summary Card for Print -->
          <div class="row d-none d-print-block">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <h5>Ringkasan Absensi - {{ auth()->user()->name }}</h5>
                  <p>Periode: {{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') : 'Semua' }} - {{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') : 'Semua' }}</p>
                  <p>Dicetak pada: {{ now()->isoFormat('dddd, D MMMM Y HH:mm') }}</p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>
    </div>

    <footer class="main-footer no-print">
      <strong>Copyright &copy; 2026 <a href="https://enumatechnology.com">Enuma Technology</a>.</strong>
      All rights reserved.
    </footer>

    <!-- Manual Attendance Modal -->
    <div class="modal fade" id="manualAttendanceModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h5 class="modal-title">
              <i class="fas fa-calendar-check"></i> Absen Manual
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal">
              <span>&times;</span>
            </button>
          </div>
          <form id="manualAttendanceForm" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">

              <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Info:</strong> Absen manual hanya bisa untuk hari ini dan status Hadir, Izin, atau Sakit.
              </div>

              <div class="form-group">
                <label>Tanggal <span class="text-danger">*</span></label>
                <input type="date"
                  class="form-control"
                  id="attendance_date"
                  name="date"
                  value="{{ today()->format('Y-m-d') }}"
                  max="{{ today()->format('Y-m-d') }}"
                  required>
                <small class="text-muted">Maksimal hari ini</small>
              </div>

              <div class="form-group">
                <label>Status Absensi <span class="text-danger">*</span></label>
                <select class="form-control" id="attendance_status" name="status" required>
                  <option value="">-- Pilih Status --</option>
                  <option value="hadir">Hadir</option>
                  <option value="izin">Izin</option>
                  <option value="sakit">Sakit</option>
                </select>
                <small class="text-muted">Alpha hanya bisa diinput oleh admin</small>
              </div>

              <div class="form-group">
                <label>Keterangan</label>
                <textarea class="form-control"
                  id="attendance_notes"
                  name="notes"
                  rows="3"
                  placeholder="Masukkan keterangan (opsional)"
                  maxlength="500"></textarea>
                <small class="text-muted">Maksimal 500 karakter</small>
              </div>

              <div class="form-group">
                <label>Foto Bukti</label>
                <input type="file"
                  class="form-control-file"
                  id="attendance_photo"
                  name="photo"
                  accept="image/*">
                <small class="text-muted">Upload foto bukti absensi (opsional, maksimal 2MB, format: JPG, PNG, GIF)</small>
              </div>

              <div class="form-group">
                <label>Lokasi</label>
                <input type="text"
                  class="form-control"
                  id="attendance_location"
                  name="location"
                  placeholder="Lokasi akan diisi otomatis"
                  readonly>
                <button type="button" class="btn btn-info btn-sm mt-1" onclick="getLocation()">
                  <i class="fas fa-map-marker-alt"></i> Dapatkan Lokasi
                </button>
                <small class="text-muted">Klik tombol untuk mendapatkan lokasi saat ini</small>
              </div>

              <div class="alert alert-warning d-none" id="alreadyAttendedAlert">
                <i class="fas fa-exclamation-triangle"></i>
                Anda sudah absen pada tanggal yang dipilih!
              </div>

            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">
                <i class="fas fa-times"></i> Batal
              </button>
              <button type="submit" class="btn btn-primary" id="submitBtn">
                <i class="fas fa-save"></i> Simpan Absensi
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Apakah kamu yakin?</h4>
            <button type="button" class="close" data-dismiss="modal">
              <span>&times;</span>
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

  <script>
    $(document).ready(function() {

      // Function to get current location
      window.getLocation = function() {
        if (navigator.geolocation) {
          navigator.geolocation.getCurrentPosition(function(position) {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;
            document.getElementById('attendance_location').value = latitude + ', ' + longitude;
            Swal.fire({
              icon: 'success',
              title: 'Lokasi Didapatkan!',
              text: 'Koordinat: ' + latitude + ', ' + longitude,
              timer: 2000,
              showConfirmButton: false
            });
          }, function(error) {
            let errorMessage = 'Tidak dapat mendapatkan lokasi.';
            switch(error.code) {
              case error.PERMISSION_DENIED:
                errorMessage = 'Akses lokasi ditolak. Izinkan akses lokasi di browser Anda.';
                break;
              case error.POSITION_UNAVAILABLE:
                errorMessage = 'Informasi lokasi tidak tersedia.';
                break;
              case error.TIMEOUT:
                errorMessage = 'Waktu permintaan lokasi habis.';
                break;
            }
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: errorMessage
            });
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Geolokasi tidak didukung oleh browser ini.'
          });
        }
      };

      // Handle manual attendance form submit
      $('#manualAttendanceForm').on('submit', function(e) {
        e.preventDefault();

        var submitBtn = $('#submitBtn');
        var originalText = submitBtn.html();

        // Disable button & show loading
        submitBtn.prop('disabled', true)
          .html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
          url: '{{ route("member.attendance.store") }}',
          method: 'POST',
          data: new FormData(this),
          processData: false,
          contentType: false,
          success: function(response) {
            if (response.success) {
              // Show success message
              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: response.message,
                timer: 2000,
                showConfirmButton: false
              }).then(function() {
                // Reload page to show new attendance
                location.reload();

                $('#periode').on('change', function() {
                  const customRange = $('#custom-range');
                  if ($(this).val() === 'custom') {
                    customRange.show();
                  } else {
                    customRange.hide();
                  }
                });
              });

              // Close modal
              $('#manualAttendanceModal').modal('hide');

              // Reset form
              $('#manualAttendanceForm')[0].reset();
            }
          },
          error: function(xhr) {
            var errorMsg = 'Gagal menyimpan absensi';

            if (xhr.responseJSON && xhr.responseJSON.message) {
              errorMsg = xhr.responseJSON.message;
            }

            // Check if already attended
            if (xhr.status === 422 && errorMsg.includes('sudah absen')) {
              $('#alreadyAttendedAlert').removeClass('d-none');
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: errorMsg
              });
            }
          },
          complete: function() {
            // Re-enable button
            submitBtn.prop('disabled', false).html(originalText);
          }
        });
      });

      // Reset alert when date changes
      $('#attendance_date').on('change', function() {
        $('#alreadyAttendedAlert').addClass('d-none');
      });

      // Reset form when modal is closed
      $('#manualAttendanceModal').on('hidden.bs.modal', function() {
        $('#manualAttendanceForm')[0].reset();
        $('#alreadyAttendedAlert').addClass('d-none');
        $('#attendance_date').val('{{ today()->format("Y-m-d") }}');
      });

    });
  </script>

  @if(session('success'))
  <script>
    $(function() {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session("success") }}',
        timer: 3000,
        showConfirmButton: false
      });
    });
  </script>
  @endif

  @if(session('error'))
  <script>
    $(function() {
      Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '{{ session("error") }}',
        timer: 3000,
        showConfirmButton: false
      });
    });
  </script>
  @endif

</body>

</html>