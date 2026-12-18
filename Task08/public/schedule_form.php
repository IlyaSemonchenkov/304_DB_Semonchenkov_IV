<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$employeeId = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : null;

if ($employeeId === null && $id !== null) {
    $stmt = $pdo->prepare("SELECT employee_id FROM schedules WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if ($row) $employeeId = (int)$row['employee_id'];
}

$schedule = [
    'work_date' => date('Y-m-d'),
    'start_time' => '09:00',
    'end_time' => '18:00',
];

if ($id !== null) {
    $stmt = $pdo->prepare("SELECT work_date, start_time, end_time FROM schedules WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $schedule = $stmt->fetch();
    if (!$schedule) die("Смена не найдена.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $work_date = $_POST['work_date'] ?? date('Y-m-d');
    $start_time = $_POST['start_time'] ?? '09:00';
    $end_time = $_POST['end_time'] ?? '18:00';

    if ($id === null) {
        $stmt = $pdo->prepare("INSERT INTO schedules (employee_id, work_date, start_time, end_time)
                               VALUES (:employee_id, :work_date, :start_time, :end_time)");
        $stmt->execute([
            ':employee_id' => $employeeId,
            ':work_date' => $work_date,
            ':start_time' => $start_time,
            ':end_time' => $end_time,
        ]);
    } else {
        $stmt = $pdo->prepare("UPDATE schedules SET work_date = :work_date, start_time = :start_time,
                               end_time = :end_time WHERE id = :id");
        $stmt->execute([
            ':work_date' => $work_date,
            ':start_time' => $start_time,
            ':end_time' => $end_time,
            ':id' => $id,
        ]);
    }

    header('Location: schedules.php?employee_id=' . $employeeId);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $id === null ? 'Добавить смену' : 'Редактировать смену' ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 350px; }
        label { display: block; margin-top: 10px; }
        input { width: 100%; padding: 6px; box-sizing: border-box; }
        button, a { display: inline-block; margin-top: 15px; padding: 6px 12px;
                    text-decoration: none; border: 1px solid #999; background: #f8f8f8;
                    color: #000; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1><?= $id === null ? 'Добавить смену' : 'Редактировать смену' ?></h1>

    <form method="post">
        <label>Дата:
            <input type="date" name="work_date" value="<?= htmlspecialchars($schedule['work_date']) ?>" required>
        </label>
        <label>Начало:
            <input type="time" name="start_time" value="<?= htmlspecialchars($schedule['start_time']) ?>" required>
        </label>
        <label>Конец:
            <input type="time" name="end_time" value="<?= htmlspecialchars($schedule['end_time']) ?>" required>
        </label>
        <button type="submit">Сохранить</button>
        <a href="schedules.php?employee_id=<?= $employeeId ?>">Отмена</a>
    </form>
</body>
</html>
