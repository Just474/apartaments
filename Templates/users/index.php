<h1>Список пользователей</h1>

<table>
    <tr>
        <td>Логин</td>
        <td>Пароль</td>
        <td>Роль</td>
        <td><a href="/admin/user/create">Добавить</a></td>
    </tr>
    <?php foreach($users as $user):?>
        <tr>
            <form action="/admin/user/edit" method="post" class="users">
               <td> <input type="text" name="login" value="<?=$user['login']?>"></td>
               <td> <input type="text" name="pass" value="<?=$user['pass']?>"></td>
               <td>
                   <select name="role" >
                       <option value="1" >Гость</option>
                       <option value="2" <?=$user['role'] == 2 ? "selected" : ""?>>Редактор</option>
                       <option value="3" <?=$user['role'] == 3 ? "selected" : ""?>>Админ</option>
                   </select>
               </td>
                <input type="hidden" name="id" value="<?=$user['id']?>">
               <td><input type="submit" value="Изменить"></td>
            </form>
            <td><a href="/admin/user/<?=$user['id']?>/delete">Удалить</a></td>
        </tr>
    <?php endforeach;?>
</table>