<?php
header('Content-Type: text/html; charset=utf-8');
$dbPath = __DIR__ . '/../data/sto.db';
$isNew = !file_exists($dbPath);

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    if ($isNew) {
        $sql = file_get_contents(__DIR__ . '/../data/db_init.sql');
        $pdo->exec($sql);
    }
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}
?>

