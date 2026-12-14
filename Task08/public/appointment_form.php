<?php
require __DIR__ . '/db.php';

$error = '';
$success = '';

$stmt = $pdo->prepare("SELECT id, name, price, duration_minutes FROM services ORDER BY name");
$stmt->execute();
$services = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT id, name FROM boxes ORDER BY name");
$stmt->execute();
$boxes = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_name = trim($_POST['client_name'] ?? '');
    $client_phone = trim($_POST['client_phone'] ?? '');
    $service_id = (int)($_POST['service_id'] ?? 0);
    $box_id = (int)($_POST['box_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    if ($client_name === '' || $client_phone === '' || $service_id <= 0 || $box_id <= 0 || $date === '' || $time === '') {
        $error = 'Заполните все поля.';
    } else {
        $start_time = $time . ':00';

        $stmt = $pdo->prepare("SELECT duration_minutes FROM services WHERE id = :id");
        $stmt->execute([':id' => $service_id]);
        $duration = $stmt->fetchColumn();

        if ($duration === false) {
            $error = 'Услуга не найдена.';
        } else {
            $end_time = date('H:i:s', strtotime("$date $time +$duration minutes"));

            // Проверяем, свободен ли бокс в это время
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments
                                   WHERE box_id = :box_id
                                     AND start_time < :dt_end
                                     AND end_time > :dt_start");
            $stmt->execute([
                ':box_id' => $box_id,
                ':dt_start' => "$date $start_time",
                ':dt_end' => "$date $end_time",
            ]);
            if ($stmt->fetchColumn() > 0) {
                $error = 'Выбранный бокс занят на это время. Выберите другой.';
            } else {
                // Ищем мастера по графику (сравнение времени через time())
                $stmt = $pdo->prepare("SELECT e.id, e.full_name
                                       FROM employees e
                                       JOIN schedules s ON s.employee_id = e.id
                                       WHERE e.fire_date IS NULL
                                         AND s.work_date = :date
                                         AND time(:time_start) >= time(s.start_time)
                                         AND time(:time_end) <= time(s.end_time)
                                         AND NOT EXISTS (
                                             SELECT 1 FROM appointments a
                                             WHERE a.employee_id = e.id
                                               AND a.start_time < :dt_end
                                               AND a.end_time > :dt_start
                                         )
                                       ORDER BY e.full_name
                                       LIMIT 1");
                $stmt->execute([
                    ':date' => $date,
                    ':time_start' => $start_time,
                    ':time_end' => $end_time,
                    ':dt_start' => "$date $start_time",
                    ':dt_end' => "$date $end_time",
                ]);
                $employee = $stmt->fetch();

                if (!$employee) {
                    $error = 'На это время нет свободного мастера.';
                } else {
                    $stmt = $pdo->prepare("INSERT INTO appointments
                        (client_name, client_phone, service_id, employee_id, box_id, start_time, end_time)
                        VALUES (:client_name, :client_phone, :service_id, :employee_id, :box_id, :start_time, :end_time)");
                    $stmt->execute([
                        ':client_name' => $client_name,
                        ':client_phone' => $client_phone,
                        ':service_id' => $service_id,
                        ':employee_id' => $employee['id'],
                        ':box_id' => $box_id,
                        ':start_time' => "$date $start_time",
                        ':end_time' => "$date $end_time",
                    ]);

                    $success = 'Запись создана. Мастер: ' . $employee['full_name'];
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Предварительная запись</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 450px; }
        label { display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 6px; box-sizing: border-box; }
        button, a { display: inline-block; margin-top: 15px; padding: 6px 12px;
                    text-decoration: none; border: 1px solid #999; background: #f8f8f8;
                    color: #000; border-radius: 4px; cursor: pointer; }
        .error { color: #b00; }
        .success { color: #080; }
    </style>
</head>
<body>
    <h1>Предварительная запись</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <p class="success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Ваше имя:
            <input type="text" name="client_name" required>
        </label>
        <label>Телефон:
            <input type="text" name="client_phone" required>
        </label>
        <label>Услуга:
            <select name="service_id" required>
                <option value="">— Выберите услугу —</option>
                <?php foreach ($services as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?> (<?= $s['price'] ?> ₽)</option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Дата:
            <input type="date" name="date" required>
        </label>
        <label>Время:
            <input type="time" name="time" required>
        </label>
        <label>Бокс:
            <select name="box_id" required>
                <option value="">— Выберите бокс —</option>
                <?php foreach ($boxes as $b): ?>
                    <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Записаться</button>
        <a href="index.php">На главную</a>
    </form>
</body>
</html>