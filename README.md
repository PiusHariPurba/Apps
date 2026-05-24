# SkillBantuin — Full Stack Project

Platform freelance yang menghubungkan **Client** dan **Freelancer**.

## Arsitektur

```
SkillBantuin-Project/
├── newapp/               ← Flutter Mobile App (Client + Freelancer)
├── laravel12-app/        ← Laravel 12 API Backend (Sanctum Auth)
└── admin/                ← Web Admin Dashboard (HTML/JS)
```

### Sinkronisasi Data (Real-time)

Semua 3 komponen terhubung ke **satu database** dan **satu API**:

```
┌──────────────┐     ┌──────────────────┐     ┌──────────────┐
│  Flutter App  │────▶│  Laravel 12 API  │◀────│  Web Admin   │
│  (mobile)     │     │  (Sanctum Auth)  │     │  (browser)   │
└──────────────┘     └────────┬─────────┘     └──────────────┘
                              │
                     ┌────────▼─────────┐
                     │   PostgreSQL DB   │
                     └──────────────────┘
```

- **Flutter → API**: Semua CRUD via REST endpoint, polling tiap 5-15 detik
- **Admin → API**: Fetch data via REST, admin bisa manage users/tasks/payments
- **Perubahan data oleh Admin** (misal verify payment) → tersimpan di DB → Flutter polling mendeteksi perubahan di interval berikutnya

---

## Setup

### 1. Database (PostgreSQL)

```bash
# Buat database
createdb skillbantuin

# Atau via psql
psql -U postgres -c "CREATE DATABASE skillbantuin;"
```

### 2. Laravel API Backend

```bash
cd laravel12-app

# Install dependencies
composer install

# Setup environment
cp .env.example .env
# Edit .env → atur DB_DATABASE, DB_USERNAME, DB_PASSWORD

# Generate app key
php artisan key:generate

# Jalankan migrasi database
php artisan migrate

# (Optional) Seed data dummy
php artisan db:seed

# Jalankan server
php artisan serve
# API berjalan di http://localhost:8000
```

### 3. Flutter Mobile App

```bash
cd newapp

# Install dependencies
flutter pub get

# Konfigurasi API URL
# Edit lib/config/app_config.dart
# - Emulator Android: http://10.0.2.2:8000/api
# - Device fisik: http://[IP_LOKAL]:8000/api
# - Production: https://api.skillbantuin.com/api

# Jalankan app
flutter run
```

### 4. Web Admin Panel

```bash
# Admin panel adalah single HTML file — buka langsung di browser
# atau serve via Laravel:
# Letakkan admin/index.html di laravel12-app/public/admin/index.html

# Buka: http://localhost:8000/admin/index.html
# Login dengan akun admin (is_admin = true)
```

---

## API Endpoints

### Public
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| POST | `/api/register` | Register user baru |
| POST | `/api/login` | Login (email/username + password) |
| GET | `/api/freelancers` | Browse freelancer |
| GET | `/api/tasks` | Browse task/proyek |

### Protected (Bearer Token)
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/api/user` | Get current user |
| PUT | `/api/user` | Update profile |
| POST/PUT/DEL | `/api/tasks/*` | CRUD tasks |
| GET/POST | `/api/chats/*` | Chat conversations & messages |
| POST | `/api/tasks/{id}/offers` | Submit offer/lamaran |
| PUT | `/api/tasks/{t}/offers/{o}/accept` | Accept offer |

### Admin (Bearer Token + is_admin)
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/api/admin/stats` | Dashboard statistics |
| GET/POST/PUT/DEL | `/api/admin/users/*` | Manage users |
| GET/PUT/DEL | `/api/admin/tasks/*` | Manage tasks |
| PUT | `/api/admin/payments/{id}/verify` | Verify payment |

---

## Flutter Project Structure

```
newapp/lib/
├── config/
│   └── app_config.dart          ← API URL, timeouts, polling intervals
├── models/
│   ├── app_user.dart            ← User model (fromJson/toJson)
│   ├── user_role.dart           ← enum UserRole {client, freelancer}
│   ├── chat_models.dart         ← Chat & Message models
│   └── task_models.dart         ← Task, Offer models
├── services/
│   ├── api_client.dart          ← HTTP client + Sanctum token management
│   ├── auth_service.dart        ← Login/Register/Logout
│   ├── task_service.dart        ← Task CRUD
│   ├── chat_service.dart        ← Chat conversations & messages
│   ├── freelancer_service.dart  ← Freelancer browse & profile
│   ├── offer_service.dart       ← Offer/lamaran management
│   ├── payment_service.dart     ← Payment management
│   └── realtime_service.dart    ← Polling untuk sinkronisasi real-time
├── providers/
│   ├── auth_provider.dart       ← Auth state management
│   ├── task_provider.dart       ← Task state management
│   ├── chat_provider.dart       ← Chat state management
│   └── freelancer_provider.dart ← Freelancer state management
├── screens/
│   ├── client/                  ← 7 screens khusus Client
│   ├── freelancer/              ← 8 screens khusus Freelancer
│   └── shared/                  ← Shared screens
└── widgets/
    ├── app_theme.dart           ← Design tokens (colors, typography)
    └── app_animations.dart      ← Animation widgets
```
