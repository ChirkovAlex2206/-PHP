<?php
$title = Cleaner::str($_POST['title']);
$author = Cleaner::str($_POST['author']);
$pubyear = Cleaner::uint($_POST['pubyear']);
$price = (float)$_POST['price'];

$kniga = new Book();
$kniga->title = $title;
$kniga->author = $author;
$kniga->pubyear = $pubyear;
$kniga->price = $price;

if (Eshop::addItemToCatalog($kniga)) {
    header('Location: /admin/add_item_to_catalog');
} else {
    echo 'Ошибка добавления товара';
}