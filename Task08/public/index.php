<?php
require __DIR__ . '/db.php';

$stmt = $pdo->prepare("SELECT id, full_name, phone, hire_date, salary_percent
                       FROM employees
                       WHERE fire_date IS NULL
                       ORDER BY full_name");
$stmt->execute();
$employees = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Автомойка — Мастера</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        a.btn, button { display: inline-block; padding: 5px 10px; margin: 2px; text-decoration: none;
                        border: 1px solid #999; background: #f8f8f8; color: #000; border-radius: 4px; font-size: 13px; cursor: pointer; }
        a.btn:hover, button:hover { background: #e0e0e0; }
        .top-links { margin-bottom: 15px; }
        .add-btn { margin-top: 15px; }
    </style>
</head>
<body>
    <h1>Мастера автомойки</h1>

    <div class="top-links">
        <a class="btn" href="appointment_form.php">Предварительная запись</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>ФИО</th>
                <th>Телефон</th>
                <th>Дата приёма</th>
                <th>Процент</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($employees as $e): ?>
                <tr>
                    <td><?= $e['id'] ?></td>
                    <td><?= htmlspecialchars($e['full_name']) ?></td>
                    <td><?= htmlspecialchars($e['phone'] ?? '') ?></td>
                    <td><?= $e['hire_date'] ?></td>
                    <td><?= $e['salary_percent'] ?>%</td>
                    <td>
                        <a class="btn" href="employee_form.php?id=<?= $e['id'] ?>">Редактировать</a>
                        <a class="btn" href="employee_delete.php?id=<?= $e['id'] ?>">Удалить</a>
                        <a class="btn" href="schedules.php?employee_id=<?= $e['id'] ?>">График</a>
                        <a class="btn" href="work_orders.php?employee_id=<?= $e['id'] ?>">Выполненные работы</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="add-btn">
        <a class="btn" href="employee_form.php">Добавить мастера</a>
    </div>
</body>
</html>
