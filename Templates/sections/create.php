<form action="/section/create" method="post">
    <input type="date" name="planning_date">
    <input type="number" name="floors" placeholder="Введите колисество этажей">
    <input type="hidden" value="<?=$_GET['complex_id']?>" name="complex_id">
    <input type="submit">
</form>