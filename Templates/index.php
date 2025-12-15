<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<table>
    <tr>
        <td>Навзание ЖК</td>
        <td>Адрес</td>
        <?php if ($_SESSION['role'] != '1'): ?>
        <td><a href="/complex/create">Добавить</a></td>
        <?php endif; ?>
    </tr>
    <?php foreach ($complexes as $complex):?>
    <tr>
        <td><a href="/complex/<?=$complex['slug']?>"><?=$complex['name']?></a></td>
        <td><?=$complex['address']?></td>
        <?php if ($_SESSION['role'] != '1'): ?>
        <td><a href="complex/<?=$complex['id']?>/edit">Изменить</a></td>
        <td>
            <form action="/complex/<?=$complex['id']?>/delete" method="post">
                <input type="hidden" name="id" value="<?=$complex['id']?>">
                <input type="submit" value="Удалить">
            </form>
        </td>
        <?php endif;?>
    </tr>
    <?php endforeach;?>
</table>
</body>
</html>