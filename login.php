<?php
session_start();
require_once __DIR__ . '/db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = :email"
    );

    $stmt->execute(['email' => $email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header('Location: admin.php');
        } else {
            header('Location: worker.php');
        }

        exit;

    } else {
        $message = 'Неверный email или пароль!';
    }
}
$pageTitle = 'Авторизация';
require_once __DIR__ . '/templates/header.php';
?>

<h2>Авторизация</h2>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">

    <input
        type="email"
        name="email"
        placeholder="Email"
        required>
    <br><br>

    <input
        type="password"
        name="password"
        placeholder="Пароль"
        required>
    <br><br>

    <button type="submit">Войти</button>

</form>
<p><a href="register.php">Нет аккаунта? Зарегистрироваться</a></p>

<?php
require_once __DIR__ . '/templates/footer.php';
?>
