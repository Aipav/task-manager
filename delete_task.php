<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if ($_SESSION['user_role'] !== 'admin') {
    die('Доступ запрещён!');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Неверный запрос!');
}

$id = $_POST['id'];

$stmt = $pdo->prepare(
    "DELETE FROM tasks WHERE id = :id"
);

$stmt->execute(['id' => $id]);

header('Location: tasks.php');
exit;
