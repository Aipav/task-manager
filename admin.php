<?php
require_once __DIR__ . '/auth.php';

if ($_SESSION['user_role'] !== 'admin') {
    die('Доступ запрещён!');
}

$pageTitle = 'Панель администратора';
require_once __DIR__ . '/templates/header.php';
?>


<h2>Панель администратора</h2>

<p>
    Добро пожаловать,
    <?= htmlspecialchars($_SESSION['user_name']) ?>!
</p>

<p><a href="tasks.php">Все задачи</a></p>

<p><a href="create_task.php">Создать задачу</a></p>

<p><a href="logout.php">Выйти из аккаунта</a></p>


<?php
require_once __DIR__ . '/templates/footer.php';
?>
