<?php

$config = require __DIR__ . '/../config/local.php';

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $config['host'],
    $config['port'],
    $config['database']
);

$pdo = new PDO($dsn, $config['username'], $config['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$password = 'Demo77';
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$sql = "
    INSERT INTO users (role_id, login, full_name, phone, password_hash)
    SELECT id, 'Conf2027', 'Администратор', '', :password_hash
    FROM roles
    WHERE name = 'admin'
    ON DUPLICATE KEY UPDATE
        password_hash = VALUES(password_hash)
";

$stmt = $pdo->prepare($sql);
$stmt->execute(['password_hash' => $passwordHash]);

echo "Администратор Conf2027 успешно создан или обновлён." . PHP_EOL;