@extends('admin.layout')

@section('title', 'Log Absensi')

@section('content')
<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <p class="m-0 h4"><b>Log Absensi</b></p>
    </div>
</div>

<!-- Main Content -->
<section class="content">
    <div class="container-fluid">
        
        <div class="row">
            <!-- Add Manual Attendance -->
            <div class="col-md-6 col-12 mb-3">
                <div class="card">
                    <div class="card-body row align-items-center">
                        <div class="col-6">
                            <h5>Tambahkan Absensi Manual</h5>
                        </div>
                        <div class="col-6 text-right">
                            <button onclick="showAddAttendanceModal()" class="btn btn-success btn-lg">
                                <i class="fas fa-pen"></i> Tambah
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Statistics -->
            <div class="col-md-6 col-12 mb-3">
                <div class="card">
                    <div class="card-body row">
                        <div class="col-lg-4 col-6">
                            <h5>Total Anggota</h5>
                            <h4 class="text-bold">{{ $stats['total_members'] }}</h4>
                        </div>
                        <div class="col-lg-4 col-6">
                            <h5>Total Hadir</h5>
                            <h4 class="text-bold text-success">{{ $stats['total_hadir'] }}</h4>
                        </div>
                        <div class="col-lg-4 col-6">
                            <h5>Total Izin</h5>
                            <h4 class="text-bold text-warning">{{ $stats['total_izin'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-lightblue">
                        <h2 class="card-title">Kehadiran dan Laporan Anggota</h2>
                    </div>
                    <div class="card-body">
                        <!-- Filters -->
                        <div class="card card-body mb-3">
                            <div class="row">
                                <div class="col-xl-3 col-md-4 col-6">
                                    <div class="form-group">
                                        <label>Dari</label>
                                        <input type="date" class="form-control" id="start_date">
                                    </div>
                                </div>
                                <div class="col-xl-3 col-md-4 col-6">
                                    <div class="form-group">
                                        <label>Sampai</label>
                                        <input type="date" class="form-control" id="end_date">
                                    </div>
                                </div>
                                <div class="col-xl-3 col-md-4 col-6">
                                    <div class="form-group">
                                        <label>Filter</label>
                                        <select class="form-control" id="filter" onchange="applyFilter()">
                                            <option value="all">Semua</option>
                                            <option value="7">7 Hari Terakhir</option>
                                            <option value="30">30 Hari Terakhir</option>
                                            <option value="thismonth">Bulan Ini</option>
                                            <option value="lastmonth">Bulan Kemarin</option>
                                            <option value="custom">Kustom</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-md-12">
                                    <label>&nbsp;</label><br>
                                    <button class="btn btn-primary" onclick="loadData()">
                                        <i class="fas fa-search"></i> Tampilkan
                                    </button>
                                    <button class="btn btn-secondary" onclick="exportData()">
                                        <i class="fas fa-download"></i> Export
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive mt-4">
                            <table id="tabel-absensi" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="50px">No</th>
                                        <th>Nama</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Lokasi</th>
                                        <th>Keterangan</th>
                                        <th width="100px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="attendance-tbody">
                                    <!-- Data will be loaded via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Modal Add Attendance -->
<div class="modal fade" id="addAttendanceModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Absensi Manual</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="attendanceForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pilih Anggota <span class="text-danger">*</span></label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            <option value="">-- Pilih Anggota --</option>
                            @foreach(App\Models\User::where('role', 'member')->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->username }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Status <span class="text-danger">*</span></label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpha">Alpha</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Tanggal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date" name="date" value="{{ date('Y-m-d') }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Tambahkan keterangan jika perlu"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" class="form-control" id="location" name="location" placeholder="Contoh: -6.2088, 106.8456">
                        <small class="text-muted">Format: latitude, longitude (opsional)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let dataTable;

$(document).ready(function() {
    dataTable = $('#tabel-absensi').DataTable({
        responsive: true,
        autoWidth: false,
        order: [[3, 'desc'], [4, 'desc']],
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
    });

    const today = new Date().toISOString().split('T')[0];

    // Set default: hari ini
    $('#start_date').val(today);
    $('#end_date').val(today);
    $('#filter').val('custom');

    // Load data hari ini saja
    loadData();
});


// Apply Filter
function applyFilter() {
    const filter = $('#filter').val();
    const today = new Date();
    
    switch(filter) {
        case '7':
            const week = new Date(today);
            week.setDate(today.getDate() - 7);
            $('#start_date').val(week.toISOString().split('T')[0]);
            $('#end_date').val(today.toISOString().split('T')[0]);
            loadData();
            break;
        case '30':
            const month = new Date(today);
            month.setDate(today.getDate() - 30);
            $('#start_date').val(month.toISOString().split('T')[0]);
            $('#end_date').val(today.toISOString().split('T')[0]);
            loadData();
            break;
        case 'thismonth':
            const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            $('#start_date').val(firstDay.toISOString().split('T')[0]);
            $('#end_date').val(today.toISOString().split('T')[0]);
            loadData();
            break;
        case 'lastmonth':
            const firstDayLastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            const lastDayLastMonth = new Date(today.getFullYear(), today.getMonth(), 0);
            $('#start_date').val(firstDayLastMonth.toISOString().split('T')[0]);
            $('#end_date').val(lastDayLastMonth.toISOString().split('T')[0]);
            loadData();
            break;
        case 'custom':
            // User will manually select dates
            break;
        default:
            loadData();
    }
}

// Load Data
function loadData() {
    const filter = $('#filter').val();
    const startDate = $('#start_date').val();
    const endDate = $('#end_date').val();
    
    $.ajax({
        url: '{{ route("admin.log.data") }}',
        method: 'GET',
        data: {
            filter: filter,
            start_date: startDate,
            end_date: endDate
        },
        success: function(response) {
            dataTable.clear();
            
            response.data.forEach((item, index) => {
                const statusBadge = getStatusBadge(item.status);
                const locationCell = item.location !== '-' ? 
                    `<a href="https://www.google.com/maps?q=${item.location}" target="_blank" class="btn btn-sm btn-info" title="Lihat di Google Maps">
                        <i class="fas fa-map-marker-alt"></i> ${item.location}
                    </a>` : '-';
                const row = [
                    index + 1,
                    item.nama,
                    statusBadge,
                    item.tanggal,
                    item.waktu,
                    locationCell,
                    item.notes,
                    `<button onclick="deleteAttendance(${item.id})" class="btn btn-sm btn-danger" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>`
                ];
                dataTable.row.add(row);
            });
            
            dataTable.draw();
        },
        error: function(xhr) {
            Swal.fire('Error', 'Gagal memuat data', 'error');
        }
    });
}

// Get Status Badge
function getStatusBadge(status) {
    const badges = {
        'hadir': '<span class="badge badge-success">Hadir</span>',
        'izin': '<span class="badge badge-warning">Izin</span>',
        'sakit': '<span class="badge badge-info">Sakit</span>',
        'alpha': '<span class="badge badge-danger">Alpha</span>'
    };
    return badges[status] || status;
}

// Show Add Attendance Modal
function showAddAttendanceModal() {
    $('#attendanceForm')[0].reset();
    $('#date').val(new Date().toISOString().split('T')[0]);
    $('#addAttendanceModal').modal('show');
}

// Submit Attendance Form
$('#attendanceForm').submit(function(e) {
    e.preventDefault();
    
    const formData = {
        user_id: $('#user_id').val(),
        status: $('#status').val(),
        date: $('#date').val(),
        notes: $('#notes').val(),
        location: $('#location').val()
    };
    
    $.ajax({
        url: '{{ route("admin.log.store") }}',
        method: 'POST',
        data: formData,
        success: function(response) {
            Toast.fire({
                icon: 'success',
                title: response.message
            });
            $('#addAttendanceModal').modal('hide');
            loadData();
        },
        error: function(xhr) {
            Swal.fire('Error', xhr.responseJSON?.message || 'Gagal menambahkan absensi', 'error');
        }
    });
});

// Delete Attendance
function deleteAttendance(id) {
    Swal.fire({
        title: 'Hapus Data Absensi?',
        text: 'Data akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/log/${id}`,
                method: 'DELETE',
                success: function(response) {
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                    loadData();
                },
                error: function(xhr) {
                    Swal.fire('Error', xhr.responseJSON?.message || 'Gagal menghapus', 'error');
                }
            });
        }
    });
}

// Export Data
function exportData() {
    const filter = $('#filter').val();
    const startDate = $('#start_date').val();
    const endDate = $('#end_date').val();
    
    // Redirect to export endpoint (you can implement this later)
    window.location.href = `/admin/log/export?filter=${filter}&start_date=${startDate}&end_date=${endDate}`;
}
</script>
@endpush