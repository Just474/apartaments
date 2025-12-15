<h1>Изменение данных квратиры</h1>

<form action="/apartment/<?=$apartment['id']?>/edit" method="post" enctype="multipart/form-data">
    <input type="text" name="price" value="<?=$apartment['price']?>">
    <input type="text" name="floor" value="<?=$apartment['floor']?>">
    <input type="text" name="rooms" value="<?=$apartment['rooms']?>">
    <input type="hidden" name="id" value="<?=$apartment['id']?>">
    <input type="file" name="image" >
    <input type="submit">
</form>