<?php
// Koneksi Database Supabase (PostgreSQL) menggunakan PDO
$host = getenv('SUPABASE_DB_HOST') ?: '';
$db   = getenv('SUPABASE_DB_NAME') ?: 'postgres';
$user = getenv('SUPABASE_DB_USER') ?: 'postgres';
$pass = getenv('SUPABASE_DB_PASSWORD') ?: '';
$port = getenv('SUPABASE_DB_PORT') ?: '5432';
$sslmode = getenv('SUPABASE_DB_SSLMODE') ?: 'require';

// Jika menggunakan Supabase Connection String (DATABASE_URL), mis. connection pooler
$database_url = getenv('DATABASE_URL');
if ($database_url) {
    $dbopts = parse_url($database_url);
    if ($dbopts !== false) {
        $host = $dbopts["host"] ?? $host;
        $port = $dbopts["port"] ?? $port;
        $db   = ltrim($dbopts["path"] ?? $db, '/');
        $user = isset($dbopts["user"]) ? urldecode($dbopts["user"]) : $user;
        $pass = isset($dbopts["pass"]) ? urldecode($dbopts["pass"]) : $pass;
        if (!empty($dbopts["query"])) {
            parse_str($dbopts["query"], $query);
            if (!empty($query["sslmode"])) {
                $sslmode = $query["sslmode"];
            }
        }
    }
}

if ($host === '') {
    die("Koneksi Database Gagal: konfigurasi database belum diatur.");
}

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$db;sslmode=$sslmode";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // Kompatibel dengan transaction pooler Supabase (port 6543)
        PDO::ATTR_EMULATE_PREPARES => true
    ]);
} catch (PDOException $e) {
    error_log("Koneksi Database Gagal: " . $e->getMessage());
    die("Koneksi Database Gagal. Silakan coba beberapa saat lagi atau hubungi admin.");
}
?>
