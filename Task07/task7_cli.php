<?php
// Подключение к БД (создаем файл базы, если его нет, и накатываем схему)
$dbFile = __DIR__ . '/sto.db';
$isNew = !file_exists($dbFile);

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($isNew) {
    $sql = file_get_contents('db_init.sql');
    $pdo->exec($sql);
}

// Получаем список всех мастеров для выбора
$stmt = $pdo->query("SELECT employee_id, full_name FROM employees");
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Доступные мастера:\n";
foreach ($employees as $emp) {
    echo "[" . $emp['employee_id'] . "] " . $emp['full_name'] . "\n";
}

echo "\nВведите номер мастера для фильтрации (или нажмите Enter для вывода всех): ";
$input = trim(fgets(STDIN));

// Валидация ввода
$filterId = null;
if ($input !== '') {
    if (is_numeric($input)) {
        $filterId = (int)$input;
    } else {
        echo "Ошибка: введите число или нажмите Enter.\n";
        exit(1);
    }
}

// Формируем SQL-запрос
$sql = "SELECT e.full_name AS master_name, w.completion_date, s.name AS service_name, s.price
        FROM completed_works w
        JOIN appointments a ON w.appointment_id = a.appointment_id
        JOIN employees e ON a.employee_id = e.employee_id
        JOIN appointment_services aps ON a.appointment_id = aps.appointment_id
        JOIN services s ON aps.service_id = s.service_id";

if ($filterId !== null) {
    $sql .= " WHERE e.employee_id = :emp_id";
}

$sql .= " ORDER BY e.full_name, w.completion_date";

$stmt = $pdo->prepare($sql);
if ($filterId !== null) {
    $stmt->bindValue(':emp_id', $filterId, PDO::PARAM_INT);
}
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Вывод таблицы с псевдографикой
if (empty($results)) {
    echo "Нет данных для отображения.\n";
    exit;
}

echo "\n" . str_pad("ФИО мастера", 25) . str_pad("Дата", 20) . str_pad("Услуга", 20) . "Стоимость\n";
echo str_repeat("-", 75) . "\n";

foreach ($results as $row) {
    echo str_pad($row['master_name'], 25) . 
         str_pad($row['completion_date'], 20) . 
         str_pad($row['service_name'], 20) . 
         $row['price'] . "\n";
}
