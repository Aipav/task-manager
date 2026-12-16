<?php

require_once __DIR__ . '/auth.php';

echo '<h2>Главная страница</h2>';
echo '<p>Здесь скоро что-то будет</p>';
echo '<p>Привет, ' . htmlspecialchars($_SESSION['user_name']) . '!</p>';

echo '<a href="logout.php">Выйти из аккаунта</a>';

