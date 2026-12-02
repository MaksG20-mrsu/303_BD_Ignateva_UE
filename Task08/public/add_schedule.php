<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empId = (int)$_POST['employee_id'];
    $date = $_POST['work_date'];
    
    // Для простоты сохраняем в appointments как "занятое время"
    $stmt = $pdo->prepare("INSERT INTO appointments (client_name, client_phone, employee_id, appointment_date, status) VALUES ('График', '000', ?, ?, 'Выполнено')");
    $stmt->execute([$empId, $date . ' 09:00:00']);
    echo "<p style='color:green'>График добавлен!</p>";
}
$masters = $pdo->query("SELECT * FROM employees WHERE is_fired = 0")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>График работы</title></head>
<body>
    <h2>Добавить график работы</h2>
    <form method="POST">
        <label>Мастер: 
            <select name="employee_id">
                <?php foreach ($masters as $m): ?>
                    <option value="<?= $m['employee_id'] ?>"><?= htmlspecialchars($m['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label><br><br>
        <label>Дата: <input type="date" name="work_date" required></label><br><br>
        <button type="submit">Сохранить</button>
    </form>
    <a href="index.php">Назад</a>
</body>
</html>

