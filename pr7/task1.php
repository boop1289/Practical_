<?php
header("Content-Type: text/html; charset=UTF-8");
class Product {
    public static int $total = 0;
    public function __construct() {
        self::$total++;
    }
    public static function getTotal(): int {
        return self::$total;
    }
}
$p1 = new Product();
$p2 = new Product();
$p3 = new Product();
$p4 = new Product();
$p5 = new Product();
echo 'До unset(): ' . Product::getTotal() . '<br>';
unset($p1);
echo 'После unset(): ' . Product::getTotal() . '<br>';
echo 'Счётчик не изменился, потому что он принадлежит классу и считает все созданные объекты. При удалении объекта уменьшение счётчика не предусмотрено.';
