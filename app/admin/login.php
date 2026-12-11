<?php
$login = Cleaner::str($_POST['login']);
$password = Cleaner::str($_POST['password']);

$user = new User();
$user->login = $login;
$user->password = $password;

if (Eshop::userCheck($user)) {
    Eshop::logIn($user);
    header('Location: /admin');
} else {
    echo 'Неверный логин или пароль. <a href="/enter">Назад</a>';
}