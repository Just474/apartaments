<h1>Добавить Квартиру</h1>

<form action="/apartment/create" method="post" enctype="multipart/form-data">
    <input type="text" placeholder="Введите цену" name="price">
    <input type="text" placeholder="Введите этаж" name="floor">
    <input type="text" placeholder="Введите кол-во комнат" name="rooms">
    <input type="file" name="image">
    <input type="hidden" name="section_id" value="<?=$section_id?>">
    <input type="submit">
</form>