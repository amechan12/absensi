# Face Recognition Attendance System

> Real-time attendance tracking using AI-powered face recognition with 95%+ accuracy.

[![Laravel](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com)
[![Python](https://img.shields.io/badge/Python-3.10+-blue.svg)](https://www.python.org)
[![FaceNet](https://img.shields.io/badge/FaceNet-PyTorch-orange.svg)](https://github.com/timesler/facenet-pytorch)

## Overview

A modern attendance system that uses facial recognition to automatically track attendance. Built with Laravel for the web application and FaceNet PyTorch for accurate face recognition.

### Key Features

- 🎯 **95%+ Accuracy** - Powered by FaceNet PyTorch (InceptionResnetV1)
- ⚡ **Real-time Detection** - Automatic face scanning every 3 seconds
- 👥 **User Management** - Easy member registration and face enrollment
- 📊 **Analytics Dashboard** - Real-time statistics and reports
- 🔒 **Secure** - Role-based access control and data encryption
- 📱 **Responsive** - Works on desktop and mobile devices

## Tech Stack

**Backend**: Laravel 10, MySQL, PHP 8.2+  
**Face Recognition**: Python 3.10+, FaceNet PyTorch, Flask, OpenCV  
**Frontend**: Tailwind CSS, Alpine.js, Chart.js

## Quick Start

### Prerequisites

- PHP 8.2+
- Composer
- Python 3.10+
- MySQL 8.0+
- Webcam

### Installation

1. **Clone repository**
   ```bash
   git clone https://github.com/yourusername/face-attendance-system.git
   cd face-attendance-system
   ```

2. **Setup Laravel**
   ```bash
   cd absensi
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   ```

3. **Setup Python API**
   ```bash
   cd ../python-service/python-face-api
   python -m venv venv
   source venv/bin/activate  # Windows: venv\Scripts\activate
   pip install -r requirements_facenet.txt
   ```

4. **Start services**
   
   **Windows:**
   ```bash
   # Double-click start-facenet.bat in root directory
   ```
   
   **Linux/Mac:**
   ```bash
   # Terminal 1
   cd absensi
   php artisan serve
   
   # Terminal 2
   cd python-service/python-face-api
   source venv/bin/activate
   python app_facenet.py
   ```

5. **Access application**
   - Admin Panel: http://localhost:8000/admin
   - Scanner: http://localhost:8000
   - Login: `admin` / `admin123`

## Usage

### Register New Member

1. Login to admin panel
2. Go to "Kelola Anggota" → "Tambah Anggota"
3. Fill in member details and save
4. Click camera icon to register face
5. Capture photo and save

### Take Attendance

1. Open scanner page (http://localhost:8000)
2. Allow webcam access
3. Face the camera
4. System automatically scans and records attendance

## Project Structure

```
face-attendance-system/
├── absensi/                    # Laravel application
│   ├── app/                    # Application logic
│   ├── database/               # Migrations & seeders
│   ├── public/                 # Public assets
│   └── resources/              # Views & frontend
│
├── python-service/
│   └── python-face-api/        # Python face recognition API
│       ├── app_facenet.py      # Main API file
│       └── requirements_facenet.txt
│
├── start-facenet.bat           # Windows startup script
└── README.md
```

## API Endpoints

### Python Face Recognition API

**Base URL**: `http://localhost:5000`

- `GET /api/health` - Check API status
- `POST /api/register-face` - Register new face
- `POST /api/verify-face` - Verify face against database

## Configuration

Edit `absensi/.env` for Laravel settings:

```env
APP_URL=http://localhost:8000
DB_DATABASE=attendance
DB_USERNAME=root
DB_PASSWORD=

FACE_RECOGNITION_API_URL=http://localhost:5000
```

## Deployment

For production deployment:

1. Set `APP_DEBUG=false` in `.env`
2. Configure HTTPS (required for webcam)
3. Setup reverse proxy (Nginx/Apache)
4. Run Python API as systemd service
5. Enable firewall and backups

See [DEPLOYMENT.md](docs/DEPLOYMENT.md) for detailed guide.

## Contributing

Pull requests are welcome! For major changes, please open an issue first.

## License

[MIT](LICENSE)

## Acknowledgments

- FaceNet PyTorch for face recognition
- Laravel community
- Tailwind CSS team

---

**Built with ❤️ by Athala** | [GitHub](https://github.com/yourusername) | [LinkedIn](https://linkedin.com/in/yourprofile)
