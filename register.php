<?php
require_once __DIR__ . '/db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($name === '' || $email === '' || $password === '') {
        $message = 'Заполните все поля!';
    } elseif ($password !== $confirmPassword) {
        $message = 'Пароли не совпадают!';
    } else {

        $checkEmail = $pdo->prepare(
            "SELECT id FROM users WHERE email = :email"
        );

        $checkEmail->execute(['email' => $email]);

        if ($checkEmail->fetch()) {
            $message = 'Пользователь с таким email уже существует!';
        } else {

            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (:name, :email, :password)"
            );

            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'password' => $passwordHash
            ]);

            $message = 'Регистрация успешна!';
        }
    }
}
$pageTitle = 'Регистрация';
require_once __DIR__ . '/templates/header.php';
?>

<h2>Регистрация</h2>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">

    <input
        type="text"
        name="name"
        placeholder="Имя"
        required>
    <br><br>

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

    <input
        type="password"
        name="confirm_password"
        placeholder="Повторите пароль"
        required>
    <br><br>

    <button type="submit">Зарегистрироваться</button>

</form>
<p><a href="login.php">Уже есть аккаунт? Войти</a></p>

<?php
require_once __DIR__ . '/templates/footer.php';
?>
