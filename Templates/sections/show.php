<h1><?=$section['name']?></h1>
<h3>Дата сдачи: <?=$section['planning_date']?></h3>
<h3>Количество этажей: <?=$section['floors']?></h3>

<table>
    <tr>
        <td>Цена</td>
        <td>Изображение</td>
        <?php if ($_SESSION['role'] != '1'): ?>
        <td><a href="/apartment/create?section_id=<?=$section['id']?>">Добавить</a></td>
        <?php endif; ?>
    </tr>
<?php foreach($apartments as $apartment):?>
    <tr>
        <td><?=$apartment['price']?></td>
        <td>
            <img src="<?=$apartment['image']?>" alt="Изображение планировки">
        </td>
        <?php if ($_SESSION['role'] != '1'): ?>
        <td><a href="/apartment/<?=$apartment['id']?>/edit">Изменить</a></td>
        <td><a href="/apartment/<?=$apartment['id']?>/delete">Удалить</a></td>
        <?php endif;?>
    </tr>
    <?php endforeach;?>
</table>