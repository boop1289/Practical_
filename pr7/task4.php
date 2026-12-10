<?php
header("Content-Type: text/html; charset=UTF-8");
class BaseModel {
    protected static string $table = 'base';
    public static function getTable(): string {
        return static::$table;
    }
    // Второй вариант того же метода для сравнения.
    public static function getTableSelf(): string {
        return self::$table;
    }
}
class User extends BaseModel {
    protected static string $table = 'users';
}
class Order extends BaseModel {
    protected static string $table = 'orders';
}
echo 'static::<br>User: ' . User::getTable() . '<br>Order: ' . Order::getTable() . '<br><br>';
echo 'self::<br>User: ' . User::getTableSelf() . '<br>Order: ' . Order::getTableSelf() . '<br><br>';
echo 'Вывод: self:: обращается к классу, где объявлен метод, а static:: учитывает класс, через который вызван метод.';
