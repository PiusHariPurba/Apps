#!/usr/bin/env bash
# =============================================================================
# SkillBantuin Admin Panel — Setup Script
# =============================================================================
# Jalankan dari dalam folder admin/:
#   chmod +x setup.sh && ./setup.sh
# =============================================================================

set -e

BLUE='\033[0;34m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

header() { echo -e "\n${BLUE}▶ $1${NC}"; }
success() { echo -e "${GREEN}✓ $1${NC}"; }
warn()    { echo -e "${YELLOW}⚠ $1${NC}"; }
error()   { echo -e "${RED}✗ $1${NC}"; exit 1; }

echo -e "${BLUE}"
echo "╔══════════════════════════════════════════════╗"
echo "║    SkillBantuin Admin Panel — Installer      ║"
echo "║    Laravel 12 + Filament v3                  ║"
echo "╚══════════════════════════════════════════════╝"
echo -e "${NC}"

# ─── Check requirements ──────────────────────────────────────────────────────
header "Memeriksa requirements..."

command -v php  >/dev/null 2>&1 || error "PHP tidak ditemukan. Install PHP 8.2+."
command -v composer >/dev/null 2>&1 || error "Composer tidak ditemukan."

PHP_VERSION=$(php -r "echo PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION;")
echo "  PHP versi: ${PHP_VERSION}"

if ! php -r "exit(version_compare(PHP_VERSION, '8.2.0', '>=') ? 0 : 1);"; then
    error "PHP 8.2+ dibutuhkan. Saat ini: ${PHP_VERSION}"
fi

success "Requirements OK"

# ─── Install dependencies ─────────────────────────────────────────────────────
header "Menginstall Composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader
success "Dependencies terinstall"

# ─── Setup .env ──────────────────────────────────────────────────────────────
header "Menyiapkan .env..."

if [ ! -f ".env" ]; then
    cp .env.example .env
    warn ".env dibuat dari .env.example. Sesuaikan DB_* agar sama dengan laravel12-app!"
else
    success ".env sudah ada"
fi

# Generate app key jika belum ada
APP_KEY=$(grep "^APP_KEY=" .env | cut -d '=' -f2)
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "" ]; then
    php artisan key:generate
    success "APP_KEY digenerate"
else
    success "APP_KEY sudah ada"
fi

# ─── Check DB connection ─────────────────────────────────────────────────────
header "Memeriksa koneksi database..."
if php artisan migrate:status >/dev/null 2>&1; then
    success "Database terhubung"
else
    warn "Tidak bisa terhubung ke database. Pastikan:"
    warn "  1. MySQL berjalan"
    warn "  2. DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env sudah benar"
    warn "  3. Database '$(grep '^DB_DATABASE=' .env | cut -d= -f2)' sudah ada"
    echo ""
    warn "Lanjutkan setup meski DB belum terhubung? (y/n)"
    read -r CONTINUE
    [ "$CONTINUE" != "y" ] && exit 1
fi

# ─── Publish Filament assets ─────────────────────────────────────────────────
header "Mempublish aset Filament..."
php artisan vendor:publish --tag=filament-config --force --no-interaction 2>/dev/null || true
php artisan vendor:publish --tag=filament-views --force --no-interaction 2>/dev/null || true
success "Aset Filament dipublish"

# ─── Storage link ────────────────────────────────────────────────────────────
header "Membuat storage symlink..."
php artisan storage:link --force 2>/dev/null || warn "Storage link sudah ada atau gagal dibuat"
success "Storage link OK"

# ─── Cache ───────────────────────────────────────────────────────────────────
header "Optimisasi cache..."
php artisan config:cache
php artisan route:cache
success "Cache OK"

# ─── Seeder ──────────────────────────────────────────────────────────────────
header "Membuat akun admin pertama..."
php artisan db:seed --class=AdminSeeder --no-interaction 2>/dev/null || warn "Seeder gagal (mungkin DB belum terhubung)"

# ─── Selesai ─────────────────────────────────────────────────────────────────
echo ""
echo -e "${GREEN}"
echo "╔══════════════════════════════════════════════════════════════╗"
echo "║                     SETUP SELESAI! 🎉                        ║"
echo "╠══════════════════════════════════════════════════════════════╣"
echo "║                                                              ║"
echo "║  Jalankan server:                                            ║"
echo "║    php artisan serve --port=8001                             ║"
echo "║                                                              ║"
echo "║  Akses panel:    http://localhost:8001/admin                 ║"
echo "║  Email:          admin@skillbantuin.com                      ║"
echo "║  Password:       Admin@123456  ← Ganti segera!              ║"
echo "║                                                              ║"
echo "║  API Base URL:   http://localhost:8001/api/admin             ║"
echo "║                                                              ║"
echo "╚══════════════════════════════════════════════════════════════╝"
echo -e "${NC}"
