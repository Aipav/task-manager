<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if ($_SESSION['user_role'] !== 'admin') {
    die('Доступ запрещён!');
}

$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    die('Некорректный ID задачи!');
}

// Получаем задачу
$stmt = $pdo->prepare(
    "SELECT * FROM tasks WHERE id = :id"
);
$stmt->execute(['id' => $id]);

$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die('Задача не найдена!');
}

// Получаем работников
$stmt = $pdo->query(
    "SELECT id, name FROM users WHERE role = 'worker'"
);
$workers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Сохраняем изменения
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $assignedTo = $_POST['assigned_to'];

    if ($title === '' || !filter_var($assignedTo, FILTER_VALIDATE_INT)) {
        die('Заполните обязательные поля!');
    }

    $stmt = $pdo->prepare(
        "UPDATE tasks
         SET title = :title,
             description = :description,
             assigned_to = :assigned_to
         WHERE id = :id"
    );

    $stmt->execute([
        'title' => $title,
        'description' => $description,
        'assigned_to' => $assignedTo,
        'id' => $id
    ]);

    header('Location: tasks.php');
    exit;
}

$pageTitle = 'Редактирование задачи';

require_once __DIR__ . '/templates/header.php';

?>

<h2>Редактирование задачи</h2>

<form method="POST">

    <input
        type="text"
        name="title"
        value="<?= htmlspecialchars($task['title']) ?>"
        required
    >
    <br><br>

    <textarea name="description"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
    <br><br>

    <label>Исполнитель:</label>

    <select name="assigned_to" required>

        <?php foreach ($workers as $worker): ?>

            <option
                value="<?= $worker['id'] ?>"
                <?= $worker['id'] == $task['assigned_to'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($worker['name']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <br><br>

    <button type="submit">Сохранить изменения</button>

</form>

<p><a href="tasks.php">Назад к списку задач</a></p>

<?php
require_once __DIR__ . '/templates/footer.php';
?>
