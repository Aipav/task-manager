<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if ($_SESSION['user_role'] !== 'admin') {
    die('Доступ запрещён!');
}

// Получаем список работников
$stmt = $pdo->query(
    "SELECT id, name FROM users WHERE role = 'worker'"
);

$workers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Обрабатываем форму
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $assignedTo = $_POST['assigned_to'];

    if ($title === '' || !filter_var($assignedTo, FILTER_VALIDATE_INT)) {
        die('Заполните обязательные поля!');
    }

    $stmt = $pdo->prepare(
        "INSERT INTO tasks (title, description, assigned_to)
         VALUES (:title, :description, :assigned_to)"
    );

    $stmt->execute([
        'title' => $title,
        'description' => $description,
        'assigned_to' => $assignedTo
    ]);

    header('Location: tasks.php');
    exit;
}

$pageTitle = 'Создание задачи';

require_once __DIR__ . '/templates/header.php';

?>

<h2>Создание задачи</h2>

<form method="POST">

    <input
        type="text"
        name="title"
        placeholder="Название задачи"
        required
    >
    <br><br>

    <textarea
        name="description"
        placeholder="Описание задачи"
    ></textarea>
    <br><br>

    <label>Назначить работнику:</label>

    <select name="assigned_to" required>

        <option value="">Выберите работника</option>

        <?php foreach ($workers as $worker): ?>

            <option value="<?= $worker['id'] ?>">
                <?= htmlspecialchars($worker['name']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <br><br>

    <button type="submit">Создать задачу</button>

</form>

<p><a href="tasks.php">Назад к списку задач</a></p>

<?php
require_once __DIR__ . '/templates/footer.php';
?>
