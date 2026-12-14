<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$employeeId = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : null;

if ($id === null) die("Не указан ID смены.");

$stmt = $pdo->prepare("SELECT id, work_date, start_time, end_time, employee_id FROM schedules WHERE id = :id");
$stmt->execute([':id' => $id]);
$schedule = $stmt->fetch();
if (!$schedule) die("Смена не найдена.");

if ($employeeId === null) $employeeId = (int)$schedule['employee_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM schedules WHERE id = :id");
    $stmt->execute([':id' => $id]);

    header('Location: schedules.php?employee_id=' . $employeeId);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удалить смену</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        button, a { display: inline-block; margin-top: 15px; padding: 6px 12px;
                    text-decoration: none; border: 1px solid #999; background: #f8f8f8;
                    color: #000; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Удалить смену</h1>

    <p>Удалить смену на <b><?= htmlspecialchars($schedule['work_date']) ?></b>
       (<?= htmlspecialchars($schedule['start_time']) ?> — <?= htmlspecialchars($schedule['end_time']) ?>)?</p>

    <form method="post">
        <button type="submit">Удалить</button>
        <a href="schedules.php?employee_id=<?= $employeeId ?>">Отмена</a>
    </form>
</body>
</html>
