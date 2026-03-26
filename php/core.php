<?php
declare(strict_types=1);

session_start();

/** Ajusta si tu carpeta en Apache tiene otro nombre */
function base_url(): string {
  return '/TFG_Final';
}

function url_public(string $file): string {
  return base_url() . '/public/' . ltrim($file, '/');
}

function url_asset(string $path): string {
  return base_url() . '/' . ltrim($path, '/');
}

/* Helpers */
function e(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $to): never {
  header('Location: ' . $to);
  exit;
}

/* Flash messages */
function flash_set(string $type, string $msg): void {
  $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function flash_get(): ?array {
  $f = $_SESSION['flash'] ?? null;
  unset($_SESSION['flash']);
  return $f ?: null;
}

/* SQLite */
function db_path(): string {
  return __DIR__ . '/../database/database.sqlite';
}

function db(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) return $pdo;

  $pdo = new PDO('sqlite:' . db_path(), null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);

  $pdo->exec('PRAGMA foreign_keys = ON');
  return $pdo;
}

/* CSRF */
function csrf_token(): string {
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return (string)$_SESSION['csrf_token'];
}

function csrf_check(?string $token): bool {
  $token = (string)($token ?? '');
  $s = (string)($_SESSION['csrf_token'] ?? '');
  return $s !== '' && $token !== '' && hash_equals($s, $token);
}

/* Fecha YYYY-MM-DD */
function valid_date(string $d): bool {
  $dt = DateTime::createFromFormat('Y-m-d', $d);
  return $dt && $dt->format('Y-m-d') === $d;
}

/* Usuarios */
function is_logged_in(): bool {
  return !empty($_SESSION['user']);
}

function current_user(): ?array {
  return $_SESSION['user'] ?? null;
}

function login_user(array $user): void {
  $_SESSION['user'] = [
    'id' => (int)$user['id'],
    'nombre' => (string)$user['nombre'],
    'email' => (string)$user['email'],
    'rol' => (string)($user['rol'] ?? 'user'),
  ];
}

function logout_user(): void {
  unset($_SESSION['user']);
}

function require_login(): void {
  if (!is_logged_in()) {
    flash_set('Error', 'Debes iniciar sesión para acceder.');
    redirect(url_public('perfil.php'));
  }
}

function is_admin(): bool {
  return is_logged_in() && (string)(current_user()['rol'] ?? '') === 'admin';
}

function require_admin(): void {
  if (!is_admin()) {
    flash_set('Error', 'No tienes permisos para acceder al panel de administración.');
    redirect(url_public('perfil.php'));
  }
}

/* NUEVO: bloquear reservas para admin */
function require_booking_access(): void {
  require_login();

  if (is_admin()) {
    flash_set('Error', 'El administrador solo puede consultar y analizar datos. No puede realizar reservas.');
    redirect(url_public('admin.php'));
  }
}

function find_user_by_email(string $email): ?array {
  $stmt = db()->prepare('SELECT * FROM usuarios WHERE email = :email LIMIT 1');
  $stmt->execute([':email' => $email]);
  $user = $stmt->fetch();
  return $user ?: null;
}

function find_user_by_id(int $id): ?array {
  $stmt = db()->prepare('SELECT * FROM usuarios WHERE id = :id LIMIT 1');
  $stmt->execute([':id' => $id]);
  $user = $stmt->fetch();
  return $user ?: null;
}