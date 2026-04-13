<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Absensi | Enuma Technology</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="icon" type="image/x-icon" href="https://absen.enumatechnology.com/enumatech.png">

    <style>
        body {
            background-image: url('https://absen.enumatechnology.com/images/login-background2.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .scanner-box {
            max-width: 600px;
        }

        #video-scanner {
            width: 100%;
            max-width: 500px;
            border: 3px solid #007bff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        #canvas-scanner {
            display: none;
        }

        .status-indicator {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
        }

        .status-online {
            background-color: #28a745;
            color: white;
        }

        .status-offline {
            background-color: #dc3545;
            color: white;
        }

        .instruction-box {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
        }

        .face-detected {
            border-color: #28a745 !important;
            box-shadow: 0 0 15px rgba(40, 167, 69, 0.5) !important;
        }

        .scanning {
            border-color: #ffc107 !important;
            box-shadow: 0 0 15px rgba(255, 193, 7, 0.5) !important;
        }
    </style>
</head>

<body class="hold-transition login-page">
    <div class="scanner-box">
        <div class="card card-outline card-primary">
            <div class="card-header text-center position-relative">
                <h3>Sistem Absensi</h3>
                <img src="https://absen.enumatechnology.com/enumatech2.png" alt="" style="width: 200px">
                <div id="api-status" class="status-indicator status-offline">
                    <i class="fas fa-circle"></i> Offline
                </div>
            </div>

            <div class="card-body text-center">
                <p class="login-box-msg">
                    <strong>Face Recognition Attendance</strong><br>
                    Arahkan wajah Anda ke kamera
                </p>

                <!-- Video Preview -->
                <div class="position-relative d-inline-block">
                    <video id="video-scanner" autoplay playsinline></video>
                    <canvas id="canvas-scanner"></canvas>
                </div>

                <!-- Instructions -->
                <div class="instruction-box mt-3">
                    <h5><i class="fas fa-info-circle text-info"></i> Instruksi:</h5>
                    <ul class="text-left">
                        <li>Pastikan wajah Anda terlihat jelas</li>
                        <li>Posisikan wajah di tengah kamera</li>
                        <li>Pencahayaan harus cukup terang</li>
                        <li>Sistem akan otomatis mendeteksi wajah</li>
                        <li>Tunggu hingga proses verifikasi selesai</li>
                    </ul>
                </div>

                <!-- Status Messages -->
                <div id="status-message" class="mt-3"></div>

                <!-- Manual Capture Button -->
                <button id="btn-manual-scan" class="btn btn-primary btn-lg mt-3" style="display: none;">
                    <i class="fas fa-camera"></i> Scan Wajah Manual
                </button>

                <!-- Loading Indicator -->
                <div id="loading-indicator" class="mt-3" style="display: none;">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="mt-2">Memverifikasi wajah...</p>
                </div>

                <!-- Current Time -->
                <div class="mt-3">
                    <p class="text-muted mb-0">
                        <i class="fas fa-clock"></i>
                        <span id="current-time">{{ now()->format('H:i:s') }}</span>
                    </p>
                    <p class="text-muted">
                        <i class="fas fa-calendar"></i>
                        {{ now()->isoFormat('dddd, D MMMM Y') }}
                    </p>
                </div>

                <!-- Link to Admin -->
                <div class="mt-3">
                    <a href="{{ route('admin.login') }}" class="text-sm">
                        <i class="fas fa-user-shield"></i> Login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let videoStream = null;
        let isScanning = false;
        let autoScanInterval = null;
        let lastScanTime = 0;
        const SCAN_COOLDOWN = 5000; // 5 seconds cooldown between scans

        $(document).ready(function() {
            // Setup CSRF token
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Check API status
            checkApiStatus();

            // Start camera
            startCamera();

            // Update time every second
            setInterval(updateTime, 1000);

            // Auto scan every 3 seconds
            autoScanInterval = setInterval(autoScan, 3000);

            // Manual scan button
            $('#btn-manual-scan').click(function() {
                manualScan();
            });
        });

        // Check Face Recognition API Status
        function checkApiStatus() {
            $.get('/api/check-face-api', function(response) {
                if (response.status === 'ok') {
                    $('#api-status')
                        .removeClass('status-offline')
                        .addClass('status-online')
                        .html('<i class="fas fa-check-circle"></i> Online');
                } else {
                    $('#api-status')
                        .removeClass('status-online')
                        .addClass('status-offline')
                        .html('<i class="fas fa-times-circle"></i> Offline');
                    showMessage('error', 'Face Recognition API tidak aktif. Hubungi administrator.');
                }
            }).fail(function() {
                $('#api-status')
                    .removeClass('status-online')
                    .addClass('status-offline')
                    .html('<i class="fas fa-times-circle"></i> Offline');
                showMessage('error', 'Face Recognition API tidak aktif. Hubungi administrator.');
            });
        }

        // Start Camera
        function startCamera() {
            navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user',
                        width: {
                            ideal: 640
                        },
                        height: {
                            ideal: 480
                        }
                    }
                })
                .then(function(stream) {
                    videoStream = stream;
                    const video = document.getElementById('video-scanner');
                    video.srcObject = stream;
                    video.play();
                    showMessage('info', 'Kamera aktif. Arahkan wajah Anda ke kamera.');
                })
                .catch(function(err) {
                    console.error('Camera error:', err);
                    showMessage('error', 'Tidak dapat mengakses kamera: ' + err.message);
                    $('#btn-manual-scan').show();
                });
        }

        // Auto Scan
        function autoScan() {
            if (isScanning) return;

            // Check cooldown
            const now = Date.now();
            if (now - lastScanTime < SCAN_COOLDOWN) {
                return;
            }

            captureAndVerify();
        }

        // Manual Scan
        function manualScan() {
            if (isScanning) return;
            captureAndVerify();
        }

        // Capture and Verify
        function captureAndVerify() {
            if (isScanning) return;

            const video = document.getElementById('video-scanner');
            const canvas = document.getElementById('canvas-scanner');
            const context = canvas.getContext('2d');

            // Set canvas size to match video
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;

            // Draw current frame
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Get image data
            const imageData = canvas.toDataURL('image/jpeg', 0.8);

            // Verify face
            verifyFace(imageData);
        }

        // Verify Face
        function verifyFace(imageData) {
            isScanning = true;
            lastScanTime = Date.now();

            $('#video-scanner').addClass('scanning');
            $('#loading-indicator').show();
            showMessage('info', 'Memverifikasi wajah...');

            $.ajax({
                url: '{{ route("attendance.verify") }}',
                method: 'POST',
                data: {
                    image: imageData
                },
                timeout: 30000,
                success: function(response) {
                    $('#video-scanner').removeClass('scanning').addClass('face-detected');
                    $('#loading-indicator').hide();

                    // Show success
                    Swal.fire({
                        icon: 'success',
                        title: 'Absensi Berhasil!',
                        html: `
                    <div class="text-left">
                        <p><strong>Nama:</strong> ${response.user.name}</p>
                        <p><strong>Username:</strong> ${response.user.username}</p>
                        ${response.user.group ? `<p><strong>Grup:</strong> ${response.user.group}</p>` : ''}
                        <p><strong>Waktu:</strong> ${response.attendance.time}</p>
                        <p><strong>Confidence:</strong> ${response.attendance.confidence}%</p>
                    </div>
                `,
                        timer: 5000,
                        showConfirmButton: true,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        setTimeout(() => {
                            $('#video-scanner').removeClass('face-detected');
                            showMessage('success', 'Siap untuk absensi berikutnya');
                            isScanning = false;
                        }, 2000);
                    });
                },
                error: function(xhr) {
                    $('#video-scanner').removeClass('scanning');
                    $('#loading-indicator').hide();

                    const message = xhr.responseJSON?.message || 'Gagal memverifikasi wajah';

                    if (xhr.status === 422 && message.includes('sudah absen')) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Sudah Absen',
                            text: message,
                            timer: 5000
                        });
                    } else {
                        showMessage('error', message);
                    }

                    setTimeout(() => {
                        isScanning = false;
                    }, 2000);
                }
            });
        }

        // Show Message
        function showMessage(type, message) {
            const icons = {
                'success': 'check-circle',
                'error': 'times-circle',
                'warning': 'exclamation-triangle',
                'info': 'info-circle'
            };

            const colors = {
                'success': 'success',
                'error': 'danger',
                'warning': 'warning',
                'info': 'info'
            };

            $('#status-message').html(`
        <div class="alert alert-${colors[type]} alert-dismissible fade show">
            <i class="fas fa-${icons[type]}"></i> ${message}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    `);

            // Auto hide after 5 seconds for non-error messages
            if (type !== 'error') {
                setTimeout(() => {
                    $('#status-message .alert').fadeOut();
                }, 5000);
            }
        }

        // Update Time
        function updateTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            $('#current-time').text(`${hours}:${minutes}:${seconds}`);
        }

        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
            }
            if (autoScanInterval) {
                clearInterval(autoScanInterval);
            }
        });
    </script>

</body>

</html>