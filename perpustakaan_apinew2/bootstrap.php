<?php
require_once __DIR__ . '/config.php';

ini_set('display_errors', '0'); 
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

const SESSION_LIFETIME = 7 * 86400;   // sesi login berlaku 7 hari
ini_set('session.use_only_cookies', '1');
ini_set('session.gc_maxlifetime', (string)SESSION_LIFETIME);
session_name('PERPUSSESSID');
session_set_cookie_params([
    'lifetime' => SESSION_LIFETIME,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

const MAX_ACTIVE = 2; 
const DURATION_DAYS = 7; 

class ApiError extends Exception {
    public int $status;
    public function __construct(string $msg, int $status = 400) {
        parent::__construct($msg);
        $this->status = $status;
    }
}

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
    return $pdo;
}

function json_out(array $payload, int $status = 200): void {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function ok($data = null): void { json_out(['ok' => true, 'data' => $data]); }

set_exception_handler(function (Throwable $e) {
    if ($e instanceof ApiError) {
        json_out(['ok' => false, 'error' => $e->getMessage()], $e->status);
    }
    $msg = DEBUG ? 'Kesalahan server: ' . $e->getMessage() : 'Terjadi kesalahan pada server';
    json_out(['ok' => false, 'error' => $msg], 500);
});

function input(): array {
    static $in = null;
    if ($in === null) {
        $raw = file_get_contents('php://input');
        $d = $raw ? json_decode($raw, true) : [];
        $in = is_array($d) ? $d : [];
    }
    return $in;
}
function str(string $key, string $default = ''): string {
    $v = input()[$key] ?? $default;
    return is_string($v) ? trim($v) : (string)$v;
}
function num(string $key, int $default = 0): int {
    $v = input()[$key] ?? $default;
    return is_numeric($v) ? (int)$v : $default;
}
function login_session(string $role, int $id): void {
    session_regenerate_id(true);
    $_SESSION['role'] = $role;
    $_SESSION['id']   = $id;
    $_SESSION['exp']  = time() + SESSION_LIFETIME;
}

function logout_session(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 3600,
            'path'     => $p['path'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    if (session_status() === PHP_SESSION_ACTIVE) session_destroy();
}

/** @return array{role:string,id:int} */
function auth(?string $need = null): array {
    $role = $_SESSION['role'] ?? null;
    $id   = $_SESSION['id'] ?? null;
    if ($role === null || $id === null) throw new ApiError('Silakan login terlebih dahulu', 401);
    if ((int)($_SESSION['exp'] ?? 0) < time()) {
        logout_session();
        throw new ApiError('Sesi berakhir, silakan login ulang', 401);
    }
    if ($need !== null && $role !== $need) throw new ApiError('Akses ditolak', 403);
    session_write_close();   
    return ['role' => (string)$role, 'id' => (int)$id];
}

function action(): string { return $_GET['action'] ?? ''; }

function base_url(): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return $scheme . '://' . $_SERVER['HTTP_HOST'] . $dir . '/';
}
function sync_expired(): void {
    $pdo = db();
    $rows = $pdo->query("SELECT id, book_id FROM loans WHERE status='Aktif' AND tgl_berakhir <= NOW()")->fetchAll();
    if (!$rows) return;
    $pdo->beginTransaction();
    try {
        $finish = $pdo->prepare("UPDATE loans SET status='Selesai' WHERE id=? AND status='Aktif'");
        $restock = $pdo->prepare('UPDATE books SET stok=stok+1 WHERE id=?');
        foreach ($rows as $r) {
            $finish->execute([(int)$r['id']]);
            if ($finish->rowCount() === 1) $restock->execute([(int)$r['book_id']]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}
function find_or_create_author(string $nama): int {
    $nama = trim(preg_replace('/\s+/u', ' ', $nama));
    if ($nama === '') throw new ApiError('Nama penulis wajib diisi');
    if (mb_strlen($nama) > 100) throw new ApiError('Nama penulis maksimal 100 karakter');
    $pdo = db();
    $find = $pdo->prepare('SELECT id FROM authors WHERE nama=?'); 
    $find->execute([$nama]);
    $id = $find->fetchColumn();
    if ($id !== false) return (int)$id;
    try {
        $pdo->prepare('INSERT INTO authors(nama) VALUES (?)')->execute([$nama]);
        return (int)$pdo->lastInsertId();
    } catch (PDOException $e) {         
        $find->execute([$nama]);
        $id = $find->fetchColumn();
        if ($id !== false) return (int)$id;
        throw $e;
    }
}
function book_row(array $r, bool $withContent = false): array {
    $o = [
        'id' => (int)$r['id'],
        'cover_url' => $r['cover_path'] !== '' ? base_url() . $r['cover_path'] : '',
        'judul' => $r['judul'],
        'author_id' => (int)$r['author_id'],
        'author_nama' => $r['author_nama'],
        'sinopsis' => $r['sinopsis'],
        'isbn' => $r['isbn'],
        'halaman' => (int)$r['halaman'],
        'penerbit' => $r['penerbit'],
        'edisi' => $r['edisi'],
        'stok' => (int)$r['stok'],
    ];
    if ($withContent) $o['isi_ebook'] = $r['isi_ebook'];
    return $o;
}
const LOAN_SELECT = "SELECT l.id, l.user_id, l.book_id, b.judul, a.nama AS author_nama, b.cover_path,
        u.nama AS user_nama, u.email AS user_email,
        UNIX_TIMESTAMP(l.tgl_pinjam)*1000 AS tgl_pinjam,
        UNIX_TIMESTAMP(l.tgl_berakhir)*1000 AS tgl_berakhir,
        UNIX_TIMESTAMP(l.tgl_dikembalikan)*1000 AS tgl_dikembalikan, l.status
    FROM loans l
    JOIN books b ON b.id = l.book_id
    JOIN authors a ON a.id = b.author_id
    JOIN users u ON u.id = l.user_id";

function loan_row(array $r): array {
    return [
        'id' => (int)$r['id'],
        'user_id' => (int)$r['user_id'],
        'book_id' => (int)$r['book_id'],
        'judul' => $r['judul'],
        'author_nama' => $r['author_nama'],
        'cover_url' => $r['cover_path'] !== '' ? base_url() . $r['cover_path'] : '',
        'user_nama' => $r['user_nama'],
        'user_email' => $r['user_email'],
        'tgl_pinjam' => (int)$r['tgl_pinjam'],
        'tgl_berakhir' => (int)$r['tgl_berakhir'],
        'tgl_dikembalikan' => $r['tgl_dikembalikan'] !== null ? (int)$r['tgl_dikembalikan'] : null,
        'status' => $r['status'],
    ];
}