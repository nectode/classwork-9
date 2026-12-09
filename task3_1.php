<?php
declare(strict_types=1);

trait DiscountableTrait
{
    protected float $discountPercent = 0.0;

    // Класс, подключающий трейт, обязан предоставить базовую цену
    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 90) {
            throw new InvalidArgumentException("Скидка должна быть от 0 до 90%, получено: $percent");
        }
        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float
    {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string
    {
        return sprintf(
            "Скидка %g%%: %.2f руб. → %.2f руб.",
            $this->discountPercent, $this->getBasePrice(), $this->getFinalPrice()
        );
    }
}

class Course
{
    use DiscountableTrait;

    public function __construct(private string $title, private float $price) {}

    public function getBasePrice(): float { return $this->price; }
    public function getTitle(): string { return $this->title; }
}

class Subscription
{
    use DiscountableTrait;

    public function __construct(private float $monthlyPrice, private int $months) {}

    public function getBasePrice(): float { return $this->monthlyPrice * $this->months; }
}

$course = new Course('PHP с нуля', 5000);
$course->setDiscount(20);
echo "Курс: " . $course->getDiscountInfo() . PHP_EOL;

$sub = new Subscription(300, 6);
$sub->setDiscount(15);
echo "Подписка: " . $sub->getDiscountInfo() . PHP_EOL;

try {
    $sub->setDiscount(95);
} catch (InvalidArgumentException $e) {
    echo "Ошибка: " . $e->getMessage() . PHP_EOL;
}

foreach ([$course, $sub] as $obj) {
    echo get_class($obj) . ' использует трейты: ' . implode(', ', class_uses($obj)) . PHP_EOL;
}
