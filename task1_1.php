<?php
declare(strict_types=1);

abstract class Figure
{
    abstract public function area(): float;
    abstract public function perimeter(): float;

    public function info(): string
    {
        return sprintf("%s: S = %.2f, P = %.2f", static::class, $this->area(), $this->perimeter());
    }

    // Возвращает -1, 0 или 1 — подходит для usort()
    public static function compareByArea(Figure $a, Figure $b): int
    {
        return $a->area() <=> $b->area();
    }
}

class Square extends Figure
{
    public function __construct(private float $side) {}

    public function area(): float { return $this->side ** 2; }
    public function perimeter(): float { return 4 * $this->side; }
}

class Triangle extends Figure
{
    public function __construct(private float $a, private float $b, private float $c)
    {
        if ($a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
            throw new InvalidArgumentException("Треугольник с такими сторонами не существует");
        }
    }

    public function area(): float
    {
        $p = $this->perimeter() / 2; // полупериметр
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c)); // формула Герона
    }

    public function perimeter(): float { return $this->a + $this->b + $this->c; }
}

class Circle extends Figure
{
    public function __construct(private float $radius) {}

    public function area(): float { return M_PI * $this->radius ** 2; }
    public function perimeter(): float { return 2 * M_PI * $this->radius; }
}

// --- Демонстрация ---

// $f = new Figure();
// Результат: Fatal error: Uncaught Error: Cannot instantiate abstract class Figure.
// Абстрактный класс — только шаблон, у него есть методы без тела,
// поэтому создать объект напрямую PHP не позволяет.

$figures = [
    new Circle(3),
    new Square(5),
    new Triangle(3, 4, 5),
    new Square(2),
    new Circle(1),
];

usort($figures, [Figure::class, 'compareByArea']);

echo "Фигуры по возрастанию площади:" . PHP_EOL;
foreach ($figures as $figure) {
    echo $figure->info() . PHP_EOL;
}
