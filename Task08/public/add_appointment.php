<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clientName = trim($_POST['client_name']);
    $clientPhone = trim($_POST['client_phone']);
    $empId = (int)$_POST['employee_id'];
    $date = $_POST['appointment_date'];
    $serviceId = (int)$_POST['service_id'];

    if ($clientName && $empId && $date) {
        $pdo->beginTransaction();
        try {
            // Создаем запись
            $stmt = $pdo->prepare("INSERT INTO appointments (client_name, client_phone, employee_id, appointment_date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$clientName, $clientPhone, $empId, $date]);
            $appId = $pdo->lastInsertId();

            // Привязываем услугу
            $stmt2 = $pdo->prepare("INSERT INTO appointment_services (appointment_id, service_id) VALUES (?, ?)");
            $stmt2->execute([$appId, $serviceId]);

            $pdo->commit();
            echo "<p style='color:green'>Запись создана!</p>";
        } catch (Exception $e) {
            $pdo->rollBack();
            echo "<p style='color:red'>Ошибка: " . $e->getMessage() . "</p>";
        }
    }
}

$services = $pdo->query("SELECT * FROM services")->fetchAll();
$masters = $pdo->query("SELECT * FROM employees WHERE is_fired = 0")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Запись</title></head>
<body>
    <h2>Предварительная запись</h2>
    <form method="POST">
        <label>Клиент: <input type="text" name="client_name" required></label><br><br>
        <label>Телефон: <input type="text" name="client_phone"></label><br><br>
        <label>Услуга: 
            <select name="service_id" required>
                <?php foreach ($services as $s): ?>
                    <option value="<?= $s['service_id'] ?>"><?= htmlspecialchars($s['name']) ?> (<?= $s['price'] ?> руб.)</option>
                <?php endforeach; ?>
            </select>
        </label><br><br>
        <label>Мастер: 
            <select name="employee_id" required>
                <?php foreach ($masters as $m): ?>
                    <option value="<?= $m['employee_id'] ?>"><?= htmlspecialchars($m['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label><br><br>
        <label>Дата и время: <input type="datetime-local" name="appointment_date" required></label><br><br>
        <button type="submit">Записаться</button>
    </form>
    <a href="index.php">Назад</a>
</body>
</html>

