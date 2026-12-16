<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if ($_SESSION['user_role'] !== 'worker') {
    die('Доступ запрещён!');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Неверный запрос!');
}

$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? '';

$allowedStatuses = ['new', 'in_progress', 'completed'];

if (!filter_var($id, FILTER_VALIDATE_INT) ||
    !in_array($status, $allowedStatuses, true)) {
    die('Некорректные данные!');
}

$stmt = $pdo->prepare(
    "UPDATE tasks
     SET status = :status
     WHERE id = :id AND assigned_to = :user_id"
);

$stmt->execute([
    'status' => $status,
    'id' => $id,
    'user_id' => $_SESSION['user_id']
]);

header('Location: worker.php');
exit;
