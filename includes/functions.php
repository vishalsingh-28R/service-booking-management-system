<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function text_length(string $value): int { if (function_exists('mb_strlen')) return mb_strlen($value, 'UTF-8'); $count = preg_match_all('/./us', $value); return $count === false ? strlen($value) : $count; }
function app_base_path(): string {
    if (APP_BASE_URL !== '') return rtrim(APP_BASE_URL, '/');
    $directory = str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/')));
    if (str_ends_with($directory, '/admin')) $directory = dirname($directory);
    return $directory === '/' || $directory === '.' ? '' : rtrim($directory, '/');
}
function url(string $path = ''): string { $base = app_base_path(); return $base . ($path === '' ? '' : '/' . ltrim($path, '/')); }
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type'=>$type,'message'=>$message]; }
function take_flash(): ?array { $item = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return is_array($item) ? $item : null; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void {
    $sent = (string)($_POST['csrf_token'] ?? '');
    if ($sent === '' || !hash_equals(csrf_token(), $sent)) { http_response_code(419); exit('Your form session expired. Please go back and try again.'); }
}
function current_user(): ?array {
    $id = (int)($_SESSION['user_id'] ?? 0);
    return $id > 0 ? Database::find('users', $id) : null;
}
function is_logged_in(): bool { return current_user() !== null; }
function is_admin(): bool { return (current_user()['role'] ?? '') === 'admin'; }
function require_login(): void { if (!is_logged_in()) { flash('warning','Please sign in to continue.'); redirect('login.php'); } }
function require_admin(): void { require_login(); if (!is_admin()) { http_response_code(403); exit('Administrator access is required.'); } }
function category_by_id(int $id): ?array { return Database::find('categories', $id); }
function provider_by_id(int $id): ?array { return Database::find('providers', $id); }
function user_by_id(int $id): ?array { return Database::find('users', $id); }
function booking_provider(array $booking): ?array { return provider_by_id((int)$booking['provider_id']); }
function booking_customer(array $booking): ?array { return user_by_id((int)$booking['user_id']); }
function booking_category(array $booking): ?array { return category_by_id((int)$booking['category_id']); }
function status_class(string $status): string {
    return match (strtolower($status)) { 'confirmed'=>'success','completed'=>'primary','cancelled'=>'danger',default=>'warning' };
}
function format_date(string $date): string { $time = strtotime($date); return $time ? date('d M Y', $time) : $date; }
function demo_credentials(): array { return ['admin'=>'admin@servicehub.local / Admin@123','customer'=>'vishal@example.com / Vishal@123']; }
function money_placeholder(): string { return 'Quote provided after inspection'; }
function booking_rows_for_user(int $userId): array {
    return array_values(array_filter(Database::all('bookings'), static fn($row) => (int)$row['user_id'] === $userId));
}
function total_for(string $table): int { return count(Database::all($table)); }
