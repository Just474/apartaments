<h1><?=$complex['name']?></h1>
<h3>Адрес - <?=$complex['address']?></h3>
<h3>Координаты: долгота - <?=$complex['latitude']?> , широта - <?=$complex['longitude']?> </h3>

<table>
    <tr>
        <td>Название</td>
        <td>Дата сдачи</td>
        <td>Кол-во этажей</td>

        <?php if ($_SESSION['role'] != '1'): ?>
        <td><a href="/section/create?complex_id=<?=$complex['id']?>">Добавить</a></td>
        <?php endif; ?>

    </tr>
    <?php foreach ($sections as $section):?>
    <tr>
        <td><a href="/section/<?=$section['id']?>"><?=$section['name']?></a></td>
        <td><?=$section['planning_date']?></td>
        <td><?=$section['floors']?></td>

        <?php if ($_SESSION['role'] != '1'): ?>
        <td><a href="/section/<?=$section['id']?>/edit">Изменить</a></td>
        <td>
            <form action="/section/<?=$section['id']?>/delete" method="post">
                <input type="hidden" name="id" value="<?=$section['id']?>">
                <input type="submit" value="Удалить">
            </form>
        </td>
        <?php endif; ?>

    </tr>
    <?php endforeach;?>
</table>