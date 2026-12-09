<?php
declare(strict_types=1);

trait HtmlRenderTrait
{
    public function render(array $data): string
    {
        return implode('', array_map(fn($x) => '<p>' . htmlspecialchars((string)$x) . '</p>', $data));
    }
    public function getFormat(): string { return 'HTML'; }
}

trait PlainRenderTrait
{
    public function render(array $data): string { return implode(PHP_EOL, $data); }
    public function getFormat(): string { return 'Plain text'; }
}

trait IdentifiableTrait
{
    // Трейт требует от класса реализовать getId()
    abstract public function getId(): int;

    public function getLabel(): string { return 'Объект #' . $this->getId(); }
}

class Document
{
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        // Конфликт render(): основной — HTML, текстовый — под псевдонимом
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        // Конфликт getFormat()
        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        // Делаем getLabel() приватным
        IdentifiableTrait::getLabel as private;
    }

    public function __construct(private int $id) {}

    public function getId(): int { return $this->id; }

    public function printLabel(): void { echo $this->getLabel() . PHP_EOL; }
}

/*
 * Почему без insteadof код не скомпилируется:
 * HtmlRenderTrait и PlainRenderTrait объявляют методы с одинаковыми именами
 * (render, getFormat). PHP не знает, какой из них оставить в классе,
 * и выдаёт Fatal error: Trait method ... has not been applied, because there
 * are collisions with other trait methods. Оператор insteadof явно выбирает
 * победителя, а as сохраняет второй метод под другим именем.
 *
 * Почему трейт может объявлять абстрактный метод, хотя сам не класс:
 * код трейта копируется в класс, который его подключает, и работает как его часть.
 * Абстрактный метод — требование к этому классу: «раз используешь меня,
 * реализуй getId()». Так трейт опирается на данные класса, не зная их заранее,
 * а компилятор проверяет, что метод реально реализован.
 */

$doc = new Document(42);
$data = ['Первая строка', 'Вторая строка'];

echo "render():      " . $doc->render($data) . PHP_EOL;
echo "renderPlain(): " . PHP_EOL . $doc->renderPlain($data) . PHP_EOL;
echo "getFormat():      " . $doc->getFormat() . PHP_EOL;
echo "getPlainFormat(): " . $doc->getPlainFormat() . PHP_EOL;
echo "getId():          " . $doc->getId() . PHP_EOL;
echo "printLabel():     ";
$doc->printLabel();
// $doc->getLabel(); // Error: Call to private method Document::getLabel()
