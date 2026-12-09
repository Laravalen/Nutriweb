<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Prefixo da aplicação: funciona em localhost/GastroMatch/public e em virtual host. */
function app_base_path(): string {
    static $base = null;
    if ($base !== null) return $base;
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = rtrim(str_replace('\\', '/', dirname($script)), '/');
    $base = ($dir === '' || $dir === '.') ? '' : $dir;
    return $base;
}
function url(string $path = '/'): string {
    $path = '/' . ltrim($path, '/');
    return app_base_path() . $path;
}
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array {
    if (!isset($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash']; unset($_SESSION['flash']); return $flash;
}
function redirect(string $path): void {
    if (preg_match('~^https?://~i', $path)) { header("Location: {$path}"); }
    else { header('Location: ' . url($path)); }
    exit;
}
function calculate_distance_km(float $lat1, float $lon1, float $lat2, float $lon2): float {
    $earthRadius = 6371;
    $dLat = deg2rad($lat2 - $lat1); $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
    return round($earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a)), 1);
}
