<?php

/**
 * CORS Configuration — SkillBantuin
 *
 * SECURITY: Jangan pernah set allowed_origins ke ['*'] di production.
 * Set CORS_ALLOWED_ORIGINS di .env dengan domain spesifik:
 *   CORS_ALLOWED_ORIGINS=https://app.skillbantuin.com,https://skillbantuin.com
 *
 * Untuk dev lokal (Flutter Web): localhost:* sudah otomatis diizinkan.
 */

$allowedOrigins = array_filter(
    array_map('trim', explode(',', env('CORS_ALLOWED_ORIGINS', '')))
);

// Fallback untuk dev lokal — izinkan localhost di semua port
if (empty($allowedOrigins) || env('APP_ENV') === 'local') {
    $allowedOrigins = [];
    $allowedOriginsPatterns = [
        '#^https?://localhost(:\d+)?$#',
        '#^https?://127\.0\.0\.1(:\d+)?$#',
        '#^https?://10\.\d+\.\d+\.\d+(:\d+)?$#',   // LAN dev
        '#^https?://192\.168\.\d+\.\d+(:\d+)?$#',   // LAN dev
    ];
} else {
    $allowedOriginsPatterns = [];
}

return [
    'paths'                    => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods'          => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
    'allowed_origins'          => $allowedOrigins,
    'allowed_origins_patterns' => $allowedOriginsPatterns,
    'allowed_headers'          => ['Content-Type', 'Authorization', 'X-Requested-With', 'Accept'],
    'exposed_headers'          => [],
    'max_age'                  => 86400,  // 24h preflight cache
    'supports_credentials'     => false,
];
