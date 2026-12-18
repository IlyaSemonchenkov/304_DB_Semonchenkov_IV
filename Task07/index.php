<?php
// ============================================================
// Лабораторная работа 7. Веб-приложение
// ============================================================

$dsn = 'sqlite:' . __DIR__ . '/car_wash.db';
try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

// Список мастеров для выпадающего списка
$stmt = $pdo->prepare("SELECT id, full_name FROM employees ORDER BY full_name");
$stmt->execute();
$employees = $stmt->fetchAll();

// Выбранный мастер
$selectedId = isset($_GET['employee_id']) && $_GET['employee_id'] !== '' ? (int)$_GET['employee_id'] : null;

// Запрос
$sql = "SELECT e.id AS employee_id, e.full_name, wo.completion_date, s.name AS service_name, wo.price_paid
        FROM work_orders wo
        JOIN employees e ON wo.employee_id = e.id
        JOIN services s ON wo.service_id = s.id";

$params = [];
if ($selectedId !== null) {
    $sql .= " WHERE e.id = :employee_id";
    $params[':employee_id'] = $selectedId;
}
$sql .= " ORDER BY e.full_name, wo.completion_date";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Услуги мастеров — Автомойка</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        form { margin-bottom: 10px; }
        select, button { padding: 5px 10px; font-size: 14px; }
        .total { margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Список услуг, оказанных мастерами</h1>

    <form method="get" action="">
        <label for="employee_id">Мастер:</label>
        <select name="employee_id" id="employee_id">
            <option value="">— Все мастера —</option>
            <?php foreach ($employees as $e): ?>
                <option value="<?= $e['id'] ?>" <?= ($selectedId == $e['id'] ? 'selected' : '') ?>>
                    <?= htmlspecialchars($e['full_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Показать</button>
    </form>

    <?php if (count($rows) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО мастера</th>
                    <th>Дата работы</th>
                    <th>Услуга</th>
                    <th>Стоимость</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?php print $row['employee_id']; ?></td>
                        <td><?= htmlspecialchars($row['full_name']) ?></td>
                        <td><?= $row['completion_date'] ?></td>
                        <td><?= htmlspecialchars($row['service_name']) ?></td>
                        <td><?= $row['price_paid'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p class="total">Всего записей: <?= count($rows) ?></p>
    <?php else: ?>
        <p>Записей нет.</p>
    <?php endif; ?>
</body>
</html>
