<?php
$host = '127.0.0.1';
$db   = 'POLL';
$user = 'root';
$pass = 'YOUR_PASSWORD_HERE';
$charset = 'utf8mb4';
$admin_pass = 'YOUR_ADMIN_PASSWORD_FOR_DASHBOARD'; // 관리자 대시보드 로그인 비밀번호

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
