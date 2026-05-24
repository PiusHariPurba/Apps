# SkillBantuin Admin Panel — Laravel 12 + Filament v3

Admin panel terpisah yang **berbagi database** dengan `laravel12-app`, dibangun di atas **Filament v3** untuk UI dan REST API untuk integrasi dua arah.

---

## Stack

| Layer          | Teknologi                    |
| -------------- | ---------------------------- |
| Framework      | Laravel 12                   |
| Admin UI       | Filament v3                  |
| Auth           | Laravel Sanctum              |
| Database       | MySQL (shared laravel12-app) |
| Port default   | 8001                         |

---

## Cara Install

```bash
# 1 — Masuk ke folder admin
cd SkillBantuin-Final-v2/admin

# 2 — Install dependensi Composer
composer install

# 3 — Salin & sesuaikan .env
cp .env.example .env
php artisan key:generate

# 4 — Pastikan DB sama dengan laravel12-app
# Edit .env:
#   DB_DATABASE=laravel12_app
#   DB_USERNAME=root
#   DB_PASSWORD=...

# 5 — Publish aset Filament
php artisan filament:install --panels

# 6 — Buat akun admin pertama
php artisan db:seed --class=AdminSeeder

# 7 — Link storage
php artisan storage:link

# 8 — Jalankan server (port 8001 agar tidak konflik dengan laravel12-app)
php artisan serve --port=8001
```

Akses panel: **http://localhost:8001/admin**

| Kredensial | Nilai                  |
| ---------- | ---------------------- |
| Email      | admin@skillbantuin.com |
| Password   | Admin@123456           |

> ⚠️ Ganti password segera setelah login pertama.

---

## Fitur

### Filament Panel (`/admin`)

| Resource   | Fitur                                                          |
| ---------- | -------------------------------------------------------------- |
| **Users**  | CRUD lengkap, tabs (All/Active/Suspended/Freelancer/Client/Admin), suspend/aktifkan, toggle admin, global search |
| **Tasks**  | CRUD lengkap, tabs per-status, ubah status, filter overdue & tanpa offer |
| **Offers** | List + view + edit, accept/reject dari panel, progres update   |
| **Payments** | Verifikasi 1-klik + notifikasi otomatis, refund, filter status |
| **Reviews** | CRUD + delete ulasan tidak pantas                             |

### Widgets Dashboard

- **StatsOverviewWidget** — 6 KPI card: revenue, pending payments, users, tasks, offers, completion rate
- **TasksChartWidget** — Line chart 6 bulan: task per status & user baru (switchable filter)
- **RevenueChartWidget** — Bar + line chart: revenue verified vs pending per bulan

### REST API (`/api`)

Semua endpoint dilindungi **Sanctum Bearer token** + **is_admin middleware**.

```
GET    /api/health
GET    /api/admin/stats
GET    /api/admin/me

# Users
GET    /api/admin/users
POST   /api/admin/users
GET    /api/admin/users/{id}
PUT    /api/admin/users/{id}
DELETE /api/admin/users/{id}
PUT    /api/admin/users/{id}/toggle-status
PUT    /api/admin/users/{id}/toggle-admin

# Tasks
GET    /api/admin/tasks
POST   /api/admin/tasks
GET    /api/admin/tasks/{id}
PUT    /api/admin/tasks/{id}
DELETE /api/admin/tasks/{id}

# Offers (read via admin, mutations via laravel12-app)
GET    /api/admin/offers
GET    /api/admin/offers/{id}

# Payments
GET    /api/admin/payments
PUT    /api/admin/payments/{id}/verify
PUT    /api/admin/payments/{id}/refund

# Reviews
GET    /api/admin/reviews
DELETE /api/admin/reviews/{id}

# Notifications broadcast
POST   /api/admin/notifications/broadcast
```

#### Contoh request (curl)

```bash
# Login dulu via laravel12-app untuk dapat token
TOKEN=$(curl -s -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@skillbantuin.com","password":"Admin@123456"}' \
  | jq -r '.data.token')

# Pakai token di admin API
curl -H "Authorization: Bearer $TOKEN" \
     -H "Accept: application/json" \
     http://localhost:8001/api/admin/stats | jq
```

---

## Arsitektur: Shared Database

```
laravel12-app (port 8000)   admin/ (port 8001)
        │                           │
        └──────────────┬────────────┘
                       │
                  MySQL DB
              (laravel12_app)
                       │
        ┌──────────────┼────────────┐
        │              │            │
      users          tasks       payments
     offers        reviews     notifications
```

Kedua aplikasi membaca & menulis ke **database yang sama**.
Perubahan dari Flutter / laravel12-app langsung terlihat di admin panel (polling tiap 30–60 detik), dan sebaliknya.

---

## Cara Dapat Token API Admin

Token dikelola di `laravel12-app`. Login sebagai admin di sana:

```bash
POST http://localhost:8000/api/login
{ "email": "admin@skillbantuin.com", "password": "Admin@123456" }
```

Gunakan token yang dikembalikan sebagai `Authorization: Bearer <token>` di semua request ke `localhost:8001/api/admin/*`.

---

## Struktur Folder

```
admin/
├── app/
│   ├── Filament/
│   │   ├── Resources/
│   │   │   ├── UserResource.php          (+ Pages/)
│   │   │   ├── TaskResource.php          (+ Pages/)
│   │   │   ├── OfferResource.php         (+ Pages/)
│   │   │   ├── PaymentResource.php       (+ Pages/)
│   │   │   └── ReviewResource.php        (+ Pages/)
│   │   └── Widgets/
│   │       ├── StatsOverviewWidget.php
│   │       ├── TasksChartWidget.php
│   │       └── RevenueChartWidget.php
│   ├── Http/
│   │   ├── Controllers/Api/
│   │   │   └── AdminApiController.php    (CRUD + verify + broadcast)
│   │   └── Middleware/
│   │       └── IsAdmin.php
│   ├── Models/                           (mirroring laravel12-app)
│   │   ├── User.php  ← implements FilamentUser
│   │   ├── Task.php, Offer.php, Payment.php
│   │   ├── Review.php, Notification.php, Chat.php, Message.php
│   │   └── FreelancerProfile.php
│   └── Providers/
│       ├── AppServiceProvider.php
│       └── Filament/AdminPanelProvider.php
├── config/
│   ├── auth.php, database.php, cors.php, sanctum.php
├── database/seeders/
│   └── AdminSeeder.php
├── routes/
│   ├── api.php    (REST API)
│   └── web.php    (redirect → /admin)
└── resources/views/filament/
    └── brand.blade.php
```
