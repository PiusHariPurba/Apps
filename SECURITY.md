# 🔒 SkillBantuin — Panduan Keamanan

## Setup Awal (Wajib)

### 1. Generate APP_KEY
```bash
cd laravel12-app
cp .env.example .env
php artisan key:generate   # Mengisi APP_KEY otomatis
```
**JANGAN** commit file `.env` ke Git. File `.env` sudah ada di `.gitignore`.

---

### 2. Konfigurasi CORS di .env
```dotenv
# Dev lokal — biarkan kosong (localhost diizinkan otomatis)
CORS_ALLOWED_ORIGINS=

# Production — isi domain spesifik
CORS_ALLOWED_ORIGINS=https://app.skillbantuin.com,https://skillbantuin.com
```

---

### 3. APP_DEBUG wajib false di production
```dotenv
APP_DEBUG=false   # ← WAJIB false — true membocorkan stack trace & SQL query
LOG_LEVEL=error   # ← error di production, debug hanya untuk dev lokal
```

---

### 4. Flutter — Konfigurasi URL via --dart-define

**Dev (emulator Android):**
```bash
flutter run --dart-define=API_URL=http://10.0.2.2:8000/api
```

**Dev (device fisik):**
```bash
flutter run --dart-define=API_URL=http://192.168.1.X:8000/api
```

**Dev (Chrome/Web):**
```bash
flutter run -d chrome \
  --web-browser-flag "--disable-web-security" \
  --dart-define=API_URL=http://localhost:8000/api
```

**Production APK:**
```bash
flutter build apk --release \
  --dart-define=API_URL=https://api.skillbantuin.com/api \
  --dart-define=APP_ENV=production
```

**Production Web:**
```bash
flutter build web \
  --dart-define=API_URL=https://api.skillbantuin.com/api \
  --dart-define=APP_ENV=production
```

**VS Code — launch.json:**
```json
{
  "configurations": [
    {
      "name": "Dev (Emulator)",
      "request": "launch",
      "type": "dart",
      "args": [
        "--dart-define=API_URL=http://10.0.2.2:8000/api",
        "--dart-define=APP_ENV=development"
      ]
    },
    {
      "name": "Dev (Device - sesuaikan IP)",
      "request": "launch",
      "type": "dart",
      "args": [
        "--dart-define=API_URL=http://192.168.X.X:8000/api",
        "--dart-define=APP_ENV=development"
      ]
    }
  ]
}
```

---

### 5. Checklist Production

- [ ] `APP_KEY` sudah di-generate (`php artisan key:generate`)
- [ ] `APP_DEBUG=false`
- [ ] `LOG_LEVEL=error`
- [ ] `DB_PASSWORD` bukan kosong atau 'root'
- [ ] `CORS_ALLOWED_ORIGINS` berisi domain spesifik
- [ ] File `.env` tidak di-commit ke Git
- [ ] Flutter build menggunakan `--dart-define=API_URL=https://...`
- [ ] HTTPS diaktifkan di server (bukan HTTP)
- [ ] Database user bukan `root`

---

## Rate Limiting

Endpoint auth sudah dilindungi rate limiter:

| Endpoint | Limit | Window |
|---|---|---|
| `POST /login` | 5 request | per menit per IP |
| `POST /register` | 10 request | per menit per IP |
| `POST /forgot-password` | 3 request | per menit per IP |
| `POST /reset-password` | 3 request | per menit per IP |

Response saat limit tercapai: `HTTP 429 Too Many Requests`

---

## Melaporkan Kerentanan

Jika menemukan celah keamanan, kirim email ke: **security@skillbantuin.com**
