<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if ($_SESSION['user_role'] !== 'worker') {
    die('Доступ запрещён!');
}

$stmt = $pdo->prepare(
    "SELECT * FROM tasks
     WHERE assigned_to = :user_id
     ORDER BY created_at DESC"
);

$stmt->execute([
    'user_id' => $_SESSION['user_id']
]);

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pageTitle = 'Мои задачи';

require_once __DIR__ . '/templates/header.php';
?>


<h2>Мои задачи</h2>

<?php if (empty($tasks)): ?>
    <p>У вас пока нет назначенных задач.</p>

<?php else: ?>
    <?php foreach ($tasks as $task): ?>

        <div>
            <h3><?= htmlspecialchars($task['title']) ?></h3>

            <p>
                <?= htmlspecialchars($task['description'] ?? '') ?>
            </p>

            <p>
                Статус:
                <?= htmlspecialchars($task['status']) ?>
            </p>

            <form method="POST" action="update_status.php">

                <input
                    type="hidden"
                    name="id"
                    value="<?= $task['id'] ?>">

                <select name="status">
                    <option value="new"
                        <?= $task['status'] === 'new' ? 'selected' : '' ?>>
                        Новая
                    </option>

                    <option value="in_progress"
                        <?= $task['status'] === 'in_progress' ? 'selected' : '' ?>>
                        В процессе
                    </option>

                    <option value="completed"
                        <?= $task['status'] === 'completed' ? 'selected' : '' ?>>
                        Выполнена
                    </option>
                </select>

                <button type="submit">Изменить статус</button>

            </form>

            <hr>
        </div>

    <?php endforeach; ?>

<?php endif; ?>

<p><a href="logout.php">Выйти из аккаунта</a></p>

<?php
require_once __DIR__ . '/templates/footer.php';
?>
