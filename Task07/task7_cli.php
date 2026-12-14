<?php
// ============================================================
// Лабораторная работа 7. Консольное приложение
// ============================================================

$dsn = 'sqlite:' . __DIR__ . '/car_wash.db';
try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage() . "\n");
}

// --- Список мастеров ---
$stmt = $pdo->prepare("SELECT id, full_name FROM employees ORDER BY full_name");
$stmt->execute();
$employees = $stmt->fetchAll();

echo "Список мастеров:\n";
foreach ($employees as $e) {
    echo "  {$e['id']} — {$e['full_name']}\n";
}

echo "\nВведите номер мастера (или нажмите Enter для вывода всех): ";
$input = trim(fgets(STDIN));

$filterId = null;
if ($input !== '') {
    if (!ctype_digit($input)) {
        die("Ошибка: нужно ввести число.\n");
    }
    $filterId = (int)$input;
    $check = $pdo->prepare("SELECT COUNT(*) FROM employees WHERE id = :id");
    $check->execute([':id' => $filterId]);
    if ($check->fetchColumn() == 0) {
        die("Ошибка: мастера с номером $filterId не существует.\n");
    }
}

// --- Запрос ---
$sql = "SELECT e.id AS employee_id, e.full_name, wo.completion_date, s.name AS service_name, wo.price_paid
        FROM work_orders wo
        JOIN employees e ON wo.employee_id = e.id
        JOIN services s ON wo.service_id = s.id";

$params = [];
if ($filterId !== null) {
    $sql .= " WHERE e.id = :employee_id";
    $params[':employee_id'] = $filterId;
}
$sql .= " ORDER BY e.full_name, wo.completion_date";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$headers = ['ID', 'ФИО мастера', 'Дата работы', 'Услуга', 'Стоимость'];

$widths = [];
foreach ($headers as $i => $h) {
    $widths[$i] = strlen($h);
}
foreach ($rows as $row) {
    $values = [$row['employee_id'], $row['full_name'], $row['completion_date'], $row['service_name'], $row['price_paid']];
    foreach ($values as $i => $v) {
        if (strlen($v) > $widths[$i]) {
            $widths[$i] = strlen($v);
        }
    }
}

function separator($widths) {
    $line = '+';
    foreach ($widths as $w) {
        $line .= str_repeat('-', $w + 2) . '+';
    }
    return $line . "\n";
}

echo "\n" . separator($widths);
echo '|';
foreach ($headers as $i => $h) {
    echo ' ' . str_pad($h, $widths[$i]) . ' |';
}
echo "\n" . separator($widths);

foreach ($rows as $row) {
    $values = [$row['employee_id'], $row['full_name'], $row['completion_date'], $row['service_name'], $row['price_paid']];
    echo '|';
    foreach ($values as $i => $v) {
        echo ' ' . str_pad($v, $widths[$i]) . ' |';
    }
    echo "\n";
}
echo separator($widths);
echo "\nВсего записей: " . count($rows) . "\n";
