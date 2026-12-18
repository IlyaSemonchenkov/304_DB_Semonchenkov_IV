<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$employee = [
    'full_name' => '',
    'phone' => '',
    'hire_date' => date('Y-m-d'),
    'salary_percent' => '',
];

if ($id !== null) {
    $stmt = $pdo->prepare("SELECT id, full_name, phone, hire_date, salary_percent
                           FROM employees WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $employee = $stmt->fetch();
    if (!$employee) {
        die("Мастер не найден.");
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $hire_date = $_POST['hire_date'] ?? date('Y-m-d');
    $salary_percent = (float)($_POST['salary_percent'] ?? 0);

    if ($full_name === '') {
        $error = 'ФИО не может быть пустым.';
    } elseif ($phone !== '' && !preg_match('/^[0-9+\-\s()]+$/', $phone)) {
    $error = 'Телефон может содержать только цифры, +, -, пробелы и скобки.';
    } elseif ($salary_percent <= 0 || $salary_percent > 100) {
        $error = 'Процент от выручки должен быть больше 0 и не больше 100.';
    } else {
        try {
            if ($id === null) {
                $stmt = $pdo->prepare("INSERT INTO employees (full_name, phone, hire_date, salary_percent)
                                       VALUES (:full_name, :phone, :hire_date, :salary_percent)");
                $stmt->execute([
                    ':full_name' => $full_name,
                    ':phone' => $phone !== '' ? $phone : null,
                    ':hire_date' => $hire_date,
                    ':salary_percent' => $salary_percent,
                ]);
            } else {
                $stmt = $pdo->prepare("UPDATE employees SET full_name = :full_name, phone = :phone,
                                       hire_date = :hire_date, salary_percent = :salary_percent
                                       WHERE id = :id");
                $stmt->execute([
                    ':full_name' => $full_name,
                    ':phone' => $phone !== '' ? $phone : null,
                    ':hire_date' => $hire_date,
                    ':salary_percent' => $salary_percent,
                    ':id' => $id,
                ]);
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'UNIQUE constraint failed: employees.phone')) {
                $error = 'Мастер с таким телефоном уже существует. Укажите другой номер.';
            } else {
                $error = 'Ошибка сохранения: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $id === null ? 'Добавить мастера' : 'Редактировать мастера' ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; }
        label { display: block; margin-top: 10px; }
        input { width: 100%; padding: 6px; box-sizing: border-box; }
        button, a { display: inline-block; margin-top: 15px; padding: 6px 12px;
                    text-decoration: none; border: 1px solid #999; background: #f8f8f8;
                    color: #000; border-radius: 4px; cursor: pointer; }
        .error { color: #b00; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1><?= $id === null ? 'Добавить мастера' : 'Редактировать мастера' ?></h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>ФИО:
            <input type="text" name="full_name" value="<?= htmlspecialchars($employee['full_name']) ?>" required>
        </label>
        <label>Телефон (уникальный):
            <input type="text" name="phone" value="<?= htmlspecialchars($employee['phone'] ?? '') ?>">
        </label>
        <label>Дата приёма:
            <input type="date" name="hire_date" value="<?= htmlspecialchars($employee['hire_date'] ?? '') ?>" required>
        </label>
        <label>Процент от выручки (1–100):
            <input type="number" step="0.01" min="0.01" max="100" name="salary_percent"
                   value="<?= htmlspecialchars($employee['salary_percent'] ?? '') ?>" required>
        </label>
        <button type="submit">Сохранить</button>
        <a href="index.php">Отмена</a>
    </form>
</body>
</html>