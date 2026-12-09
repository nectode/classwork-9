<?php
declare(strict_types=1);

abstract class Product
{
    public function __construct(
        protected string $title,
        protected float $price
    ) {}

    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;

    public function getTitle(): string { return $this->title; }
    public function getPrice(): float { return $this->price; }

    // Использует абстрактный метод, реализованный в наследнике
    public function getTotalPrice(): float
    {
        return $this->price + $this->getDeliveryCost();
    }
}

class Book extends Product
{
    public function getDeliveryCost(): float { return $this->price >= 1000 ? 0.0 : 300.0; }
    public function getCategory(): string { return 'Книги'; }
}

class Appliance extends Product
{
    public function getDeliveryCost(): float { return max($this->price * 0.05, 500.0); }
    public function getCategory(): string { return 'Бытовая техника'; }
}

class DigitalProduct extends Product
{
    public function getDeliveryCost(): float { return 0.0; }
    public function getCategory(): string { return 'Цифровой товар'; }
}

/** @param Product[] $products */
function printCart(array $products): void
{
    $sum = 0.0;
    foreach ($products as $p) {
        printf(
            "%s | %s | цена: %.2f руб. | доставка: %.2f руб. | итого: %.2f руб.\n",
            $p->getTitle(), $p->getCategory(), $p->getPrice(), $p->getDeliveryCost(), $p->getTotalPrice()
        );
        $sum += $p->getTotalPrice();
    }
    printf("Общая сумма корзины: %.2f руб.\n", $sum);
}

printCart([
    new Book('PHP для начинающих', 850),
    new Appliance('Чайник', 4000),
    new DigitalProduct('Антивирус (лицензия)', 1500),
]);
