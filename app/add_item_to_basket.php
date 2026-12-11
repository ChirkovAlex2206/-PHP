<?php
if (isset($_GET['id'])) {
    Eshop::addItemToBasket((int)$_GET['id']);
}
header('Location: /catalog');
exit;