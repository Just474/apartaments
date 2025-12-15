<h1>Добавление пользователей</h1>

<form action="/admin/user/create" method="post" class="users">
    <input type="text" name="login" placeholder="Введите имя пользователя" >
     <input type="text" name="pass" placeholder="Введите пароль пользователя">
        <select name="role" >
            <option value="1">Гость</option>
            <option value="2">Редактор</option>
            <option value="3">Админ</option>
        </select>
    <input type="submit" value="Создать">
</form>
