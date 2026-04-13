<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log | Absensi Enuma Technology</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
      <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <!-- <link rel="stylesheet" href="https://absen.enumatechnology.com/assets/plugins/datatables/responsive.bootstrap4.css"/> -->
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
            <a href="https://absen.enumatechnology.com/log" class="nav-link active">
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
            <p class="m-0 h4"><b>Log</b></p>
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
        <div class="col-md-6 col-12">
            <div class="card">
                <div class="card-body row">
                    <div class="col-6">
                        <h5>Status Kehadiran Hari Ini</h5>
                                                    <h4 class="text-bold text-success">Hadir (Online)</h4>
                                            </div>
                    <div class="col-6">
                        <button onclick="logModal();" class="btn btn-success btn-lg mt-1"><i class="fas fa-pen"></i> Tulis log hari ini</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-12">
            <div class="card">
                <div class="card-body row">
                    <div class="col-lg-4 col-6 ">
                        <h5>Total Kehadiran</h5>
                        <h4 class="text-bold">4</h4>
                    </div>
                    <div class="col-lg-4 col-6">
                        <h5>Total Hadir Online</h5>
                        <h4 class="text-bold">3</h4>
                    </div>
                    <div class="col-lg-4 col-6">
                        <h5>Total Izin</h5>
                        <h4 class="text-bold">0</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-lightblue">
                    <h2 class="card-title">Kehadiran dan Laporan Anggota</h2>
                </div>
                <div class="card-body">
                    <div class="card card-body">
                        <div class="row">
                            <div class="col-xl-3 col-4">
                                <div class="form-group">
                                    <label>Dari</label>
                                    <input type="date" class="form-control" id="start_date" onchange="pilih_custom()">
                                </div>
                            </div>
                            <div class="col-xl-3 col-4">
                                <div class="form-group">
                                    <label>Sampai</label>
                                    <input type="date" class="form-control" id="end_date" onchange="pilih_custom()">
                                </div>
                            </div>
                            <div class="col-xl-3 col-4">
                                <div class="form-group">
                                    <label>Filter</label>
                                    <select class="form-control" id="filter" onchange="filter()">
                                        <option value="all">Semua</option>
                                        <option value="7">7 Hari Terakhir</option>
                                        <option value="30">30 Hari Terakhir</option>
                                        <option value="thismonth">Bulan Ini</option>
                                        <option value="lastmonth">Bulan Kemarin</option>
                                        <option value="custom">Kustom</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-3 col-12">
                                <label>&nbsp;</label><br>
                                <button class='btn btn-secondary' onclick="printModal()"><i class="fas fa-print"></i> Print</button>
                        </div>
                    </div>
                    <div class="table-responsive mt-4">
                        <table id="tabel-absensi" class='table table-bordered'>
                            <thead>
                                <tr>
                                    <th width="100px">Tanggal</th>
                                    <th width="100px">Status</th>
                                    <th width="100px">Keterangan</th>
                                    <th width="200px">Waktu</th>
                                    <th width="150px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                        </table>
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
  <div class="modal fade" id="logModal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="overlay" id="overlaylog">
            <i class="fas fa-2x fa-sync fa-spin"></i>
        </div>
        <div class="modal-header">
          <h4 class="modal-title"><i class="fas fa-pen mr-2"></i> Tulis Log</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div id='form_log'>
            <form method="post" action="https://absen.enumatechnology.com/log" id="form-log" enctype="multipart/form-data">
                <input type="hidden" name="csrf_test_name" value="3286d88eb2f09780e4771a4f4c7771f4">                <div class="form-group">
                    <label>Aktivitas</label>
                    <input type="text" id="activity_text" name="activity" class="form-control" autocomplete="off">
                    <div class="invalid-feedback" id="err-activity">
                    </div>
                </div>
                <label>Deskripsi</label>
                <textarea id="description_text" name="description" class="form-control"></textarea>
                <div class="mt-3" id="ss_log">
                    <label>Screenshot bukti</label>
                    <img src="" id="image_ss" class="w-100 mb-2"></img>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" name="image" id="customFile" accept="image/jpg, image/jpeg, image/png">
                        <label class="custom-file-label" for="customFile">Choose file</label>
                        <div class="invalid-feedback" id="err-upload">
                        </div>
                    </div>
                </div>
            </form>
          </div>
          <div id='error_log'>
            <p id="error_msg" class="text-center mt-2"></p>
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-info" id="btn-submit" onclick="logSubmit()">Simpan</button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="editModal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="overlay" id="overlaylogedit">
            <i class="fas fa-2x fa-sync fa-spin"></i>
        </div>
        <div class="modal-header">
          <h4 class="modal-title"><i class="fas fa-pen mr-2"></i> Edit Log</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div id='edit_log'>
            <table>
              <tr>
                <th width="100px">Tanggal</th>
                <td> : </td>
                <td id="date-edit"></td>
              </tr>
              <tr>
                <th>Status</th>
                <td> : </td>
                <td id="status-edit"></td>
              </tr>
            </table>
            <form method="post" action="https://absen.enumatechnology.com/log/edit" id="form-editlog" enctype="multipart/form-data">
              <input type="hidden" name="csrf_test_name" value="3286d88eb2f09780e4771a4f4c7771f4">              <input type="hidden" name="id" id="id_edit">
              <div class="form-group">
                  <label>Aktivitas</label>
                  <input type="text" id="activity_edit" name="activity" class="form-control" autocomplete="off">
                  <div class="invalid-feedback" id="err-activity-edit">
                  </div>
              </div>
              <label>Deskripsi</label>
              <textarea id="description_edit" name="description" class="form-control"></textarea>
            </form>
          </div>
          <div id='error_edit'>
            <p id="erroredit_msg" class="text-center mt-2"></p>
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-info" id="btn-submit" onclick="editlogSubmit()">Simpan</button>
        </div>
      </div>
    </div>
  </div>
<div class="modal fade" id="showLogModal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="overlay" id="overlayshowlog">
            <i class="fas fa-2x fa-sync fa-spin"></i>
        </div>
        <div class="modal-header">
          <h4 class="modal-title" id="title-ijin"><i class="fas fa-info mr-2"></i> Detail Log</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div id='detail_log'>
                <table>
                    <tr>
                        <th width="100px">Tanggal</th>
                        <td> : </td>
                        <td id="date-text"></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td> : </td>
                        <td id="status-text"></td>
                    </tr>
                    <tr>
                        <th>Aktivitas</th>
                        <td> : </td>
                        <td id="activity-text"></td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td> : </td>
                        <td id="description-text"></td>
                    </tr>
                </table>
                <img src="" id="ss_image" class="w-100 mt-2">
            </div>
            <div id='error_log2'>
                <p id="error_msg2" class="text-center"></p>
            </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Oke</button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="printModal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="title-ijin"><i class="fas fa-print"></i> Pengaturan Cetak</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="" method="POST" id="print_form" target="_blank">
            <input type="hidden" name="id" value="3c73383f-b575-4a25-86ce-e52e51ae549d">
            <input type="hidden" name="min" id="min">
            <input type="hidden" name="max" id="max">
            <div class="form-group">
                <label>Filter</label>
                <p id="filter-text">Semua</p>
            </div>
            <div class="form-group">
                <label>Urutkan data dari</label>
                <select name="order_by" class="form-control">
                    <option value="1">Tanggal - ASC</option>
                    <option value="2">Tanggal - DESC</option>
                    <option value="4">Status - ASC</option>
                    <option value="4">Status - DESC</option>
                </select>
            </div>
            <div class="form-group">
                <label>Data yang ditampilkan</label>
                <select name="data_show" class="form-control">
                    <option value="1">Absensi dan Log</option>
                    <option value="2">Absensi</option>
                    <option value="3">Log</option>
                </select>
            </div>
            <div class="form-group">
                <label>Format</label>
                <select name="format" class="form-control" id="format_print">
                    <option value="pdf">Pdf</option>
                    <option value="xls">Excel</option>
                </select>
            </div>
          </form>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="button" onclick="print()" class="btn btn-info"><i class="fas fa-print"></i> Print</button>
        </div>
      </div>
    </div>
  </div>

</div>
<!-- ./wrapper -->

<script src="https://absen.enumatechnology.com/assets/plugins/jquery/jquery.min.js"></script>
<script src="https://absen.enumatechnology.com/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://absen.enumatechnology.com/assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <script src="https://absen.enumatechnology.com/assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="https://absen.enumatechnology.com/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://absen.enumatechnology.com/assets/plugins/sweetalert2/sweetalert2.min.js"></script>
    <script src="https://absen.enumatechnology.com/assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
    <script>
        var absenonline;
        var preventabsenimages;
        var thereisimage;
        $(function () {
            bsCustomFileInput.init();
        });
        function printModal() {
            $('#printModal').modal();
        }

        function print() {
            format = $('#format_print').val()
            if (format == 'xls') {
                $('#print_form').attr('action', 'https://absen.enumatechnology.com/attendance/printxls');
                document.getElementById('print_form').submit();
            } else {
                $('#print_form').attr('action', 'https://absen.enumatechnology.com/attendance/printpdf');
                document.getElementById('print_form').submit();
            }
        }

        function editLog(id) {
            $('#editModal').modal();
            $('#overlaylogedit').show();
            $.ajax({
                url: "https://absen.enumatechnology.com//log/getdata/"+id,
                type: "GET",
                dataType: "json",
                success: function(response) {
                    activity = document.getElementById("activity_edit");
                    $('#error_edit').hide();
                    $('#edit_log').show();
                    $('#date-edit').html(response.date);
                    $('#status-edit').html(response.status_id);
                    $('#activity_edit').val(response.activity);
                    $('#id_edit').val(response.id);
                    $('#description_edit').html(response.description);
                    $('#btn-submit').show();
                    $('#overlaylogedit').hide();
                    if(activity.classList.contains('is-invalid')) {
                        activity.classList.remove('is-invalid');
                    }
                },
                error: function(xhr, status, error) {
                    if (status === 'timeout') {
                        $('#erroredit_msg').html('TimeoutError: Permintaan melebihi waktu yang ditentukan.');;
                    } else if (status === 'abort') {
                        $('#erroredit_msg').html('AbortError: Permintaan dibatalkan.');
                    } else if (status === 'parsererror') {
                        $('#erroredit_msg').html('ParseError: Gagal mem-parsing data JSON.');
                    } else if (xhr.status === 0) {
                        $('#erroredit_msg').html('NetworkError: Tidak dapat terhubung ke server. Periksa koneksi internet.');
                    } else if (xhr.status >= 400 && xhr.status < 600) {
                        $('#erroredit_msg').html(`ServerError (Status ${xhr.status}): ${error}`);
                    } else {
                        $('#erroredit_msg').html(`UnexpectedError: ${status} - ${error}`);
                    }
                    $('#error_edit').show();
                    $('#edit_log').hide();
                    $('#btn-submit').hide();
                    $('#overlaylogedit').hide();
                },
                timeout: 5000
            });
        }

        function showLog(id) {
            $('#overlayshowlog').show();
            $('#showLogModal').modal();
            $.ajax({
                url: "https://absen.enumatechnology.com//log/getdata/"+id,
                type: "GET",
                dataType: "json",
                success: function(response) {
                    $('#error_log2').hide();
                    $('#detail_log').show();
                    $('#date-text').html(response.date);
                    $('#status-text').html(response.status_id);
                    $('#activity-text').html(response.activity);
                    $('#description-text').html(response.description);
                    if(response.image != '') {
                        $("#ss_image").attr("src","https://absen.enumatechnology.com/images/data/"+response.user_id+"/"+response.image);
                        $('#ss_image').show();
                    } else {
                        $('#ss_image').hide();
                    }
                    $('#btn-submit').show();
                    $('#overlayshowlog').hide();
                },
                error: function(xhr, status, error) {
                    if (status === 'timeout') {
                        $('#error_msg2').html('TimeoutError: Permintaan melebihi waktu yang ditentukan.');;
                    } else if (status === 'abort') {
                        $('#error_msg2').html('AbortError: Permintaan dibatalkan.');
                    } else if (status === 'parsererror') {
                        $('#error_msg2').html('ParseError: Gagal mem-parsing data JSON.');
                    } else if (xhr.status === 0) {
                        $('#error_msg2').html('NetworkError: Tidak dapat terhubung ke server. Periksa koneksi internet.');
                    } else if (xhr.status >= 400 && xhr.status < 600) {
                        $('#error_msg2').html(`ServerError (Status ${xhr.status}): ${error}`);
                    } else {
                        $('#error_msg2').html(`UnexpectedError: ${status} - ${error}`);
                    }
                    // console.log(xhr.status)
                    // $('#error_msg').html('Something wrong with server');
                    $('#error_log2').show();
                    $('#detail_log').hide();
                    $('#btn-submit').hide();
                    $('#overlayshowlog').hide();
                },
                timeout: 5000
            });
        }

        var Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
        });

        
        
        function editlogSubmit()
        {
            activity = document.getElementById("activity_edit");
            if (activity.value == "") {
                if(!activity.classList.contains('is-invalid')) {
                    activity.classList.add('is-invalid');
                }
                $('#err-activity-edit').html("Aktivitas belum di isi");
            } else {
                if(activity.classList.contains('is-invalid')) {
                    activity.classList.remove('is-invalid');
                }
            }
            if(activity.value != "") {
                document.getElementById('form-editlog').submit();
            }
        }

        function logSubmit()
        {
            activity = document.getElementById("activity_text");
            upload = document.getElementById("customFile");
            
            validimage = ['image/gif', 'image/jpeg', 'image/png'];

            if (activity.value == "") {
                if(!activity.classList.contains('is-invalid')) {
                    activity.classList.add('is-invalid');
                }
                $('#err-activity').html("Aktivitas belum di isi");
            } else {
                if(activity.classList.contains('is-invalid')) {
                    activity.classList.remove('is-invalid');
                }
            }

            if (upload.files.length == 0 && absenonline == true && preventabsenimages == true) {
                if(!upload.classList.contains('is-invalid')) {
                    upload.classList.add('is-invalid');
                }
                $('#err-upload').html("File upload belum di pilih");
            } else if(upload.files.length != 0 && absenonline == true && preventabsenimages == true) {
                file = upload.files[0];
                fileType = file['type'];
                if (!validimage.includes(fileType)) {
                    if(!upload.classList.contains('is-invalid')) {
                        upload.classList.add('is-invalid');
                    }
                    $('#err-upload').html("File yang dipilih bukan image");
                } else {
                    if(upload.classList.contains('is-invalid')) {
                        upload.classList.remove('is-invalid');
                    }
                }
            }
            if (absenonline == false) {
                if(activity.value != "") {
                    document.getElementById('form-log').submit();
                }
            } else {
                if(activity.value != "" && upload.files.length != 0 && validimage.includes(fileType)) {
                    document.getElementById('form-log').submit();
                }
            }
        }


        function logModal() {
            $('#overlaylog').show();
            $('#logModal').modal();
            $.ajax({
                url: "https://absen.enumatechnology.com//log/getdata",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    if(response.status == 'success') {
                        absenonline = false;
                        $('#error_log').hide();
                        $('#form_log').show();
                        $('#ss_log').hide();
                        $('#activity_text').val(response.activity);
                        $('#description_text').html(response.description);
                        $('#image_ss').show();
                        $('#btn-submit').show();
                        $('#overlaylog').hide();
                    } else if(response.status == 'online') {
                        absenonline = true;
                        $('#error_log').hide();
                        $('#form_log').show();
                        $('#ss_log').show();
                        $('#activity_text').val(response.activity);
                        $('#description_text').html(response.description);
                        if(response.image != "") {
                            preventabsenimages = false;
                            thereisimage = true;
                            $("#image_ss").attr("src","https://absen.enumatechnology.com/images/data/"+response.user_id+"/"+response.image);
                            $('#image_ss').show();
                        } else {
                            preventabsenimages = true;
                            thereisimage = false;
                            $('#image_ss').hide();
                        }
                        if(response.message != "") {
                            $('#error_msg').html(response.message);
                            $('#error_log').show();
                        } else {
                            $('#error_log').hide();
                        }
                        $('#btn-submit').show();
                        $('#overlaylog').hide();
                    } else {
                        $('#error_msg').html(response.message);
                        $('#error_log').show();
                        $('#ss_log').hide();
                        $('#image_ss').hide();
                        $('#form_log').hide();
                        $('#btn-submit').hide();
                        $('#overlaylog').hide();
                    }
                },
                error: function(xhr, status, error) {
                    if (status === 'timeout') {
                        $('#error_msg').html('TimeoutError: Permintaan melebihi waktu yang ditentukan.');;
                    } else if (status === 'abort') {
                        $('#error_msg').html('AbortError: Permintaan dibatalkan.');
                    } else if (status === 'parsererror') {
                        $('#error_msg').html('ParseError: Gagal mem-parsing data JSON.');
                    } else if (xhr.status === 0) {
                        $('#error_msg').html('NetworkError: Tidak dapat terhubung ke server. Periksa koneksi internet.');
                    } else if (xhr.status >= 400 && xhr.status < 600) {
                        $('#error_msg').html(`ServerError (Status ${xhr.status}): ${error}`);
                    } else {
                        $('#error_msg').html(`UnexpectedError: ${status} - ${error}`);
                    }
                    // $('#error_msg').html('Something wrong with server');
                    $('#error_log').show();
                    $('#form_log').hide();
                    $('#btn-submit').hide();
                    $('#overlaylog').hide();
                }
            });
        }

        function filter()
        {
            input = $('#filter').val();
            var tgl_awal = new Date();
            var tgl_akhir = new Date();
            if(input == 'all') {
                document.getElementById('start_date').valueAsDate = null;
                document.getElementById('end_date').valueAsDate = null;
                document.getElementById('min').value = null;
                document.getElementById('max').value = null;
                document.getElementById('filter-text').innerHTML = 'Semua';
                $('#tabel-absensi').DataTable().ajax.url("https://absen.enumatechnology.com/attendance/data/3c73383f-b575-4a25-86ce-e52e51ae549d/all").load();
            } else if(input == '7') {
                tgl_awal.setDate(tgl_awal.getDate()-7);
                document.getElementById('start_date').valueAsDate = tgl_awal;
                document.getElementById('end_date').valueAsDate = tgl_akhir;
                document.getElementById('min').value = tgl_awal.toISOString().split('T')[0];
                document.getElementById('max').value = tgl_akhir.toISOString().split('T')[0];
                document.getElementById('filter-text').innerHTML = '7 Hari Terakhir <br>( '+tgl_awal.toISOString().split('T')[0]+' sd '+tgl_akhir.toISOString().split('T')[0]+' )';
                $('#tabel-absensi').DataTable().ajax.url("https://absen.enumatechnology.com/attendance/data/3c73383f-b575-4a25-86ce-e52e51ae549d/"+tgl_awal.toISOString().split('T')[0]+':'+tgl_akhir.toISOString().split('T')[0]).load();
            } else if(input == '30') {
                tgl_awal.setDate(tgl_awal.getDate()-30);
                document.getElementById('start_date').valueAsDate = tgl_awal;
                document.getElementById('end_date').valueAsDate = tgl_akhir;
                document.getElementById('min').value = tgl_awal.toISOString().split('T')[0];
                document.getElementById('max').value = tgl_akhir.toISOString().split('T')[0];
                document.getElementById('filter-text').innerHTML = '30 Hari Terakhir <br>( '+tgl_awal.toISOString().split('T')[0]+' sd '+tgl_akhir.toISOString().split('T')[0]+' )';
                $('#tabel-absensi').DataTable().ajax.url("https://absen.enumatechnology.com/attendance/data/3c73383f-b575-4a25-86ce-e52e51ae549d/"+tgl_awal.toISOString().split('T')[0]+':'+tgl_akhir.toISOString().split('T')[0]).load();
            } else if(input == 'thismonth') {
                tgl_awal.setDate(1);
                document.getElementById('start_date').valueAsDate = tgl_awal;
                document.getElementById('end_date').valueAsDate = tgl_akhir;
                document.getElementById('min').value = tgl_awal.toISOString().split('T')[0];
                document.getElementById('max').value = tgl_akhir.toISOString().split('T')[0];
                document.getElementById('filter-text').innerHTML = 'Bulan Ini <br>( '+tgl_awal.toISOString().split('T')[0]+' sd '+tgl_akhir.toISOString().split('T')[0]+' )';
                $('#tabel-absensi').DataTable().ajax.url("https://absen.enumatechnology.com/attendance/data/3c73383f-b575-4a25-86ce-e52e51ae549d/"+tgl_awal.toISOString().split('T')[0]+':'+tgl_akhir.toISOString().split('T')[0]).load();
            } else if(input == 'lastmonth') {
                tgl_awal.setDate(1);
                tgl_awal.setMonth(tgl_awal.getMonth()-1);
                tgl_akhir.setDate(0);
                document.getElementById('start_date').valueAsDate = tgl_awal;
                document.getElementById('end_date').valueAsDate = tgl_akhir;
                document.getElementById('min').value = tgl_awal.toISOString().split('T')[0];
                document.getElementById('max').value = tgl_akhir.toISOString().split('T')[0];   
                document.getElementById('filter-text').innerHTML = 'Bulan Kemarin <br>( '+tgl_awal.toISOString().split('T')[0]+' sd '+tgl_akhir.toISOString().split('T')[0]+' )';
                $('#tabel-absensi').DataTable().ajax.url("https://absen.enumatechnology.com/attendance/data/3c73383f-b575-4a25-86ce-e52e51ae549d/"+tgl_awal.toISOString().split('T')[0]+':'+tgl_akhir.toISOString().split('T')[0]).load();
            }
        }

        function pilih_custom() {
            document.getElementById('filter').value = 'custom';
            start_date = document.getElementById('start_date').value;
            end_date = document.getElementById('end_date').value;
            document.getElementById('min').value = start_date;
            document.getElementById('max').value = end_date;
            if (start_date=='') {
                start_date = 'awal'
            }if (end_date=='') {
                end_date = 'sekarang'
            }
            document.getElementById('filter-text').innerHTML = 'Kustom <br>( '+start_date+' sd. '+end_date+' )';
            $('#tabel-absensi').DataTable().ajax.url("https://absen.enumatechnology.com/attendance/data/3c73383f-b575-4a25-86ce-e52e51ae549d/"+start_date+':'+end_date).load();
        }

        $(document).ready(function() {
            $('#tabel-absensi').DataTable({
                processing: true,
                order: [[0, 'desc']],
                searching: false,
                ajax: {
                    url: 'https://absen.enumatechnology.com/attendance/data/3c73383f-b575-4a25-86ce-e52e51ae549d/all',
                    dataSrc: ''
                },
                columns: [
                    {data:'tanggal'},
                    {data:'status'},
                    {data:'keterangan'},
                    {data:'waktu'},
                    {data:'id',
                       render: function (data, type, row, meta) {
                            return '<a class="btn btn-sm btn-info text-white" onClick="showLog('+"'"+data+"'"+')"><i class="fas fa-eye"></i> Lihat Log</a> <a class="btn btn-sm btn-secondary text-black" onClick="editLog('+"'"+data+"'"+')"><i class="fas fa-edit"></i> Edit Log</a>';
                        }   
                    },
                ],
            });
        });
    </script>
<script src="https://absen.enumatechnology.com/assets/js/adminlte.js"></script>
</body>
</html>
