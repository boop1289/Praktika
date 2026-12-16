<?php
// Розенберг Денис, ИС-381
header('Content-Type: text/html; charset=utf-8');
class Cart {
    public function __construct(private array $items) {}
    public function addItem(string $name, float $price): void {
        $this->items[$name] = $price;
    }
    public function removeItem(string $name): void {
        if (isset($this->items[$name])) {
            unset($this->items[$name]);
        }
    }
    public function getTotal(): float {
        return array_sum($this->items);
    }
    public function __destruct() {
        echo 'Корзина закрыта. Товаров: ' . count($this->items) . ', сумма: ' . $this->getTotal() . ' руб.<br>';
    }
}
$cart = new Cart(['Хлеб' => 50, 'Молоко' => 80]);
echo 'Начальная сумма: ' . $cart->getTotal() . ' руб.<br>';
$cart->addItem('Сыр', 200);
echo 'После добавления сыра: ' . $cart->getTotal() . ' руб.<br>';
$cart->removeItem('Хлеб');
echo 'После удаления хлеба: ' . $cart->getTotal() . ' руб.<br>';
