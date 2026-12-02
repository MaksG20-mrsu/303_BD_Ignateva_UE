<?php
$dbFile = __DIR__ . '/sto.db';
$isNew = !file_exists($dbFile);
$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($isNew) {
    $pdo->exec(file_get_contents('db_init.sql'));
}

// Получаем мастеров для списка
$employees = $pdo->query("SELECT employee_id, full_name FROM employees")->fetchAll(PDO::FETCH_ASSOC);

// Получаем выбранного мастера из GET-запроса
$selectedId = isset($_GET['employee_id']) && is_numeric($_GET['employee_id']) ? (int)$_GET['employee_id'] : null;

// Запрос данных
$sql = "SELECT e.full_name AS master_name, w.completion_date, s.name AS service_name, s.price
        FROM completed_works w
        JOIN appointments a ON w.appointment_id = a.appointment_id
        JOIN employees e ON a.employee_id = e.employee_id
        JOIN appointment_services aps ON a.appointment_id = aps.appointment_id
        JOIN services s ON aps.service_id = s.service_id";
        
if ($selectedId !== null) {
    $sql .= " WHERE e.employee_id = :emp_id";
}
$sql .= " ORDER BY e.full_name, w.completion_date";

$stmt = $pdo->prepare($sql);
if ($selectedId !== null) {
    $stmt->bindValue(':emp_id', $selectedId, PDO::PARAM_INT);
}
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Услуги СТО</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Список оказанных услуг</h2>
    <form method="GET">
        <label for="employee_id">Выберите мастера: </label>
        <select name="employee_id" id="employee_id" onchange="this.form.submit()">
            <option value="">Все мастера</option>
            <?php foreach ($employees as $emp): ?>
                <option value="<?= $emp['employee_id'] ?>" <?= ($selectedId === $emp['employee_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($emp['full_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if (!empty($results)): ?>
        <table>
            <thead>
                <tr>
                    <th>ФИО мастера</th>
                    <th>Дата работы</th>
                    <th>Услуга</th>
                    <th>Стоимость</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['master_name']) ?></td>
                        <td><?= htmlspecialchars($row['completion_date']) ?></td>
                        <td><?= htmlspecialchars($row['service_name']) ?></td>
                        <td><?= htmlspecialchars($row['price']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Нет данных для отображения.</p>
    <?php endif; ?>
</body>
</html>
