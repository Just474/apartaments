<form action="/section/<?=$section['id']?>/edit" method="post">
    <input type="date" name="planning_date" value="<?=$section['planning_date']?>">
    <input type="number" name="floors" placeholder="Введите колисество этажей" value="<?=$section['floors']?>">
    <select name="complex_id">
        <?php foreach($complexes as $complex):?>
            <option <?=$complex['id'] == $section['complex_id'] ? "Selected" : ""?> value="<?=$complex['id']?>"><?=$complex['name']?></option>
        <?endforeach;?>
    </select>
    <input type="submit">
</form>