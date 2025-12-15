<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="/styles/index.scss">
    <link rel="stylesheet" href="/styles/form.scss">    xx
</head>
<body>
<header>
    <?php if (isset($_SESSION['role'])): ?>
        <?php if ($_SESSION['role'] == '3'): ?>
            <a href="/admin">Управление пользователями</a>
        <?php endif; ?>
    <?php endif; ?>
    <a href="/">Главная</a>
    <a href="/login">Авторизация</a>
    <a href="/logout">Выйти</a>
</header>
<div class="wrapper">
    <?= $content ?>
</div>
</body>
</html>