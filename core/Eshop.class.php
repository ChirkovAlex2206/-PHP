<?php
class Eshop {
    public static $db;

    public static function init($nastroyki_bd) {
        $dsn = "mysql:host={$nastroyki_bd['HOST']};dbname={$nastroyki_bd['NAME']};charset=utf8mb4";
        self::$db = new PDO($dsn, $nastroyki_bd['USER'], $nastroyki_bd['PASS']);
        self::$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public static function addItemToCatalog(Book $book) {
        $zapros = self::$db->prepare("CALL spAddItemToCatalog(?, ?, ?, ?)");
        return $zapros->execute([$book->title, $book->author, $book->price, $book->pubyear]);
    }

    public static function getItemsFromCatalog() {
        $zapros = self::$db->query("CALL spGetCatalog()");
        $zapros->setFetchMode(PDO::FETCH_CLASS, 'Book');
        return new IteratorIterator($zapros);
    }

    public static function addItemToBasket($id_tovara) {
        Basket::add($id_tovara);
    }

    public static function removeItemFromBasket($id_tovara) {
        Basket::remove($id_tovara);
    }

    public static function getItemsFromBasket() {
        $tovary = [];
        $idshniki = [];
        foreach (Basket::$items as $klyuch => $znachenie) {
            if ($klyuch !== 'order-id') {
                $idshniki[] = (int)$klyuch;
            }
        }
        if (empty($idshniki)) {
            return $tovary;
        }
        $stroka_id = implode(',', $idshniki);
        $zapros = self::$db->prepare("CALL spGetItemsForBasket(?)");
        $zapros->execute([$stroka_id]);
        $rezultat = $zapros->fetchAll(PDO::FETCH_CLASS, 'Book');
        
        foreach ($rezultat as $kniga) {
            $kniga->quantity = Basket::$items[$kniga->id];
            $tovary[] = $kniga;
        }
        return $tovary;
    }

    public static function saveOrder(Order $order) {
        $zapros = self::$db->prepare("CALL spSaveOrder(?, ?, ?, ?, ?)");
        $zapros->execute([Basket::$order_id, $order->customer, $order->email, $order->phone, $order->address]);
        
        foreach ($order->items as $id_tovara => $kolichestvo) {
            if ($id_tovara !== 'order-id') {
                $zapros2 = self::$db->prepare("CALL spSaveOrderedItems(?, ?, ?)");
                $zapros2->execute([Basket::$order_id, $id_tovara, $kolichestvo]);
            }
        }
        Basket::clear();
    }

    public static function getOrders() {
        $zapros = self::$db->query("CALL spGetOrders()");
        $zapros->setFetchMode(PDO::FETCH_CLASS, 'Order');
        return new IteratorIterator($zapros);
    }

    public static function getOrderedItems($order_id) {
        $zapros = self::$db->prepare("CALL spGetOrderedItems(?)");
        $zapros->execute([$order_id]);
        return $zapros->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function createHash($parol) {
        return password_hash($parol, PASSWORD_DEFAULT);
    }

    public static function userAdd(User $user) {
        $hesh = self::createHash($user->password);
        $zapros = self::$db->prepare("CALL spSaveAdmin(?, ?, ?)");
        return $zapros->execute([$user->login, $hesh, $user->email]);
    }

    public static function userGet(User $user) {
        $zapros = self::$db->prepare("CALL spGetAdmin(?)");
        $zapros->execute([$user->login]);
        $zapros->setFetchMode(PDO::FETCH_CLASS, 'User');
        return $zapros->fetch();
    }

    public static function userCheck(User $user) {
        $naydennyy = self::userGet($user);
        if ($naydennyy && password_verify($user->password, $naydennyy->password)) {
            return true;
        }
        return false;
    }

    public static function isAdmin() {
        return isset($_SESSION['admin']);
    }

    public static function logIn(User $user) {
        $_SESSION['admin'] = $user->login;
    }

    public static function logOut() {
        unset($_SESSION['admin']);
    }
}