<?php
if (isset($_GET['id'])) {
    Eshop::removeItemFromBasket((int)$_GET['id']);
}
header('Location: /basket');
exit;