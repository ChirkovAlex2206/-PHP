<?php
$customer = Cleaner::str($_POST['customer']);
$email = Cleaner::str($_POST['email']);
$phone = Cleaner::str($_POST['phone']);
$address = Cleaner::str($_POST['address']);

$zakaz = new Order();
$zakaz->customer = $customer;
$zakaz->email = $email;
$zakaz->phone = $phone;
$zakaz->address = $address;
$zakaz->items = Basket::$items;

if (count($zakaz->items) > 1) {
    Eshop::saveOrder($zakaz);
    header('Location: /catalog');
} else {
    echo 'Корзина пуста';
}