<?php
declare(strict_types=1);

interface ValidatorInterface
{
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface
{
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private int $minLength) {}

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_string($value) || mb_strlen($value) < $this->minLength) {
            $this->error = "Длина должна быть не меньше {$this->minLength} символов";
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string { return "MinLength({$this->minLength})"; }
}

class RangeValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private float $min, private float $max) {}

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_numeric($value) || $value < $this->min || $value > $this->max) {
            $this->error = "Число должно быть в диапазоне [{$this->min}; {$this->max}]";
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string { return "Range({$this->min}..{$this->max})"; }
}

class EmailValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->error = 'Некорректный адрес электронной почты';
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string { return 'Email'; }
}

/** @param array<ValidatorInterface&NamedInterface> $validators */
function runValidation(array $validators, mixed $value): bool
{
    $allOk = true;
    foreach ($validators as $v) {
        $ok = $v->validate($value);
        echo "  {$v->getName()}: " . ($ok ? 'OK' : 'ОШИБКА — ' . $v->getErrorMessage()) . PHP_EOL;
        $allOk = $allOk && $ok;
    }
    return $allOk;
}

function check(string $label, array $validators, mixed $value): void
{
    echo "$label: " . var_export($value, true) . PHP_EOL;
    echo runValidation($validators, $value) ? "  => данные корректны" : "  => данные некорректны";
    echo PHP_EOL . PHP_EOL;
}

$login = [new MinLengthValidator(5)];
$age   = [new RangeValidator(18, 99)];
$mail  = [new EmailValidator()];

check('Логин', $login, 'ivan123');
check('Логин', $login, 'ivan');
check('Возраст', $age, 25);
check('Возраст', $age, 12);
check('Почта', $mail, 'user@mail.com');
check('Почта', $mail, 'user@@mail');
