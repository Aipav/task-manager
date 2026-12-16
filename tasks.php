<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if ($_SESSION['user_role'] !== 'admin') {
    die('Доступ запрещён!');
}

$sql = "SELECT
            tasks.id,
            tasks.title,
            tasks.description,
            tasks.status,
            users.name AS worker_name
        FROM tasks
        JOIN users ON tasks.assigned_to = users.id
        ORDER BY tasks.created_at DESC";

$stmt = $pdo->query($sql);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pageTitle = 'Все задачи';

require_once __DIR__ . '/templates/header.php';
?>

<h2>Все задачи</h2>

<p><a href="create_task.php">Создать задачу</a></p>

<?php if (empty($tasks)): ?>
    <p>Пока задач нет.</p>

<?php else: ?>
    <?php foreach ($tasks as $task): ?>

        <div>
            <h3><?= htmlspecialchars($task['title']) ?></h3>

            <p>
                <?= htmlspecialchars($task['description'] ?? '') ?>
            </p>

            <p>
                Исполнитель:
                <?= htmlspecialchars($task['worker_name']) ?>
            </p>

            <p>
                Статус:
                <?= htmlspecialchars($task['status']) ?>
            </p>

            <a href="edit_task.php?id=<?= $task['id'] ?>">
                Редактировать
            </a>

            <form method="POST" action="delete_task.php">
                <input
                    type="hidden"
                    name="id"
                    value="<?= $task['id'] ?>">

                <button type="submit">Удалить задачу</button>
            </form>

            <hr>
        </div>

    <?php endforeach; ?>
<?php endif; ?>

<p><a href="admin.php">Назад в панель администратора</a></p>

<?php
require_once __DIR__ . '/templates/footer.php';
?>
