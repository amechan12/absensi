@extends('admin.layout')

@section('title', 'Kelola Anggota')

@section('content')
<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <p class="m-0 h4"><b>Kelola Anggota</b></p>
    </div>
</div>

<!-- Main Content -->
<section class="content">
    <div class="container-fluid">
        
        <!-- Action Buttons -->
        <div class="row">
            <div class="col-12 mb-3">
                <button onclick="showAddModal()" class="btn btn-success btn-lg">
                    <i class="fas fa-user-plus"></i> Tambah Anggota Baru
                </button>
            </div>
        </div>

        <!-- Users Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-lightblue">
                        <h3 class="card-title">Daftar Anggota</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="users-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Grup</th>
                                        <th>Wajah</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $index => $user)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->group ?? '-' }}</td>
                                        <td class="text-center">
                                            @if($user->hasFaceRegistered())
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check"></i> Terdaftar
                                                </span>
                                            @else
                                                <span class="badge badge-warning">
                                                    <i class="fas fa-times"></i> Belum
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($user->is_active)
                                                <span class="badge badge-success">Aktif</span>
                                            @else
                                                <span class="badge badge-danger">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <button onclick="showEditModal({{ $user->id }})" 
                                                        class="btn btn-sm btn-info" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                
                                                @if($user->hasFaceRegistered())
                                                    <button onclick="showFaceModal({{ $user->id }})" 
                                                            class="btn btn-sm btn-primary" title="Lihat Wajah">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button onclick="deleteFace({{ $user->id }})" 
                                                            class="btn btn-sm btn-warning" title="Hapus Wajah">
                                                        <i class="fas fa-user-slash"></i>
                                                    </button>
                                                @else
                                                    <button onclick="showRegisterFaceModal({{ $user->id }})" 
                                                            class="btn btn-sm btn-success" title="Daftarkan Wajah">
                                                        <i class="fas fa-camera"></i>
                                                    </button>
                                                @endif
                                                
                                                <button onclick="deleteUser({{ $user->id }})" 
                                                        class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Modal Add/Edit User -->
<div class="modal fade" id="userModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="userModalTitle">Tambah Anggota</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="userForm">
                <div class="modal-body">
                    <input type="hidden" id="user_id" name="user_id">
                    
                    <div class="form-group">
                        <label>Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password <span class="text-danger" id="password-required">*</span></label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="text-muted" id="password-hint">Kosongkan jika tidak ingin mengubah password</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Grup</label>
                        <input type="text" class="form-control" id="group" name="group" placeholder="Contoh: PKL SMKN 5">
                    </div>
                    
                    <div class="form-group" id="status-group" style="display: none;">
                        <label>Status</label>
                        <select class="form-control" id="is_active" name="is_active">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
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

<!-- Modal Register Face -->
<div class="modal fade" id="registerFaceModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Daftarkan Wajah</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="face_user_id">
                <div id="face-user-info" class="alert alert-info mb-3"></div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h5>Camera Preview</h5>
                        <video id="video-preview" autoplay playsinline></video>
                        <canvas id="canvas" style="display:none;"></canvas>
                    </div>
                    <div class="col-md-6">
                        <h5>Captured Image</h5>
                        <img id="captured-image" class="face-preview" src="" alt="Preview" style="display:none;">
                        <div id="no-capture" class="text-muted">
                            <i class="fas fa-camera fa-3x"></i>
                            <p>Belum ada gambar</p>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-warning mt-3">
                    <strong>Perhatian:</strong>
                    <ul class="mb-0">
                        <li>Pastikan wajah terlihat jelas dan pencahayaan cukup</li>
                        <li>Hanya 1 wajah yang boleh terdeteksi</li>
                        <li>Posisikan wajah menghadap kamera</li>
                        <li>Hindari menggunakan kacamata hitam atau masker</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="button" id="btn-capture" class="btn btn-warning">
                    <i class="fas fa-camera"></i> Capture
                </button>
                <button type="button" id="btn-save-face" class="btn btn-success" style="display:none;">
                    <i class="fas fa-save"></i> Simpan Wajah
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal View Face -->
<div class="modal fade" id="viewFaceModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Wajah Terdaftar</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center">
                <div id="face-info"></div>
                <img id="face-image" class="face-preview" src="" alt="Face">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let usersData = @json($users);
let videoStream = null;

$(document).ready(function() {
    $('#users-table').DataTable({
        "responsive": true,
        "autoWidth": false,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
    });
});

// Show Add Modal
function showAddModal() {
    $('#userModalTitle').text('Tambah Anggota Baru');
    $('#userForm')[0].reset();
    $('#user_id').val('');
    $('#password').prop('required', true);
    $('#password-required').show();
    $('#password-hint').hide();
    $('#status-group').hide();
    $('#userModal').modal('show');
}

// Show Edit Modal
function showEditModal(userId) {
    const user = usersData.find(u => u.id === userId);
    if (!user) return;
    
    $('#userModalTitle').text('Edit Anggota');
    $('#user_id').val(user.id);
    $('#name').val(user.name);
    $('#username').val(user.username);
    $('#password').val('').prop('required', false);
    $('#group').val(user.group || '');
    $('#is_active').val(user.is_active ? '1' : '0');
    
    $('#password-required').hide();
    $('#password-hint').show();
    $('#status-group').show();
    $('#userModal').modal('show');
}

// Submit User Form
$('#userForm').submit(function(e) {
    e.preventDefault();
    
    const userId = $('#user_id').val();
    const url = userId ? `/admin/users/${userId}` : '/admin/users';
    const method = userId ? 'PUT' : 'POST';
    
    const formData = {
        name: $('#name').val(),
        username: $('#username').val(),
        password: $('#password').val(),
        group: $('#group').val(),
        is_active: $('#is_active').val()
    };
    
    $.ajax({
        url: url,
        method: method,
        data: formData,
        success: function(response) {
            Toast.fire({
                icon: 'success',
                title: response.message
            });
            $('#userModal').modal('hide');
            location.reload();
        },
        error: function(xhr) {
            const errors = xhr.responseJSON?.errors;
            if (errors) {
                let errorMsg = '';
                Object.values(errors).forEach(err => {
                    errorMsg += err[0] + '<br>';
                });
                Swal.fire('Error', errorMsg, 'error');
            } else {
                Swal.fire('Error', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
            }
        }
    });
});

// Delete User
function deleteUser(userId) {
    Swal.fire({
        title: 'Hapus Anggota?',
        text: 'Data anggota dan wajah akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/users/${userId}`,
                method: 'DELETE',
                success: function(response) {
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                    location.reload();
                },
                error: function(xhr) {
                    Swal.fire('Error', xhr.responseJSON?.message || 'Gagal menghapus', 'error');
                }
            });
        }
    });
}

// Show Register Face Modal
function showRegisterFaceModal(userId) {
    const user = usersData.find(u => u.id === userId);
    if (!user) return;
    
    $('#face_user_id').val(userId);
    $('#face-user-info').html(`<strong>Mendaftarkan wajah untuk:</strong> ${user.name} (${user.username})`);
    $('#captured-image').hide();
    $('#no-capture').show();
    $('#btn-save-face').hide();
    
    $('#registerFaceModal').modal('show');
    
    // Start camera
    startCamera();
}

// Start Camera
function startCamera() {
    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } })
        .then(function(stream) {
            videoStream = stream;
            const video = document.getElementById('video-preview');
            video.srcObject = stream;
            video.play();
        })
        .catch(function(err) {
            Swal.fire('Error', 'Tidak dapat mengakses kamera: ' + err.message, 'error');
        });
}

// Stop Camera
function stopCamera() {
    if (videoStream) {
        videoStream.getTracks().forEach(track => track.stop());
        videoStream = null;
    }
}

// Capture Image
$('#btn-capture').click(function() {
    const video = document.getElementById('video-preview');
    const canvas = document.getElementById('canvas');
    const context = canvas.getContext('2d');
    
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    context.drawImage(video, 0, 0, canvas.width, canvas.height);
    
    const imageData = canvas.toDataURL('image/jpeg');
    $('#captured-image').attr('src', imageData).show();
    $('#no-capture').hide();
    $('#btn-save-face').show();
});

// Save Face
$('#btn-save-face').click(function() {
    const userId = $('#face_user_id').val();
    const imageData = $('#captured-image').attr('src');
    
    if (!imageData) {
        Swal.fire('Error', 'Belum ada gambar yang di-capture', 'error');
        return;
    }
    
    $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
    
    $.ajax({
        url: `/admin/users/${userId}/register-face`,
        method: 'POST',
        data: { image: imageData },
        success: function(response) {
            Toast.fire({
                icon: 'success',
                title: response.message
            });
            $('#registerFaceModal').modal('hide');
            stopCamera();
            location.reload();
        },
        error: function(xhr) {
            Swal.fire('Error', xhr.responseJSON?.message || 'Gagal mendaftarkan wajah', 'error');
            $('#btn-save-face').prop('disabled', false).html('<i class="fas fa-save"></i> Simpan Wajah');
        }
    });
});

// Show Face Modal
function showFaceModal(userId) {
    const user = usersData.find(u => u.id === userId);
    if (!user || !user.face_image_path) return;

    $('#face-info').html(`<h5>${user.name}</h5><p>${user.username}</p>`);
    $('#face-image').attr('src', `/admin/users/${userId}/face-image`);
    $('#viewFaceModal').modal('show');
}

// Delete Face
function deleteFace(userId) {
    Swal.fire({
        title: 'Hapus Data Wajah?',
        text: 'Data wajah akan dihapus dan perlu didaftarkan ulang',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/users/${userId}/delete-face`,
                method: 'DELETE',
                success: function(response) {
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                    location.reload();
                },
                error: function(xhr) {
                    Swal.fire('Error', xhr.responseJSON?.message || 'Gagal menghapus', 'error');
                }
            });
        }
    });
}

// Modal close event - stop camera
$('#registerFaceModal').on('hidden.bs.modal', function() {
    stopCamera();
});
</script>
@endpush