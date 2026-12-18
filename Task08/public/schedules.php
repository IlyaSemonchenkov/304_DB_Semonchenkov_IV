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

$stmt = $pdo->prepare("SELECT id, work_date, start_time, end_time
                       FROM schedules
                       WHERE employee_id = :employee_id
                       ORDER BY work_date, start_time");
$stmt->execute([':employee_id' => $employeeId]);
$schedules = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>График — <?= htmlspecialchars($employee['full_name']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        a.btn { display: inline-block; padding: 5px 10px; margin: 2px; text-decoration: none;
                border: 1px solid #999; background: #f8f8f8; color: #000; border-radius: 4px; font-size: 13px; }
        a.btn:hover { background: #e0e0e0; }
    </style>
</head>
<body>
    <h1>График работы: <?= htmlspecialchars($employee['full_name']) ?></h1>

    <p><a class="btn" href="index.php">← На главную</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Дата</th>
                <th>Начало</th>
                <th>Конец</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($schedules as $s): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><?= $s['work_date'] ?></td>
                    <td><?= $s['start_time'] ?></td>
                    <td><?= $s['end_time'] ?></td>
                    <td>
                        <a class="btn" href="schedule_form.php?id=<?= $s['id'] ?>&employee_id=<?= $employeeId ?>">Редактировать</a>
                        <a class="btn" href="schedule_delete.php?id=<?= $s['id'] ?>&employee_id=<?= $employeeId ?>">Удалить</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>
        <a class="btn" href="schedule_form.php?employee_id=<?= $employeeId ?>">Добавить смену</a>
    </p>
</body>
</html>
