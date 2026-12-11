<?php
class Basket {
    public static $items = [];
    public static $order_id = '';

    public static function init() {
        if (isset($_COOKIE['eshop'])) {
            self::read();
        } else {
            self::create();
        }
    }

    public static function create() {
        self::$order_id = uniqid('ord_');
        self::$items = ['order-id' => self::$order_id];
        self::save();
    }

    public static function read() {
        self::$items = unserialize($_COOKIE['eshop']);
        self::$order_id = self::$items['order-id'];
    }

    public static function add($id_tovara, $kolichestvo = 1) {
        if (isset(self::$items[$id_tovara])) {
            self::$items[$id_tovara] += $kolichestvo;
        } else {
            self::$items[$id_tovara] = $kolichestvo;
        }
        self::save();
    }

    public static function remove($id_tovara) {
        if (isset(self::$items[$id_tovara])) {
            unset(self::$items[$id_tovara]);
            self::save();
        }
    }

    public static function save() {
        $_COOKIE['eshop'] = serialize(self::$items);
        setcookie('eshop', serialize(self::$items), time() + 3600 * 24 * 30, '/');
    }
    
    public static function clear() {
        self::create();
    }
}