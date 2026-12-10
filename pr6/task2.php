<?php
header("Content-Type: text/html; charset=UTF-8");
class Cart {
    private array $items;

    public function __construct(array $items) {
        $this->items = $items;
    }
    public function addItem(string $name, float $price): void {
        if ($price < 0) {
            throw new InvalidArgumentException('Цена не может быть отрицательной');
        }
        $this->items[$name] = $price;
    }
    public function removeItem(string $name): void {
        unset($this->items[$name]);
    }
    public function getTotal(): float {
        return array_sum($this->items);
    }
    public function __destruct() {
        echo 'Корзина закрыта. Товаров: ' . count($this->items) . ', сумма: ' . $this->getTotal() . ' руб.<br>';
    }
}
$cart = new Cart(['Хлеб' => 50, 'Молоко' => 90]);
echo 'Начальная сумма: ' . $cart->getTotal() . ' руб.<br>';
$cart->addItem('Сыр', 200);
echo 'Добавлен сыр: ' . $cart->getTotal() . ' руб.<br>';
$cart->removeItem('Хлеб');
echo 'Удалён хлеб. Сумма: ' . $cart->getTotal() . ' руб.<br>';
try {
    $cart->addItem('Чай', -10);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . '<br>';
}
