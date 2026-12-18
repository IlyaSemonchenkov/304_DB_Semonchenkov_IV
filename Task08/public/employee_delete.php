<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
if ($id === null) {
    die("Не указан ID мастера.");
}

$stmt = $pdo->prepare("SELECT id, full_name FROM employees WHERE id = :id");
$stmt->execute([':id' => $id]);
$employee = $stmt->fetch();
if (!$employee) {
    die("Мастер не найден.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE employees SET fire_date = date('now') WHERE id = :id");
    $stmt->execute([':id' => $id]);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удалить мастера</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        button, a { display: inline-block; margin-top: 15px; padding: 6px 12px;
                    text-decoration: none; border: 1px solid #999; background: #f8f8f8;
                    color: #000; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Удалить мастера</h1>

    <p>Вы уверены, что хотите удалить мастера <b><?= htmlspecialchars($employee['full_name']) ?></b>?</p>
    <p>Мастер будет уволен (данные о его работах сохранятся).</p>

    <form method="post">
        <button type="submit">Удалить</button>
        <a href="index.php">Отмена</a>
    </form>
</body>
</html>
