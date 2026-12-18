<?php
require __DIR__ . '/db.php';

$employeeId = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : null;
if ($employeeId === null) {
    die("Не указан ID мастера.");
}

$stmt = $pdo->prepare("SELECT id, full_name FROM employees WHERE id = :id");
$stmt->execute([':id' => $employeeId]);
$employee = $stmt->fetch();
if (!$employee) {
    die("Мастер не найден.");
}

$stmt = $pdo->prepare("SELECT wo.id, wo.completion_date, s.name AS service_name, wo.price_paid
                       FROM work_orders wo
                       JOIN services s ON wo.service_id = s.id
                       WHERE wo.employee_id = :employee_id
                       ORDER BY wo.completion_date DESC");
$stmt->execute([':employee_id' => $employeeId]);
$works = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Выполненные работы — <?= htmlspecialchars($employee['full_name']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        a.btn { display: inline-block; padding: 5px 10px; text-decoration: none;
                border: 1px solid #999; background: #f8f8f8; color: #000;
                border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>
    <h1>Выполненные работы: <?= htmlspecialchars($employee['full_name']) ?></h1>

    <p><a class="btn" href="index.php">← На главную</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Дата выполнения</th>
                <th>Услуга</th>
                <th>Стоимость</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($works as $w): ?>
                <tr>
                    <td><?= $w['id'] ?></td>
                    <td><?= $w['completion_date'] ?></td>
                    <td><?= htmlspecialchars($w['service_name']) ?></td>
                    <td><?= $w['price_paid'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
