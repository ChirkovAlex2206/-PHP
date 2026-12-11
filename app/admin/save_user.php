<?php
$login = Cleaner::str($_POST['login']);
$password = Cleaner::str($_POST['password']);
$email = Cleaner::str($_POST['email']);

$user = new User();
$user->login = $login;
$user->password = $password;
$user->email = $email;

if (Eshop::userAdd($user)) {
    header('Location: /admin');
} else {
    echo 'Ошибка добавления';
}