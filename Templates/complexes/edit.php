<form action="/complex/<?=$complex['id']?>/edit" method="post">
    <h1>Изменить Запись</h1>
    <input type="text" value="<?=$complex['name']?>" name="name">
    <input type="text" value="<?=$complex['address']?>" name="address">
    <input type="number" value="<?=$complex['latitude']?>" name="latitude">
    <input type="number" value="<?=$complex['longitude']?>" name="longitude">
    <input type="submit">
</form>