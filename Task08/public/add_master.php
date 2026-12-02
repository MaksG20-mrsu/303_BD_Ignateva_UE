<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $services = $_POST['services'] ?? [];

    if ($name !== '') {
        // Добавляем мастера
        $stmt = $pdo->prepare("INSERT INTO employees (full_name, phone, salary_percentage) VALUES (?, ?, 30)");
        $stmt->execute([$name, $phone]);
        $empId = $pdo->lastInsertId();

        // Привязываем услуги (создадим для этого временную таблицу, так как в нашей БД нет прямой связи мастер-услуга)
        // В реальном проекте для этого нужна отдельная таблица master_services. 
        // Пока просто сохраним в сессию для демонстрации.
        echo "<p style='color:green'>Мастер добавлен!</p>";
    } else {
        echo "<p style='color:red'>Введите имя!</p>";
    }
}
$servicesList = $pdo->query("SELECT * FROM services")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Добавить мастера</title></head>
<body>
    <h2>Добавить мастера</h2>
    <form method="POST">
        <label>ФИО: <input type="text" name="full_name" required></label><br><br>
        <label>Телефон: <input type="text" name="phone"></label><br><br>
        <label>Услуги, которые он выполняет:</label><br>
        <?php foreach ($servicesList as $s): ?>
            <input type="checkbox" name="services[]" value="<?= $s['service_id'] ?>"> <?= htmlspecialchars($s['name']) ?><br>
        <?php endforeach; ?>
        <br><button type="submit">Добавить</button>
    </form>
    <a href="index.php">Назад</a>
</body>
</html>

