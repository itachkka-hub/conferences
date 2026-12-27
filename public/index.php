<?php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$title = 'Конференции.РФ';
$rooms = [];
$error = null;

try {
    $rooms = \App\Db::pdo()
        ->query('SELECT name FROM rooms ORDER BY id')
        ->fetchAll();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    $error = 'Не удалось подключиться к базе данных. Попробуйте позже.';
}

require __DIR__ . '/../views/header.php';
?>

<h1>Бронирование помещений для конференций</h1>

<?php if ($error !== null): ?>
    <p class="alert alert-error"><?= e($error) ?></p>
<?php else: ?>
    <p>Доступные помещения:</p>
    <ul class="rooms-list">
        <?php foreach ($rooms as $room): ?>
            <li><?= e($room['name']) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php require __DIR__ . '/../views/footer.php'; ?>